<?php
class NhanVien {
    private $conn;

    // Khởi tạo với kết nối DB
    public function __construct($db) {
        $this->conn = $db;
    }

    // Lấy danh sách nhân viên
    public function getAll() {
        $sql = "SELECT * FROM nhanvien ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy thông tin nhân viên theo ID
    public function getById($id) {
        $sql = "SELECT * FROM nhanvien WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Thêm nhân viên mới
    public function insert($data) {
        $sql = "INSERT INTO nhanvien (ma_nv, ho_ten, gioi_tinh, ngay_sinh, so_dien_thoai, email, dia_chi, chuc_vu, luong, ngay_vao_lam, trang_thai)
                VALUES (:ma_nv, :ho_ten, :gioi_tinh, :ngay_sinh, :so_dien_thoai, :email, :dia_chi, :chuc_vu, :luong, :ngay_vao_lam, :trang_thai)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($data);
    }

    // Cập nhật thông tin nhân viên
    public function update($id, $data) {
        $sql = "UPDATE nhanvien SET ma_nv=:ma_nv, ho_ten=:ho_ten, gioi_tinh=:gioi_tinh, ngay_sinh=:ngay_sinh,
                so_dien_thoai=:so_dien_thoai, email=:email, dia_chi=:dia_chi, chuc_vu=:chuc_vu, luong=:luong,
                ngay_vao_lam=:ngay_vao_lam, trang_thai=:trang_thai WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    // Xóa nhân viên
    public function delete($id) {
        $sql = "DELETE FROM nhanvien WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
