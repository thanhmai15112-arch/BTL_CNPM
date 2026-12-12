<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết nhân viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-3">Thông tin chi tiết nhân viên</h2>
    <?php if (!empty($nhanvien)): ?>
        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <td><?= htmlspecialchars($nhanvien['id']) ?></td>
            </tr>
            <tr>
                <th>Mã NV</th>
                <td><?= htmlspecialchars($nhanvien['ma_nv']) ?></td>
            </tr>
            <tr>
                <th>Họ tên</th>
                <td><?= htmlspecialchars($nhanvien['ho_ten']) ?></td>
            </tr>
            <tr>
                <th>Giới tính</th>
                <td><?= htmlspecialchars($nhanvien['gioi_tinh']) ?></td>
            </tr>
            <tr>
                <th>Ngày sinh</th>
                <td><?= htmlspecialchars($nhanvien['ngay_sinh']) ?></td>
            </tr>
            <tr>
                <th>Số điện thoại</th>
                <td><?= htmlspecialchars($nhanvien['so_dien_thoai']) ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($nhanvien['email']) ?></td>
            </tr>
            <tr>
                <th>Địa chỉ</th>
                <td><?= htmlspecialchars($nhanvien['dia_chi']) ?></td>
            </tr>
            <tr>
                <th>Chức vụ</th>
                <td><?= htmlspecialchars($nhanvien['chuc_vu']) ?></td>
            </tr>
            <tr>
                <th>Lương</th>
                <td><?= htmlspecialchars($nhanvien['luong']) ?></td>
            </tr>
            <tr>
                <th>Ngày vào làm</th>
                <td><?= htmlspecialchars($nhanvien['ngay_vao_lam']) ?></td>
            </tr>
            <tr>
                <th>Trạng thái</th>
                <td><?= htmlspecialchars($nhanvien['trang_thai']) ?></td>
            </tr>
        </table>
        <a href="Main.php?controller=nhanvien&action=list" class="btn btn-secondary">Quay lại danh sách</a>
        <a href="Main.php?controller=nhanvien&action=edit&id=<?= $nhanvien['id'] ?>" class="btn btn-warning">✏ Sửa</a>
        <a href="Main.php?controller=nhanvien&action=delete&id=<?= $nhanvien['id'] ?>" class="btn btn-danger" onclick="return confirm('Bạn có chắc muốn xóa nhân viên này?')">🗑 Xóa</a>
    <?php else: ?>
        <p class="text-danger">Không tìm thấy nhân viên.</p>
        <a href="Main.php?controller=nhanvien&action=list" class="btn btn-secondary">Quay lại danh sách</a>
    <?php endif; ?>
</div>
</body>
</html>
