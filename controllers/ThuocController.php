<?php
require_once "models/Thuoc.php";
require_once "models/Kho.php";

class ThuocController {
    private $model;

    public function __construct() {
        $this->model = new Thuoc(); // khởi tạo model mặc định
    }

    // Danh sách thuốc cho quản lý
    public function list() {
        $data = $this->model->getAll();
        include "views/thuoc/list.php";
    }

    // Hiển thị form thêm thuốc
    public function add() {
        include "views/thuoc/add.php";
    }

    // Xử lý lưu thuốc mới và thêm vào kho
    public function store() {
        $khoModel = new Kho();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // thêm thuốc
            $thuoc_id = $this->model->add($_POST);

            // thêm vào kho
            $khoModel->add($thuoc_id, $_POST['so_luong']);

            header("Location: Main.php?controller=thuoc&action=list");
            exit;
        }
    }

    // Hiển thị form sửa thuốc
    public function edit() {
        $thuoc = $this->model->getById($_GET['id']);
        include "views/thuoc/edit.php";
    }

    // Xử lý cập nhật thuốc
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->model->update($_POST['id'], $_POST);
            header("Location: Main.php?controller=thuoc&action=list");
            exit;
        }
    }

    // Xóa thuốc
    public function delete() {
        $this->model->delete($_GET['id']);
        header("Location: Main.php?controller=thuoc&action=list");
        exit;
    }

    // Toggle trạng thái Ẩn/Hiện thuốc
    public function toggle() {
        $id = $_GET['id'] ?? 0;
        if (!$id) {
            die("❌ Thiếu ID thuốc.");
        }
        $this->model->toggleStatus($id);
        header("Location: Main.php?controller=thuoc&action=list");
        exit;
    }

    // Danh sách thuốc cho khách hàng (chỉ hiện thuốc có trạng thái 'hien')
    public function khachhang_list() {
        if (!empty($_GET['phan_loai'])) {
            $phan_loai = $_GET['phan_loai'];
            $data = $this->model->getByCategoryVisible($phan_loai);
        } else {
            $data = $this->model->getVisible();
        }
        include "views/khachhang/thuoc_list.php";
    }

    // Chi tiết thuốc cho khách hàng (chỉ hiện nếu trạng thái 'hien')
    public function khachhang_detail() {
        $id = $_GET['id'];
        $thuoc = $this->model->getByIdVisible($id);
        if (!$thuoc) {
            echo "<div class='alert alert-warning'>Sản phẩm này hiện đang bị ẩn.</div>";
            return;
        }
        include "views/khachhang/thuoc_detail.php";
    }

    // Tìm kiếm sản phẩm
    public function search() {
        $keyword = trim($_GET['keyword'] ?? '');
        if ($keyword === '') {
            header("Location: Main.php?controller=thuoc&action=khachhang_list");
            exit;
        }

        $data = $this->model->search($keyword);
        $searchKeyword = $keyword;
        include "views/khachhang/thuoc_list.php";
    }
}
?>
