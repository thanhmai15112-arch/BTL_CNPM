<?php include "views/layout/header.php"; ?>
   <?php include "views/layout/menu.php"; ?>
<div class="container mt-4">
    <h2 class="mb-4 text-primary">Danh sách nhà cung cấp</h2>

    <p>
        <a href="Main.php?controller=nhacungcap&action=add" 
           class="btn btn-success">+ Thêm nhà cung cấp mới</a>
    </p>

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Tên nhà cung cấp</th>
                <th>Địa chỉ</th>
                <th>Số điện thoại</th>
                <th>Email</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($data)) : ?>
                <?php foreach ($data as $ncc) : ?>
                    <tr>
                        <td><?= htmlspecialchars($ncc['id'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ncc['ten_nha_cung_cap'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ncc['dia_chi'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ncc['so_dien_thoai'] ?? '') ?></td>
                        <td><?= htmlspecialchars($ncc['email'] ?? '') ?></td>
                        <td>
                            <a href="Main.php?controller=nhacungcap&action=edit&id=<?= $ncc['id']; ?>" 
                               class="btn btn-warning btn-sm">Sửa</a>
                            <a href="Main.php?controller=nhacungcap&action=delete&id=<?= $ncc['id']; ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Bạn có chắc muốn xóa nhà cung cấp này?')">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Không có dữ liệu nhà cung cấp</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "views/layout/footer.php"; ?>
