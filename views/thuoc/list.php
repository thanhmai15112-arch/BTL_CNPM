<?php include "views/layout/header.php"; ?>
<?php include "views/layout/menu.php"; ?>

<div class="container py-4">
    <h2 class="text-primary mb-3">Danh sách thuốc</h2>

    <p>
        <a href="Main.php?controller=thuoc&action=add" class="btn btn-success">+ Thêm thuốc mới</a>
    </p>

    <table class="table table-bordered table-hover mt-3">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Mã thuốc</th>
                <th>Tên thuốc</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data)) : ?>
                <?php foreach ($data as $thuoc) : ?>
                    <tr>
                        <td><?= htmlspecialchars($thuoc['id'] ?? '') ?></td>
                        <td><?= htmlspecialchars($thuoc['ma_thuoc'] ?? '') ?></td>
                        <td><?= htmlspecialchars($thuoc['ten_thuoc'] ?? '') ?></td>
                        <td>
                            <?php if (isset($thuoc['gia'])): ?>
                                <?= number_format($thuoc['gia'], 0, ',', '.') ?> VNĐ
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($thuoc['so_luong'] ?? '') ?></td>
                        <td>
                            <?php if ($thuoc['trang_thai'] === 'hien'): ?>
                                <span class="badge bg-success">Đang hiển thị</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Đang ẩn</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="Main.php?controller=thuoc&action=edit&id=<?= $thuoc['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                            <a href="Main.php?controller=thuoc&action=delete&id=<?= $thuoc['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
                            <?php if ($thuoc['trang_thai'] === 'hien'): ?>
                                <a href="Main.php?controller=thuoc&action=toggle&id=<?= $thuoc['id'] ?>" class="btn btn-sm btn-secondary">Ẩn</a>
                            <?php else: ?>
                                <a href="Main.php?controller=thuoc&action=toggle&id=<?= $thuoc['id'] ?>" class="btn btn-sm btn-success">Hiện</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="7" class="text-center text-muted">Không có dữ liệu thuốc</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "views/layout/footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
