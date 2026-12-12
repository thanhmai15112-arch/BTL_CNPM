<?php
require_once "config/database.php";

class User {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    // Kiểm tra đăng nhập (so sánh trực tiếp mật khẩu plain text)
    public function checkLogin($username, $password) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM nguoi_dung WHERE ten_dang_nhap=? AND mat_khau=? LIMIT 1"
        );
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function register($data) {
    $stmt = $this->conn->prepare("INSERT INTO nguoi_dung 
        (ho_ten, ten_dang_nhap, mat_khau, email, so_dien_thoai, vai_tro, trang_thai) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Lỗi prepare register: " . $this->conn->error);
    }

    // Mã hóa mật khẩu
    $hashedPassword = password_hash($data['mat_khau'], PASSWORD_BCRYPT);

    $stmt->bind_param("sssssss", 
        $data['ho_ten'], 
        $data['ten_dang_nhap'], 
        $hashedPassword, 
        $data['email'], 
        $data['so_dien_thoai'], 
        $data['vai_tro'], 
        $data['trang_thai']
    );

    if ($stmt->execute()) {
        return $this->conn->insert_id;
    }
    return false;
}


    // Lấy toàn bộ danh sách user
    public function getAllUsers() {
        $result = $this->conn->query("SELECT * FROM nguoi_dung");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Lấy thông tin user theo ID
    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM nguoi_dung WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Xóa user theo ID
    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM nguoi_dung WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Cập nhật thông tin user
    public function update($id, $data) {
        $stmt = $this->conn->prepare(
            "UPDATE nguoi_dung 
            SET ho_ten=?, ten_dang_nhap=?, email=?, so_dien_thoai=?, vai_tro=?, trang_thai=? 
            WHERE id=?"
        );
        $stmt->bind_param(
            "ssssssi", 
            $data['ho_ten'], 
            $data['ten_dang_nhap'], 
            $data['email'], 
            $data['so_dien_thoai'], 
            $data['vai_tro'], 
            $data['trang_thai'], 
            $id
        );
        return $stmt->execute();
    }
}
?>
