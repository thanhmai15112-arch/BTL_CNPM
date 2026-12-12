<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['role'])) {
    switch ($_SESSION['role']) {
        case 'khachhang':
            header("Location: Main.php?controller=user&action=dashboard_khachhang");
            exit;
        case 'quanly':
            header("Location: Main.php?controller=user&action=dashboard_quanly");
            exit;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Nhà thuốc EAUT</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Wrapper căn giữa -->
    <div class="auth-wrapper d-flex justify-content-center align-items-center" style="min-height:100vh;">
        <div class="glass-card shadow-lg">
            <h3>Welcome Back</h3>
            <p>Sign in to your account</p>

            <?php if (isset($error)) : ?>
                <p style="color:red;"><?= $error ?></p>
            <?php endif; ?>

            <form method="POST" action="Main.php?controller=user&action=login">
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" 
                           placeholder="Enter username" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" 
                           placeholder="Enter password" required>
                </div>

                <div class="mb-3 d-flex justify-content-between">
                    <label><input type="checkbox" name="remember"> Remember me</label>
                    <a href="Main.php?controller=user&action=forgotPassword">Forgot password?</a>
                </div>

                <button type="submit" class="btn-glass w-100">Sign In</button>

                <p class="mt-3 text-center">Don’t have an account? 
                    <a href="Main.php?controller=user&action=register"><strong>Sign up</strong></a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>
