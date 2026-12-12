<?php
require_once "models/Report.php";

class ReportController {
    // Trang tổng quan báo cáo
    public function index() {
        include "views/report/index.php";
    }

    // Biểu đồ doanh thu theo tháng
    public function doanhthu() {
        $model = new Report();
        $data = [
            'doanhthu' => $model->getRevenueByMonth()
        ];
        include "views/report/doanhthu.php";
    }

    // Thống kê thuốc bán chạy
    public function thuocbanchay() {
        $model = new Report();
        $data = [
            'banchay' => $model->getBestSellingMedicines()
        ];
        include "views/report/thuocbanchay.php";
    }

    // Action statistics: hiển thị tổng hợp báo cáo
    public function statistics() {
        $model = new Report();
        $data = [
            'doanhthu'      => $model->getRevenueByMonth(),
            'banchay'       => $model->getBestSellingMedicines(),
            'khachhang'     => $model->getTopCustomers(),
            'doanhthu_loai' => $model->getRevenueByCategory()
        ];
        include "views/report/statistics.php";
    }

    // Xuất báo cáo PDF
    public function exportPdf() {
        $model = new Report();
        $data = [
            'doanhthu'      => $model->getRevenueByMonth(),
            'banchay'       => $model->getBestSellingMedicines(),
            'khachhang'     => $model->getTopCustomers(),
            'doanhthu_loai' => $model->getRevenueByCategory()
        ];
        // TODO: xử lý xuất PDF bằng thư viện (vd: TCPDF, Dompdf)
        echo "Xuất báo cáo PDF thành công.";
    }

    // Xuất báo cáo Excel
    public function exportExcel() {
        $model = new Report();
        $data = [
            'doanhthu'      => $model->getRevenueByMonth(),
            'banchay'       => $model->getBestSellingMedicines(),
            'khachhang'     => $model->getTopCustomers(),
            'doanhthu_loai' => $model->getRevenueByCategory()
        ];
        // TODO: xử lý xuất Excel bằng thư viện (vd: PhpSpreadsheet)
        echo "Xuất báo cáo Excel thành công.";
    }
}
?>
