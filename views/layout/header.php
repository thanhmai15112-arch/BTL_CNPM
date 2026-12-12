<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Nhà thuốc EAUT</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Header -->
    <header class="header-pastel shadow-sm">
        <div class="container-fluid d-flex justify-content-between align-items-center py-3">
            <!-- Logo / Tên hệ thống -->
            <h1 class="h4 mb-0 fw-bold">🏥 Nhà thuốc EAUT</h1>

            <!-- Thanh tìm kiếm -->
            <form class="d-flex" style="max-width:400px;" method="GET" action="Main.php">
                <input type="hidden" name="controller" value="thuoc">
                <input type="hidden" name="action" value="search">
                <input class="form-control me-2" type="search" name="keyword" placeholder="Tìm theo ID, tên hoặc danh mục...">
                <button class="btn btn-light" type="submit">🔍 Tìm</button>
            </form>

            <!-- Menu ngang -->
            <nav>
                <ul class="nav">
                    <li class="nav-item"><a class="nav-link" href="Main.php?controller=user&action=dashboard_khachhang">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="Main.php?controller=thuoc&action=khachhang_list">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="Main.php?controller=cart&action=view">Giỏ hàng</a></li>
                    <li class="nav-item"><a class="nav-link" href="Main.php?controller=checkout&action=index">Thanh toán</a></li>
                    <li class="nav-item"><a class="nav-link" href="Main.php?controller=donhang&action=list">Đơn hàng</a></li>
                    <li class="nav-item"><a class="nav-link" href="Main.php?controller=donhang&action=history">Lịch sử mua hàng</a></li>
                    <li class="nav-item"><a class="nav-link text-danger fw-bold" href="Main.php?controller=user&action=logout">Đăng xuất</a></li>
                </ul>
            </nav>

            <!-- 🔔 Chuông thông báo -->
            <button class="btn btn-light position-relative ms-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNotifications" aria-controls="offcanvasNotifications">
                <i class="bi bi-bell"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?= isset($_SESSION['notifications'][$_SESSION['user_id']]) 
                        ? count($_SESSION['notifications'][$_SESSION['user_id']]) 
                        : 0 ?>
                </span>
            </button>
        </div>

        <!-- Offcanvas thông báo -->
        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNotifications" aria-labelledby="offcanvasNotificationsLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title text-primary" id="offcanvasNotificationsLabel">Thông báo của bạn</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Đóng"></button>
            </div>
            <div class="offcanvas-body">
                <?php 
                $userId = $_SESSION['user_id'] ?? null;
                $notifications = $_SESSION['notifications'][$userId] ?? [];
                if (!empty($notifications)) : ?>
                    <ul class="list-group">
                        <?php foreach ($notifications as $index => $noti) : ?>
                            <li class="list-group-item <?= !empty($noti['is_read']) && $noti['is_read'] ? '' : 'list-group-item-info'; ?>">
                                <div>
                                    <strong><?= htmlspecialchars($noti['title']) ?></strong><br>
                                    <small class="text-muted"><?= $noti['created_at'] ?></small>
                                    <p class="mb-1"><?= htmlspecialchars($noti['message']) ?></p>
                                </div>
                                <?php if (!empty($noti['link'])) : ?>
                                    <a href="<?= $noti['link'] ?>" class="btn btn-sm btn-outline-primary">Xem chi tiết</a>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else : ?>
                    <div class="alert alert-info">Bạn chưa có thông báo nào.</div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Nội dung chính -->
    <main class="container flex-grow-1 mt-4">
