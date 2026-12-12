<?php
require_once "models/DonHang.php";

class CheckoutController {
    // Hiển thị trang thanh toán
    public function index() {
        // Nếu chưa có giỏ hàng
        if (empty($_SESSION['cart'])) {
            echo "<div class='alert alert-warning'>Bạn chưa có đơn hàng nào, xin hãy trở lại mua sắm.</div>";
            return;
        }

        // Hiển thị view checkout
        include "views/khachhang/checkout.php";
    }

    // Xử lý đặt hàng
    public function process() {
        // Chỉ cho phép khách hàng đặt hàng
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'khachhang') {
            die("❌ Chỉ khách hàng mới được đặt hàng.");
        }

        // Nếu giỏ hàng trống
        if (empty($_SESSION['cart'])) {
            echo "<div class='alert alert-warning'>Bạn chưa có đơn hàng nào, xin hãy trở lại mua sắm.</div>";
            return;
        }

        // Lấy dữ liệu từ form checkout
        $userId          = $_SESSION['user_id'] ?? null;
        $address         = trim($_POST['address'] ?? '');
        $delivery_date   = $_POST['delivery_date'] ?? '';
        $delivery_time   = $_POST['delivery_time'] ?? '';
        $phone           = trim($_POST['phone'] ?? '');
        $shipping_method = $_POST['shipping_method'] ?? 'Tiêu chuẩn';
        $payment         = $_POST['payment'] ?? 'COD';

        // Kiểm tra dữ liệu bắt buộc
        if (empty($userId) || empty($address) || empty($phone)) {
            echo "<div class='alert alert-danger'>Vui lòng nhập đầy đủ thông tin giao hàng.</div>";
            return;
        }

        // Gọi model để tạo đơn hàng
        $model = new DonHang();
        $donhangId = $model->createOrder(
            $userId,
            $_SESSION['cart'],
            $payment,
            $address,
            $delivery_date,
            $delivery_time,
            $phone,
            $shipping_method
        );

        if (!$donhangId) {
            echo "<div class='alert alert-danger'>❌ Tạo đơn hàng thất bại. Vui lòng thử lại.</div>";
            return;
        }

        // Sau khi tạo đơn hàng, xóa giỏ hàng
        unset($_SESSION['cart']);

        // Chuyển sang chi tiết đơn hàng
        header("Location: Main.php?controller=donhang&action=detail&id=" . $donhangId);
        exit;
    }
}
?>
