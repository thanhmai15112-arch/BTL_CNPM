<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <h2 class="mb-4 text-primary">🔄 Cập nhật trạng thái đơn hàng #<?= $donhang['ma_don_hang'] ?></h2>

    <table class="table table-bordered mb-4">
        <tr>
            <th>Mã đơn hàng</th>
            <td><?= $donhang['ma_don_hang'] ?></td>
        </tr>
        <tr>
            <th>Khách hàng</th>
            <td><?= $donhang['khach_hang_id'] ?></td>
        </tr>
        <tr>
            <th>Ngày đặt</th>
            <td><?= $donhang['ngay_dat'] ?></td>
        </tr>
        <tr>
            <th>Tổng tiền</th>
            <td><?= number_format($donhang['tong_tien'], 0, ',', '.') ?> VNĐ</td>
        </tr>
        <tr>
            <th>Trạng thái hiện tại</th>
            <td>
                <?php if ($donhang['trang_thai'] == 'Đã giao') : ?>
                    <span class="badge bg-success">Đã giao</span>
                <?php elseif ($donhang['trang_thai'] == 'Đang xử lý') : ?>
                    <span class="badge bg-warning text-dark">Đang xử lý</span>
                <?php elseif ($donhang['trang_thai'] == 'Hủy') : ?>
                    <span class="badge bg-danger">Đã hủy</span>
                <?php else : ?>
                    <span class="badge bg-secondary"><?= $donhang['trang_thai'] ?></span>
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <!-- Form cập nhật trạng thái -->
    <form method="POST" action="Main.php?controller=donhang&action=updateStatus" style="max-width:400px;">
        <input type="hidden" name="id" value="<?= $donhang['id'] ?>">

        <div class="mb-3">
            <label for="trang_thai" class="form-label">Chọn trạng thái mới:</label>
            <select id="trang_thai" name="trang_thai" class="form-select" required>
                <option value="Đang xử lý" <?= $donhang['trang_thai'] == 'Đang xử lý' ? 'selected' : '' ?>>Đang xử lý</option>
                <option value="Đã giao" <?= $donhang['trang_thai'] == 'Đã giao' ? 'selected' : '' ?>>Đã giao</option>
                <option value="Hủy" <?= $donhang['trang_thai'] == 'Hủy' ? 'selected' : '' ?>>Hủy</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="Main.php?controller=donhang&action=list" class="btn btn-secondary ms-2">Quay lại danh sách</a>
    </form>
</div>

<?php include "views/layout/footer.php"; ?>
