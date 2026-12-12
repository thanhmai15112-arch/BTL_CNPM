<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "models/DonHang.php";

class DonHangController {
    private $model;

    public function __construct() {
        $this->model = new DonHang();
    }

    // Danh sách đơn hàng
    public function list() {
        if (!isset($_SESSION['role'])) {
            die("❌ Bạn chưa đăng nhập.");
        }

        if ($_SESSION['role'] === 'khachhang') {
            $userId = $_SESSION['user_id'];
            $orders = $this->model->getByCustomer($userId);

            if (empty($orders)) {
                echo "<div class='alert alert-warning'>Bạn chưa có đơn hàng nào, xin hãy trở lại mua sắm.</div>";
                return;
            }
            include "views/khachhang/order_list.php";

        } elseif ($_SESSION['role'] === 'quanly') {
            $orders = $this->model->getAllWithJoin();
            include "views/donhang/list.php";

        } else {
            die("❌ Bạn không có quyền truy cập chức năng này.");
        }
    }

    // Lịch sử mua hàng (cho khách hàng)
    public function history() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'khachhang') {
            die("❌ Chỉ khách hàng mới xem được lịch sử mua hàng.");
        }

        $userId = $_SESSION['user_id'];
        $orders = $this->model->getByCustomer($userId);

        if (empty($orders)) {
            echo "<div class='alert alert-warning'>Bạn chưa có đơn hàng nào, xin hãy trở lại mua sắm.</div>";
            return;
        }
        include "views/khachhang/order_history.php";
    }

     // Chi tiết đơn hàng
    public function detail() {
        if (!isset($_SESSION['role'])) {
            die("❌ Bạn chưa đăng nhập.");
        }

        $id = $_GET['id'] ?? 0;

        if ($_SESSION['role'] === 'khachhang') {
            $userId = $_SESSION['user_id'];
            $order = $this->model->getByIdAndCustomer($id, $userId);

            if (!$order) {
                echo "<div class='alert alert-warning'>Không tìm thấy đơn hàng của bạn.</div>";
                return;
            }

            $orderItems = $this->model->getOrderItems($id);
            include "views/khachhang/order_detail.php";

        } elseif ($_SESSION['role'] === 'quanly') {
            $order = $this->model->getById($id);

            if (!$order) {
                echo "<div class='alert alert-warning'>Không tìm thấy đơn hàng.</div>";
                return;
            }

            $orderItems = $this->model->getOrderItems($id);
            $reviews    = $this->model->getReviewsByOrder($id); // ⚡ lấy đánh giá khách hàng
            include "views/donhang/detail.php";

        } else {
            die("❌ Bạn không có quyền xem chi tiết đơn hàng.");
        }
    }

    // Cập nhật trạng thái đơn hàng (chỉ quản lý)
     public function updateStatus() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'quanly') {
            die("❌ Bạn không có quyền cập nhật trạng thái đơn hàng.");
        }

        if (empty($_POST['id']) || empty($_POST['trang_thai'])) {
            die("❌ Thiếu dữ liệu cập nhật.");
        }

        $orderId   = $_POST['id'];
        $newStatus = $_POST['trang_thai'];

        $this->model->updateStatus($orderId, $newStatus);

        $order = $this->model->getById($orderId);
        $customerId = $order['khach_hang_id'] ?? null;

        if ($customerId && $newStatus === 'da_giao') {
            $_SESSION['notifications'][$customerId][] = [
                'type'       => 'donhang',
                'title'      => 'Đơn hàng đã giao',
                'message'    => "Đơn hàng #{$orderId} của bạn đã được giao thành công.",
                'created_at' => date('Y-m-d H:i:s'),
                'link'       => "Main.php?controller=donhang&action=history",
                'is_read'    => false
            ];
        }

        header("Location: Main.php?controller=donhang&action=list");
        exit;
    }

    // Hiển thị trang checkout
    public function checkoutPage() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'khachhang') {
            die("❌ Chỉ khách hàng mới được đặt hàng.");
        }

        if (empty($_SESSION['cart'])) {
            echo "<div class='alert alert-warning'>Giỏ hàng của bạn đang trống, xin hãy trở lại mua sắm.</div>";
            return;
        }

        include "views/khachhang/checkout.php";
    }

    // Thanh toán và tạo đơn hàng mới (checkout)
    public function checkout() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'khachhang') {
            die("❌ Chỉ khách hàng mới được đặt hàng.");
        }

        if (empty($_SESSION['cart'])) {
            echo "<div class='alert alert-warning'>Giỏ hàng của bạn đang trống, xin hãy trở lại mua sắm.</div>";
            return;
        }

        // Lấy dữ liệu từ form checkout
        $userId          = $_SESSION['user_id'];
        $address         = trim($_POST['address'] ?? '');
        $delivery_date   = $_POST['delivery_date'] ?? null;
        $delivery_time   = $_POST['delivery_time'] ?? null;
        $phone           = trim($_POST['phone'] ?? '');
        $shipping_method = $_POST['shipping_method'] ?? 'Tiêu chuẩn';
        $payment         = $_POST['payment'] ?? 'COD';

        // Thêm dữ liệu phụ cho MoMo và thẻ ngân hàng
        $extra_info = '';
        if ($payment === 'momo') {
            $extra_info = $_POST['momo_method'] ?? '';
        } elseif ($payment === 'card') {
            $bank_name   = $_POST['bank_name'] ?? '';
            $card_number = $_POST['card_number'] ?? '';
            $extra_info  = "Ngân hàng: $bank_name - Số thẻ: $card_number";
        }

        if ($address === '' || $phone === '') {
            echo "<div class='alert alert-danger'>Vui lòng nhập đầy đủ địa chỉ và số điện thoại.</div>";
            return;
        }

        $donhangId = $this->model->createOrder(
            $userId,
            $_SESSION['cart'],
            $payment . ($extra_info ? " - $extra_info" : ""),
            $address,
            $delivery_date,
            $delivery_time,
            $phone,
            $shipping_method
        );

        unset($_SESSION['cart']);

        header("Location: Main.php?controller=donhang&action=detail&id=" . $donhangId);
        exit;
    }
public function dashboard() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'quanly') {
        die("❌ Chỉ quản lý mới xem được dashboard.");
    }

    // Đơn hàng hôm nay
    $todayOrders = $this->model->countOrdersByDate(date('Y-m-d'));

    // Doanh thu hôm nay
    $todayRevenue = $this->model->sumRevenueByDate(date('Y-m-d'));

    // Tồn kho (lấy từ model Kho)
    require_once "models/Kho.php";
    $khoModel = new Kho();
    $stockCount = $khoModel->countAll();  // tổng số lượng tồn kho

    // Trạng thái đơn hàng
    $statusCounts = $this->model->countByStatus();

    include "views/dashboard.php";
}
  public function danhgia() {
    if ($_SESSION['role'] !== 'khachhang') {
        die("❌ Chỉ khách hàng mới được đánh giá đơn hàng.");
    }

    $id = $_GET['id'] ?? 0;
    $userId = $_SESSION['user_id'];
    $order = $this->model->getByIdAndCustomer($id, $userId);

    // Kiểm tra trạng thái và đã có đánh giá chưa
    if (!$order || $order['trang_thai'] !== 'da_giao') {
        echo "<div class='alert alert-warning'>Chỉ đơn hàng đã giao mới được đánh giá.</div>";
        return;
    }
    if ($this->model->hasReview($id)) {
        echo "<div class='alert alert-info'>Bạn đã đánh giá đơn hàng này rồi, không thể đánh giá lại.</div>";
        return;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $noi_dung = trim($_POST['noi_dung']);
        $rating   = intval($_POST['rating']);
        $this->model->addReview($id, $noi_dung, $rating);

        header("Location: Main.php?controller=donhang&action=history");
        exit;
    }

    include "views/khachhang/danhgia.php";
}
}
?>
