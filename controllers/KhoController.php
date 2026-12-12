<?php
require_once "models/Kho.php";

class KhoController {
    private $model;

    public function __construct() {
        $this->model = new Kho();
    }

    // Báo cáo tồn kho (danh sách chi tiết)
    public function report() {
        $data = $this->model->getReport();
        $total = $this->model->countAll(); // tổng số tồn kho
        include "views/kho/report.php";
    }

    // Nhập kho
    public function nhapKho() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->nhapKho($_POST);
            header("Location: Main.php?controller=kho&action=report");
            exit;
        }
        include "views/kho/nhapkho.php";
    }

    // Xuất kho
    public function xuatKho() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->xuatKho($_POST);
            header("Location: Main.php?controller=kho&action=report");
            exit;
        }
        include "views/kho/xuatkho.php";
    }
}
?>
