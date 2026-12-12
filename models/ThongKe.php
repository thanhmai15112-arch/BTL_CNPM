<?php
require_once "config/database.php";

class ThongKe {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    public function getTopThuocBanChay($limit = 10) {
        $sql = "SELECT t.ten_thuoc, SUM(ct.so_luong) AS tong_ban
                FROM chi_tiet_don_hang ct
                JOIN thuoc t ON ct.thuoc_id = t.id
                JOIN don_hang dh ON ct.don_hang_id = dh.id
                WHERE dh.trang_thai = 'da_giao'
                GROUP BY t.ten_thuoc
                ORDER BY tong_ban DESC
                LIMIT ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Lỗi prepare getTopThuocBanChay: " . $this->conn->error);
        }

        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getTopKhachHang($limit = 10) {
        $sql = "SELECT u.ho_ten AS ten_khachhang, SUM(d.tong_cong) AS tong_mua
                FROM don_hang d
                JOIN nguoi_dung u ON d.khach_hang_id = u.id
                WHERE d.trang_thai = 'da_giao'
                GROUP BY u.id
                ORDER BY tong_mua DESC
                LIMIT ?";

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            die("Lỗi prepare getTopKhachHang: " . $this->conn->error);
        }

        $stmt->bind_param("i", $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getDoanhThuTheoThang() {
        $sql = "SELECT MONTH(created_at) AS thang, SUM(tong_cong) AS doanh_thu
                FROM don_hang
                WHERE trang_thai = 'da_giao'
                GROUP BY MONTH(created_at)
                ORDER BY MONTH(created_at) ASC";

        $result = $this->conn->query($sql);
        if (!$result) {
            die("Lỗi SQL getDoanhThuTheoThang: " . $this->conn->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getDoanhThuTheoLoai() {
        $sql = "SELECT t.phan_loai AS loai, SUM(ct.so_luong * ct.gia) AS doanh_thu
                FROM chi_tiet_don_hang ct
                JOIN thuoc t ON ct.thuoc_id = t.id
                JOIN don_hang d ON ct.don_hang_id = d.id
                WHERE d.trang_thai = 'da_giao'
                GROUP BY t.phan_loai
                ORDER BY doanh_thu DESC";

        $result = $this->conn->query($sql);
        if (!$result) {
            die("Lỗi SQL getDoanhThuTheoLoai: " . $this->conn->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getOrderStatusCounts() {
        $sql = "SELECT trang_thai, COUNT(*) AS total
                FROM don_hang
                GROUP BY trang_thai";

        $result = $this->conn->query($sql);
        if (!$result) {
            die("Lỗi SQL getOrderStatusCounts: " . $this->conn->error);
        }

        $counts = [
            'dang_xu_ly' => 0,
            'da_giao' => 0,
            'huy' => 0
        ];

        while ($row = $result->fetch_assoc()) {
            $counts[$row['trang_thai']] = $row['total'];
        }

        return $counts;
    }

    public function getQuickStats() {
        $today = date('Y-m-d');

        $orders_today = $this->countOrdersByDate($today);
        $revenue = $this->sumRevenueByDate($today);
        $inventory = $this->getInventoryCount();
        $new_customers = $this->countCustomers();

        return [
            'orders_today' => $orders_today,
            'revenue' => $revenue,
            'inventory' => $inventory,
            'new_customers' => $new_customers
        ];
    }

    private function countOrdersByDate($date) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total FROM don_hang WHERE DATE(created_at) = ?");
        if (!$stmt) {
            die("Lỗi prepare countOrdersByDate: " . $this->conn->error);
        }
        $stmt->bind_param("s", $date);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['total'] ?? 0;
    }

    private function sumRevenueByDate($date) {
        $stmt = $this->conn->prepare("SELECT SUM(tong_cong) AS revenue FROM don_hang WHERE DATE(created_at) = ?");
        if (!$stmt) {
            die("Lỗi prepare sumRevenueByDate: " . $this->conn->error);
        }
        $stmt->bind_param("s", $date);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc()['revenue'] ?? 0;
    }

    private function getInventoryCount() {
        $sql = "SELECT SUM(so_luong) AS inventory FROM thuoc";
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Lỗi SQL getInventoryCount: " . $this->conn->error);
        }
        return $result->fetch_assoc()['inventory'] ?? 0;
    }

    private function countCustomers() {
        $sql = "SELECT COUNT(*) AS total FROM nguoi_dung WHERE vai_tro = 'khachhang'";
        $result = $this->conn->query($sql);
        if (!$result) {
            die("Lỗi SQL countCustomers: " . $this->conn->error);
        }
        return $result->fetch_assoc()['total'] ?? 0;
    }
}
?>