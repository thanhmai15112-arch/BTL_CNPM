<?php
require_once "config/database.php";

class NhaCungCap {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    // Lấy tất cả nhà cung cấp
    public function getAll() {
        $result = $this->conn->query("SELECT * FROM nha_cung_cap");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Thêm nhà cung cấp mới
    public function add($data) {
        $stmt = $this->conn->prepare("INSERT INTO nha_cung_cap(ten_nha_cung_cap, dia_chi, so_dien_thoai, email) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $data['ten_nha_cung_cap'], $data['dia_chi'], $data['so_dien_thoai'], $data['email']);
        return $stmt->execute();
    }

    // Lấy nhà cung cấp theo ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM nha_cung_cap WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // Cập nhật nhà cung cấp
    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE nha_cung_cap 
                                      SET ten_nha_cung_cap=?, dia_chi=?, so_dien_thoai=?, email=? 
                                      WHERE id=?");
        $stmt->bind_param("ssssi", $data['ten_nha_cung_cap'], $data['dia_chi'], $data['so_dien_thoai'], $data['email'], $id);
        return $stmt->execute();
    }

    // Xóa nhà cung cấp
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM nha_cung_cap WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
