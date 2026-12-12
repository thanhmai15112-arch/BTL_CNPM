<?php include "views/layout/header.php"; ?>
   <?php include "views/layout/menu.php"; ?>
<div class="container mt-4">
    <h2 class="mb-4 text-primary">Danh sách khách hàng</h2>

    <a href="Main.php?controller=khachhang&action=create" class="btn btn-success mb-3">➕ Thêm khách hàng</a>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>SĐT</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($customers)) : ?>
                <?php foreach ($customers as $kh) : ?>
                    <tr>
                        <td><?= $kh['id'] ?></td>
                        <td><?= $kh['ho_ten'] ?></td>
                        <td><?= $kh['email'] ?></td>
                        <td><?= $kh['so_dien_thoai'] ?></td>
                        <td><?= $kh['vai_tro'] ?></td>
                        <td><?= $kh['trang_thai'] ?></td>
                        <td>
                            <a href="Main.php?controller=khachhang&action=detail&id=<?= $kh['id'] ?>" class="btn btn-sm btn-primary">Chi tiết</a>
                            <a href="Main.php?controller=khachhang&action=edit&id=<?= $kh['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                            <a href="Main.php?controller=khachhang&action=delete&id=<?= $kh['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="7" class="text-center">Không có khách hàng nào</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include "views/layout/footer.php"; ?>
