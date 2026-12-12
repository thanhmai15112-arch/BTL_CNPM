<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách nhân viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include "views/layout/header.php"; ?>
    <?php include "views/layout/menu.php"; ?>

    <div class="container mt-4">
        <h2 class="mb-3">Danh sách nhân viên</h2>
        <a href="Main.php?controller=nhanvien&action=create" class="btn btn-primary mb-3">➕ Thêm nhân viên</a>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Mã NV</th>
                    <th>Họ tên</th>
                    <th>Giới tính</th>
                    <th>Ngày sinh</th>
                    <th>SĐT</th>
                    <th>Email</th>
                    <th>Chức vụ</th>
                    <th>Lương</th>
                    <th>Ngày vào làm</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($nhanviens)): ?>
                    <?php foreach ($nhanviens as $nv): ?>
                        <tr>
                            <td><?= htmlspecialchars($nv['id']) ?></td>
                            <td><?= htmlspecialchars($nv['ma_nv']) ?></td>
                            <td><?= htmlspecialchars($nv['ho_ten']) ?></td>
                            <td><?= htmlspecialchars($nv['gioi_tinh']) ?></td>
                            <td><?= htmlspecialchars($nv['ngay_sinh']) ?></td>
                            <td><?= htmlspecialchars($nv['so_dien_thoai']) ?></td>
                            <td><?= htmlspecialchars($nv['email']) ?></td>
                            <td><?= htmlspecialchars($nv['chuc_vu']) ?></td>
                            <td><?= htmlspecialchars($nv['luong']) ?></td>
                            <td><?= htmlspecialchars($nv['ngay_vao_lam']) ?></td>
                            <td><?= htmlspecialchars($nv['trang_thai']) ?></td>
                            <td>
                                <a href="Main.php?controller=nhanvien&action=edit&id=<?= $nv['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                                <a href="Main.php?controller=nhanvien&action=delete&id=<?= $nv['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa nhân viên này?')">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="text-center">Chưa có nhân viên nào</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php include "views/layout/footer.php"; ?>

    <!-- Bootstrap JS để menu ấn được -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
