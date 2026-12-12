<?php
require_once "models/NhanVien.php";

class NhanVienController {
    private $model;

    public function __construct($db) {
        $this->model = new NhanVien($db);
    }

    // Hiển thị danh sách nhân viên
    public function list() {
        $nhanviens = $this->model->getAll();
        include "views/nhanvien/list.php"; // View hiển thị danh sách
    }

    // Hiển thị form thêm nhân viên
    public function create() {
        include "views/nhanvien/create.php";
    }

    // Xử lý thêm nhân viên
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ma_nv' => $_POST['ma_nv'],
                'ho_ten' => $_POST['ho_ten'],
                'gioi_tinh' => $_POST['gioi_tinh'],
                'ngay_sinh' => $_POST['ngay_sinh'],
                'so_dien_thoai' => $_POST['so_dien_thoai'],
                'email' => $_POST['email'],
                'dia_chi' => $_POST['dia_chi'],
                'chuc_vu' => $_POST['chuc_vu'],
                'luong' => $_POST['luong'],
                'ngay_vao_lam' => $_POST['ngay_vao_lam'],
                'trang_thai' => $_POST['trang_thai']
            ];
            $this->model->insert($data);
            header("Location: Main.php?controller=nhanvien&action=list");
        }
    }

    // Hiển thị form sửa nhân viên
    public function edit($id) {
        $nhanvien = $this->model->getById($id);
        include "views/nhanvien/edit.php";
    }

    // Xử lý cập nhật nhân viên
    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ma_nv' => $_POST['ma_nv'],
                'ho_ten' => $_POST['ho_ten'],
                'gioi_tinh' => $_POST['gioi_tinh'],
                'ngay_sinh' => $_POST['ngay_sinh'],
                'so_dien_thoai' => $_POST['so_dien_thoai'],
                'email' => $_POST['email'],
                'dia_chi' => $_POST['dia_chi'],
                'chuc_vu' => $_POST['chuc_vu'],
                'luong' => $_POST['luong'],
                'ngay_vao_lam' => $_POST['ngay_vao_lam'],
                'trang_thai' => $_POST['trang_thai']
            ];
            $this->model->update($id, $data);
            header("Location: Main.php?controller=nhanvien&action=list");
        }
    }

    // Xóa nhân viên
    public function delete($id) {
        $this->model->delete($id);
        header("Location: Main.php?controller=nhanvien&action=list");
    }
}
?>
