<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - Nhà thuốc EAUT</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Wrapper căn giữa -->
    <div class="auth-wrapper d-flex justify-content-center align-items-center" style="min-height:100vh;">
        <div class="glass-card shadow-lg">
            <h3>Create Account</h3>
            <p>Sign up to get started</p>

            <form method="POST" action="Main.php?controller=user&action=register">
                <div class="mb-3">
                    <input type="text" name="fullname" class="form-control" placeholder="Enter your name" required>
                </div>
                <div class="mb-3">
                    <input type="text" name="email" class="form-control" placeholder="Enter email" required>
                </div>
                <div class="mb-3">
                    <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required>
                </div>
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Create a password" required>
                </div>
                <div class="mb-3">
                    <select name="role" class="form-select" required>
                        <option value="" disabled selected>-- Select Role --</option>
                        <option value="khachhang">Khách hàng</option>
                        <option value="nhanvien">Nhân viên</option>
                        <option value="quanly">Quản lý</option>
                    </select>
                </div>

                <button type="submit" class="btn-glass w-100">Sign Up</button>

                <p class="mt-3 text-center">Already have an account? 
                    <a href="Main.php?controller=user&action=login"><strong>Sign in</strong></a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>
