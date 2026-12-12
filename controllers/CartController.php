<?php
// Chỉ khởi tạo session nếu chưa có
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class CartController {
    // Hiển thị giỏ hàng
    public function view() {
        $cart = $_SESSION['cart'] ?? [];
        include "views/cart/cart.php";
    }

    // Thêm sản phẩm vào giỏ
    public function add() {
        $id        = $_GET['id'] ?? null;
        $ten_thuoc = $_GET['ten'] ?? 'Sản phẩm';
        $gia       = $_GET['gia'] ?? 0;
        $anh       = $_GET['anh'] ?? 'default.jpg';

        if ($id === null) {
            header("Location: Main.php?controller=cart&action=view");
            exit;
        }

        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = [
                'id'        => $id,
                'ten_thuoc' => $ten_thuoc,
                'gia'       => $gia,
                'anh'       => $anh,
                'so_luong'  => 1
            ];
        } else {
            $_SESSION['cart'][$id]['so_luong']++;
        }

        header("Location: Main.php?controller=cart&action=view");
        exit;
    }

    // Cập nhật số lượng
    public function update() {
        $id        = $_POST['id'] ?? null;
        $so_luong  = $_POST['so_luong'] ?? 1;

        if ($id !== null && isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['so_luong'] = max(1, (int)$so_luong);
        }

        header("Location: Main.php?controller=cart&action=view");
        exit;
    }

    // Xóa sản phẩm khỏi giỏ
    public function remove() {
        $id = $_GET['id'] ?? null;
        if ($id !== null && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header("Location: Main.php?controller=cart&action=view");
        exit;
    }

    // Xóa toàn bộ giỏ hàng
    public function clear() {
        unset($_SESSION['cart']);
        header("Location: Main.php?controller=cart&action=view");
        exit;
    }
}
?>
