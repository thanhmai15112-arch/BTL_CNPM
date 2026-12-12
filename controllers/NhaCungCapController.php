<?php
require_once "models/NhaCungCap.php";

class NhaCungCapController {
    // Danh sách nhà cung cấp
    public function list() {
        $model = new NhaCungCap();
        $data = $model->getAll();
        include "views/nhacungcap/list.php";
    }

    // Hiển thị form thêm
    public function add() {
        include "views/nhacungcap/add.php";
    }

    // Xử lý lưu nhà cung cấp mới
    public function store() {
        $model = new NhaCungCap();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model->add($_POST);
            header("Location: Main.php?controller=nhacungcap&action=list");
            exit;
        }
    }

    // Hiển thị form sửa
    public function edit() {
        $model = new NhaCungCap();
        $ncc = $model->getById($_GET['id']);
        include "views/nhacungcap/edit.php";
    }

    // Xử lý cập nhật nhà cung cấp
    public function update() {
        $model = new NhaCungCap();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $model->update($_POST['id'], $_POST);
            header("Location: Main.php?controller=nhacungcap&action=list");
            exit;
        }
    }

    // Xóa nhà cung cấp
    public function delete() {
        $model = new NhaCungCap();
        $model->delete($_GET['id']);
        header("Location: Main.php?controller=nhacungcap&action=list");
        exit;
    }
}
?>
