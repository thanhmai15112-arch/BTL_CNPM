<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu - Nhà thuốc EAUT</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="glass-card shadow-lg">
        <h3>Forgot Password</h3>
        <p>Enter your email to reset password</p>

        <form method="POST" action="Main.php?controller=user&action=forgotPassword">
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <button type="submit" class="btn-glass">Send Reset Link</button>

            <p class="mt-3">
                <a href="Main.php?controller=user&action=login">⬅ Back to Login</a>
            </p>
        </form>
    </div>
</body>
</html>
