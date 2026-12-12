<?php
require_once "config/database.php";

class KhachHang {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    // Lấy tất cả khách hàng
    public function getAll() {
        $sql = "SELECT * FROM nguoi_dung WHERE vai_tro='khachhang' ORDER BY id DESC";
        $result = $this->conn->query($sql);
        if (!$result) {
            die("❌ Lỗi SQL getAll: " . $this->conn->error);
        }
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Lấy khách hàng theo ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM nguoi_dung WHERE id=? AND vai_tro='khachhang'");
        if (!$stmt) {
            die("❌ Lỗi prepare getById: " . $this->conn->error);
        }
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Lấy danh sách đơn hàng của khách hàng
    public function getOrdersByCustomer($customerId) {
        $stmt = $this->conn->prepare("SELECT * FROM don_hang WHERE khach_hang_id=? ORDER BY created_at DESC");
        if (!$stmt) {
            die("❌ Lỗi prepare getOrdersByCustomer: " . $this->conn->error);
        }
        $stmt->bind_param("i", $customerId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // Thêm khách hàng mới
    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO nguoi_dung 
            (ho_ten, email, so_dien_thoai, dia_chi, ngay_sinh, gioi_tinh, vai_tro, trang_thai) 
            VALUES (?, ?, ?, ?, ?, ?, 'khachhang', 'hoat_dong')");
        if (!$stmt) {
            die("❌ Lỗi prepare create: " . $this->conn->error);
        }
        $stmt->bind_param("ssssss", 
            $data['ho_ten'], 
            $data['email'], 
            $data['so_dien_thoai'], 
            $data['dia_chi'], 
            $data['ngay_sinh'], 
            $data['gioi_tinh']
        );
        return $stmt->execute();
    }

    // Cập nhật thông tin khách hàng
    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE nguoi_dung 
            SET ho_ten=?, email=?, so_dien_thoai=?, dia_chi=?, ngay_sinh=?, gioi_tinh=? 
            WHERE id=? AND vai_tro='khachhang'");
        if (!$stmt) {
            die("❌ Lỗi prepare update: " . $this->conn->error);
        }
        $stmt->bind_param("ssssssi", 
            $data['ho_ten'], 
            $data['email'], 
            $data['so_dien_thoai'], 
            $data['dia_chi'], 
            $data['ngay_sinh'], 
            $data['gioi_tinh'], 
            $id
        );
        return $stmt->execute();
    }

    // Xóa khách hàng
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM nguoi_dung WHERE id=? AND vai_tro='khachhang'");
        if (!$stmt) {
            die("❌ Lỗi prepare delete: " . $this->conn->error);
        }
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    public function getReviewsByOrder($orderId) {
    $stmt = $this->conn->prepare("SELECT * FROM danh_gia WHERE don_hang_id = ? ORDER BY created_at DESC");
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

}
?>
