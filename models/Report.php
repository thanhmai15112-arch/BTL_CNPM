<?php
require_once "config/database.php";

class Report {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection(); // Database.php trả về MySQLi
    }

    // Doanh thu theo tháng (dựa vào don_hang.ngay_lap)
    public function getRevenueByMonth() {
        $sql = "SELECT MONTH(ngay_lap) AS thang, SUM(tong_tien) AS doanh_thu
                FROM don_hang
                WHERE trang_thai = 'da_giao'
                GROUP BY MONTH(ngay_lap)
                ORDER BY thang ASC";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Thuốc bán chạy (Top 10 từ chi_tiet_don_hang)
    public function getBestSellingMedicines($limit = 10) {
        $sql = "SELECT t.ten_thuoc, SUM(ct.so_luong) AS tong_ban
                FROM chi_tiet_don_hang ct
                JOIN thuoc t ON ct.thuoc_id = t.id
                JOIN don_hang dh ON ct.don_hang_id = dh.id
                WHERE dh.trang_thai = 'da_giao'
                GROUP BY t.ten_thuoc
                ORDER BY tong_ban DESC
                LIMIT $limit";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Top khách hàng mua nhiều nhất
    public function getTopCustomers($limit = 10) {
        $sql = "SELECT kh.ho_ten AS ten_khachhang, SUM(dh.tong_tien) AS tong_mua
                FROM don_hang dh
                JOIN khach_hang kh ON dh.user_id = kh.user_id
                WHERE dh.trang_thai = 'da_giao'
                GROUP BY kh.ho_ten
                ORDER BY tong_mua DESC
                LIMIT $limit";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Doanh thu theo loại sản phẩm
    public function getRevenueByCategory() {
        $sql = "SELECT t.loai AS loai, SUM(ct.so_luong * ct.gia) AS tong
                FROM chi_tiet_don_hang ct
                JOIN thuoc t ON ct.thuoc_id = t.id
                JOIN don_hang dh ON ct.don_hang_id = dh.id
                WHERE dh.trang_thai = 'da_giao'
                GROUP BY t.loai";
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Gom tất cả báo cáo
    public function getAllReports() {
        return [
            'doanhthu'      => $this->getRevenueByMonth(),
            'banchay'       => $this->getBestSellingMedicines(),
            'khachhang'     => $this->getTopCustomers(),
            'doanhthu_loai' => $this->getRevenueByCategory()
        ];
    }
}
?>
