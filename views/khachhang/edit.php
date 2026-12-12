<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <h2 class="mb-4 text-warning">Sửa thông tin khách hàng</h2>

    <form action="Main.php?controller=khachhang&action=edit&id=<?= $customer['id'] ?>" method="POST" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input type="text" name="ho_ten" class="form-control" value="<?= $customer['ho_ten'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= $customer['email'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="so_dien_thoai" class="form-control" value="<?= $customer['so_dien_thoai'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <textarea name="dia_chi" class="form-control"><?= $customer['dia_chi'] ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Ngày sinh</label>
            <input type="date" name="ngay_sinh" class="form-control" value="<?= $customer['ngay_sinh'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Giới tính</label>
            <select name="gioi_tinh" class="form-select">
                <option value="Nam" <?= $customer['gioi_tinh']=='Nam'?'selected':'' ?>>Nam</option>
                <option value="Nữ" <?= $customer['gioi_tinh']=='Nữ'?'selected':'' ?>>Nữ</option>
                <option value="Khác" <?= $customer['gioi_tinh']=='Khác'?'selected':'' ?>>Khác</option>
            </select>
        </div>

        <button type="submit" class="btn btn-warning">Cập nhật</button>
        <a href="Main.php?controller=khachhang&action=list" class="btn btn-secondary">Hủy</a>
    </form>
</div>

<?php include "views/layout/footer.php"; ?>
