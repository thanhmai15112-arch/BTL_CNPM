<?php
require_once "config/database.php";

class DonHang {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    // Lấy tất cả đơn hàng (cho quản lý, có JOIN khách hàng + nhân viên)
    public function getAllWithJoin() {
        $sql = "SELECT d.id, d.khach_hang_id, d.nhanvien_id, d.ngay_lap, d.tong_tien, d.trang_thai, d.created_at,
                       kh.ho_ten AS ten_khach_hang,
                       nv.ho_ten AS ten_nhan_vien
                FROM don_hang d
                LEFT JOIN khach_hang kh ON d.khach_hang_id = kh.id
                LEFT JOIN nhanvien nv ON d.nhanvien_id = nv.id
                ORDER BY d.created_at DESC";
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Lỗi SQL getAllWithJoin: " . $this->conn->error);
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Lấy đơn hàng theo ID (cho quản lý, có JOIN khách hàng + nhân viên)
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT d.*, kh.ho_ten AS ten_khach_hang, nv.ho_ten AS ten_nhan_vien
                                      FROM don_hang d
                                      LEFT JOIN khach_hang kh ON d.khach_hang_id = kh.id
                                      LEFT JOIN nhanvien nv ON d.nhanvien_id = nv.id
                                      WHERE d.id=?");
        if (!$stmt) {
            die("Lỗi prepare getById: " . $this->conn->error);
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Lấy tất cả đơn hàng của một khách hàng
    public function getByCustomer($customerId) {
        $stmt = $this->conn->prepare("SELECT * FROM don_hang WHERE khach_hang_id=? ORDER BY created_at DESC");
        if (!$stmt) {
            die("Lỗi prepare getByCustomer: " . $this->conn->error);
        }
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Lấy đơn hàng theo ID nhưng phải đúng khách hàng
    public function getByIdAndCustomer($id, $customerId) {
        $stmt = $this->conn->prepare("SELECT * FROM don_hang WHERE id=? AND khach_hang_id=?");
        if (!$stmt) {
            die("Lỗi prepare getByIdAndCustomer: " . $this->conn->error);
        }
        $stmt->bind_param("ii", $id, $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Cập nhật trạng thái đơn hàng (chỉ quản lý)
    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE don_hang SET trang_thai=? WHERE id=?");
        if (!$stmt) {
            die("Lỗi prepare updateStatus: " . $this->conn->error);
        }
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }

    // Tạo đơn hàng mới từ giỏ hàng
    public function createOrder($customerId, $cart, $payment, $address, $delivery_date, $delivery_time, $phone, $shipping_method) {
        // Tính tổng tiền
        $tong_tien = 0;
        foreach ($cart as $item) {
            $soLuong = $item['quantity'] ?? $item['so_luong'];
            $tong_tien += $soLuong * $item['gia'];
        }
        $phi_van_chuyen = 30000;
        $tong_cong = $tong_tien + $phi_van_chuyen;

        // Lưu đơn hàng
        $stmt = $this->conn->prepare("INSERT INTO don_hang 
            (khach_hang_id, tong_tien, phi_van_chuyen, tong_cong, payment, trang_thai, created_at, address, delivery_date, delivery_time, phone, shipping_method) 
            VALUES (?, ?, ?, ?, ?, 'dang_xu_ly', NOW(), ?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Lỗi prepare createOrder: " . $this->conn->error);
        }
        $stmt->bind_param("idddssssss", 
            $customerId, 
            $tong_tien, 
            $phi_van_chuyen, 
            $tong_cong, 
            $payment, 
            $address, 
            $delivery_date, 
            $delivery_time, 
            $phone, 
            $shipping_method
        );
        $stmt->execute();
        $donhangId = $this->conn->insert_id;
        $stmt->close();

        // Lưu chi tiết đơn hàng
        $stmtDetail = $this->conn->prepare("INSERT INTO chi_tiet_don_hang (don_hang_id, thuoc_id, so_luong, gia) VALUES (?, ?, ?, ?)");
        if (!$stmtDetail) {
            die("Lỗi prepare insert chi tiết: " . $this->conn->error);
        }

        foreach ($cart as $item) {
            $soLuong = $item['quantity'] ?? $item['so_luong'];
            $thuocId = $item['id_thuoc'] ?? $item['id'];
            $gia = $item['gia'];

            $stmtDetail->bind_param("iiid", $donhangId, $thuocId, $soLuong, $gia);
            if (!$stmtDetail->execute()) {
                die("Lỗi insert chi tiết: " . $stmtDetail->error);
            }
        }
        $stmtDetail->close();

        return $donhangId;
    }

    // Lấy chi tiết sản phẩm trong đơn hàng (JOIN với bảng thuốc)
    public function getOrderItems($donhangId) {
        $stmt = $this->conn->prepare("SELECT ct.*, t.ten_thuoc 
                                      FROM chi_tiet_don_hang ct
                                      JOIN thuoc t ON ct.thuoc_id = t.id
                                      WHERE ct.don_hang_id=?");
        if (!$stmt) {
            die("Lỗi prepare getOrderItems: " . $this->conn->error);
        }
        $stmt->bind_param("i", $donhangId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    public function countOrdersByDate($date) {
    $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM don_hang WHERE DATE(created_at)=?");
    $stmt->bind_param("s", $date);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['total'];
}

public function sumRevenueByDate($date) {
    $stmt = $this->conn->prepare("SELECT SUM(tong_cong) AS revenue FROM don_hang WHERE DATE(created_at)=?");
    $stmt->bind_param("s", $date);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['revenue'] ?? 0;
}

public function countByStatus() {
    $sql = "SELECT trang_thai, COUNT(*) AS total FROM don_hang GROUP BY trang_thai";
    $result = $this->conn->query($sql);
    $counts = ['dang_xu_ly'=>0, 'da_giao'=>0, 'huy'=>0];
    while ($row = $result->fetch_assoc()) {
        $counts[$row['trang_thai']] = $row['total'];
    }
    return $counts;
}
public function addReview($orderId, $noi_dung, $rating) {
    // Chuẩn bị câu lệnh SQL
    $stmt = $this->conn->prepare("
        INSERT INTO danh_gia(don_hang_id, noi_dung, rating, created_at) 
        VALUES (?, ?, ?, NOW())
    ");
    if (!$stmt) {
        die("❌ Lỗi prepare addReview: " . $this->conn->error);
    }

    // Gắn tham số
    $stmt->bind_param("isi", $orderId, $noi_dung, $rating);

    // Thực thi
    return $stmt->execute();
}
public function getReviewsByOrder($orderId) {
    $stmt = $this->conn->prepare("
        SELECT * 
        FROM danh_gia 
        WHERE don_hang_id = ? 
        ORDER BY created_at DESC
    ");
    if (!$stmt) {
        die("❌ Lỗi prepare getReviewsByOrder: " . $this->conn->error);
    }

    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();

    return $result->fetch_all(MYSQLI_ASSOC);
}
public function hasReview($orderId) {
    $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM danh_gia WHERE don_hang_id = ?");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'] > 0;
}

}
?>
