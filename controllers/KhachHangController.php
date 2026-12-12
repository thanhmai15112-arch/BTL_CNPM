<?php
require_once "models/KhachHang.php";

class KhachHangController {
    private $model;

    public function __construct() {
        $this->model = new KhachHang();
    }

    // Danh sách khách hàng
    public function list() {
        $customers = $this->model->getAll();
        include "views/khachhang/list.php";
    }

    // Chi tiết khách hàng + đơn hàng của họ
    public function detail() {
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            die("❌ Thiếu ID khách hàng.");
        }

        $customer = $this->model->getById($id);
        if (!$customer) {
            echo "<div class='alert alert-warning'>Không tìm thấy khách hàng.</div>";
            return;
        }

        // Lấy đơn hàng của khách hàng này
        $orders = $this->model->getOrdersByCustomer($id);

        include "views/khachhang/detail.php";
    }

    // Tạo khách hàng mới
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
            header("Location: Main.php?controller=khachhang&action=list");
            exit;
        }
        include "views/khachhang/create.php";
    }

    // Chỉnh sửa thông tin khách hàng
    public function edit() {
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            die("❌ Thiếu ID khách hàng.");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($id, $_POST);
            header("Location: Main.php?controller=khachhang&action=list");
            exit;
        }

        $customer = $this->model->getById($id);
        if (!$customer) {
            echo "<div class='alert alert-warning'>Không tìm thấy khách hàng.</div>";
            return;
        }

        include "views/khachhang/edit.php";
    }

    // Xóa khách hàng
    public function delete() {
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            die("❌ Thiếu ID khách hàng.");
        }

        $this->model->delete($id);
        header("Location: Main.php?controller=khachhang&action=list");
        exit;
    }
}
?>
