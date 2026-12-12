<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa thông tin nhân viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-3">Sửa thông tin nhân viên</h2>
    <form action="Main.php?controller=nhanvien&action=update&id=<?= $nhanvien['id'] ?>" method="POST">
        <div class="mb-3">
            <label class="form-label">Mã nhân viên</label>
            <input type="text" name="ma_nv" class="form-control" value="<?= htmlspecialchars($nhanvien['ma_nv']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input type="text" name="ho_ten" class="form-control" value="<?= htmlspecialchars($nhanvien['ho_ten']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Giới tính</label>
            <select name="gioi_tinh" class="form-select">
                <option value="Nam" <?= $nhanvien['gioi_tinh']=='Nam'?'selected':'' ?>>Nam</option>
                <option value="Nữ" <?= $nhanvien['gioi_tinh']=='Nữ'?'selected':'' ?>>Nữ</option>
                <option value="Khác" <?= $nhanvien['gioi_tinh']=='Khác'?'selected':'' ?>>Khác</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Ngày sinh</label>
            <input type="date" name="ngay_sinh" class="form-control" value="<?= htmlspecialchars($nhanvien['ngay_sinh']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="so_dien_thoai" class="form-control" value="<?= htmlspecialchars($nhanvien['so_dien_thoai']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($nhanvien['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" name="dia_chi" class="form-control" value="<?= htmlspecialchars($nhanvien['dia_chi']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Chức vụ</label>
            <input type="text" name="chuc_vu" class="form-control" value="<?= htmlspecialchars($nhanvien['chuc_vu']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Lương</label>
            <input type="number" step="0.01" name="luong" class="form-control" value="<?= htmlspecialchars($nhanvien['luong']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Ngày vào làm</label>
            <input type="date" name="ngay_vao_lam" class="form-control" value="<?= htmlspecialchars($nhanvien['ngay_vao_lam']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="trang_thai" class="form-select">
                <option value="Đang làm" <?= $nhanvien['trang_thai']=='Đang làm'?'selected':'' ?>>Đang làm</option>
                <option value="Nghỉ việc" <?= $nhanvien['trang_thai']=='Nghỉ việc'?'selected':'' ?>>Nghỉ việc</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Cập nhật</button>
        <a href="Main.php?controller=nhanvien&action=list" class="btn btn-secondary">Hủy</a>
    </form>
</div>
</body>
</html>
