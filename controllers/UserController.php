<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "models/User.php";
require_once "models/ThongKe.php"; // thêm model thống kê

class UserController {
    // Đăng nhập
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = new User();
            $user = $userModel->checkLogin($_POST['username'], $_POST['password']);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role']    = $user['vai_tro'];

                switch ($_SESSION['role']) {
                    case 'quanly':
                        header("Location: Main.php?controller=user&action=dashboard_quanly");
                        break;
                    case 'nhanvien':
                        header("Location: Main.php?controller=user&action=dashboard_nhanvien");
                        break;
                    case 'khachhang':
                        header("Location: Main.php?controller=user&action=dashboard_khachhang");
                        break;
                    default:
                        header("Location: Main.php?controller=user&action=login");
                }
                exit();
            } else {
                $error = "Sai tài khoản hoặc mật khẩu.";
                include "views/user/login.php";
            }
        } else {
            include "views/user/login.php";
        }
    }

    // Đăng ký
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $userModel = new User();
            $data = [
                'ho_ten'        => $_POST['fullname'],
                'ten_dang_nhap' => $_POST['username'],
                'mat_khau'      => $_POST['password'],
                'email'         => $_POST['email'],
                'so_dien_thoai' => $_POST['phone'],
                'vai_tro'       => $_POST['role'],
                'trang_thai'    => 'hoat_dong'
            ];

            $userId = $userModel->register($data);

            if ($userId) {
                header("Location: Main.php?controller=user&action=login");
                exit();
            } else {
                $error = "Đăng ký thất bại!";
                include "views/user/register.php";
            }
        } else {
            include "views/user/register.php";
        }
    }

    // Quản lý người dùng
    public function manage() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'quanly') {
            die("Không có quyền!");
        }
        $userModel = new User();
        $users = $userModel->getAllUsers();
        include "views/user/manage.php";
    }

    // Sửa thông tin người dùng
    public function edit() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'quanly') {
            die("Không có quyền!");
        }

        $userModel = new User();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $data = [
                'ho_ten'        => $_POST['ho_ten'],
                'ten_dang_nhap' => $_POST['ten_dang_nhap'],
                'email'         => $_POST['email'],
                'so_dien_thoai' => $_POST['so_dien_thoai'],
                'vai_tro'       => $_POST['vai_tro'],
                'trang_thai'    => $_POST['trang_thai']
            ];

            $ok = $userModel->update($id, $data);
            if ($ok) {
                $message = "Cập nhật thành công!";
                header("Location: Main.php?controller=user&action=manage&message=" . urlencode($message));
                exit();
            } else {
                $error = "Cập nhật thất bại!";
                $user = $userModel->getById($id);
                include "views/user/edit.php";
            }
        } else {
            $id = $_GET['id'];
            $user = $userModel->getById($id);
            include "views/user/edit.php";
        }
    }

    // Xóa người dùng
    public function delete() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'quanly') {
            die("Không có quyền!");
        }

        $id = $_GET['id'];
        $userModel = new User();
        $ok = $userModel->delete($id);

        $message = $ok ? "Xóa thành công!" : "Xóa thất bại!";
        header("Location: Main.php?controller=user&action=manage&message=" . urlencode($message));
        exit();
    }

    // Dashboard cho quản lý
    public function dashboard_quanly() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'quanly') {
            die("Không có quyền!");
        }

        $tkModel = new ThongKe();
        $data = [
            'banchay'       => $tkModel->getTopThuocBanChay(10),
            'khachhang'     => $tkModel->getTopKhachHang(10),
            'doanhthu'      => $tkModel->getDoanhThuTheoThang(),
            'doanhthu_loai' => $tkModel->getDoanhThuTheoLoai(),
            'statusCounts'  => $tkModel->getOrderStatusCounts(),
            'stats'         => $tkModel->getQuickStats()
        ];

        include "views/user/dashboard_quanly.php";
    }

    // Dashboard cho nhân viên
    public function dashboard_nhanvien() {
        if (!isset($_SESSION['role']) || $_SESSION['role'] != 'nhanvien') {
            die("Không có quyền!");
        }
        include "views/user/dashboard_nhanvien.php";
    }

    // Dashboard cho khách hàng
    public function dashboard_khachhang() {
        if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['khachhang','quanly'])) {
            die("Không có quyền!");
        }
        include "views/user/dashboard_khachhang.php";
    }

    // Đăng xuất
    public function logout() {
        session_unset();
        session_destroy();
        header("Location: Main.php?controller=user&action=login");
        exit();
    }
}
?>
