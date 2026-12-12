<?php
require_once "config/database.php";

class Kho {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    // Báo cáo tồn kho chi tiết
    public function getReport() {
        $sql = "SELECT k.id, t.ten_thuoc, k.so_luong_hien_tai
                FROM kho_hang k 
                JOIN thuoc t ON k.thuoc_id = t.id";
        $result = $this->conn->query($sql);

        if (!$result) {
            die("❌ Lỗi SQL trong getReport: " . $this->conn->error);
        }

        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Lấy tổng số lượng tồn kho
    public function countAll() {
        $sql = "SELECT SUM(so_luong_hien_tai) AS total FROM kho_hang";
        $result = $this->conn->query($sql);
        if (!$result) {
            die("❌ Lỗi SQL trong countAll: " . $this->conn->error);
        }
        return $result->fetch_assoc()['total'] ?? 0;
    }

    // Thêm thuốc mới vào kho
    public function add($thuoc_id, $so_luong) {
        $stmt = $this->conn->prepare("INSERT INTO kho_hang(thuoc_id, so_luong_hien_tai) VALUES (?,?)");
        if (!$stmt) {
            die("❌ Lỗi prepare add: " . $this->conn->error);
        }
        $stmt->bind_param("ii", $thuoc_id, $so_luong);
        return $stmt->execute();
    }

    // Nhập kho (cộng thêm số lượng, nếu chưa có thì thêm mới)
    public function nhapKho($data) {
        $stmt = $this->conn->prepare("SELECT id FROM kho_hang WHERE thuoc_id=?");
        $stmt->bind_param("i", $data['thuoc_id']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            // có rồi thì update
            $stmt2 = $this->conn->prepare("UPDATE kho_hang 
                                           SET so_luong_hien_tai = so_luong_hien_tai + ? 
                                           WHERE thuoc_id=?");
            $stmt2->bind_param("ii", $data['so_luong'], $data['thuoc_id']);
            return $stmt2->execute();
        } else {
            // chưa có thì insert mới
            return $this->add($data['thuoc_id'], $data['so_luong']);
        }
    }

    // Xuất kho (trừ số lượng)
    public function xuatKho($data) {
        $stmt = $this->conn->prepare("UPDATE kho_hang 
                                      SET so_luong_hien_tai = so_luong_hien_tai - ? 
                                      WHERE thuoc_id=?");
        if (!$stmt) {
            die("❌ Lỗi prepare xuatKho: " . $this->conn->error);
        }
        $stmt->bind_param("ii", $data['so_luong'], $data['thuoc_id']);
        return $stmt->execute();
    }
}
?>
