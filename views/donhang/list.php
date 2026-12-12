<?php include "views/layout/header.php"; ?>
   <?php include "views/layout/menu.php"; ?>
<div class="container mt-4">
    <h2 class="mb-4 text-primary">Danh sách đơn hàng</h2>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Mã đơn hàng</th>
                <th>Khách hàng</th>
                <th>Nhân viên lập</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($orders)) : ?>
                <?php foreach ($orders as $order) : ?>
                    <tr>
                        <td><?= $order['id'] ?></td>
                        <td>DH<?= str_pad($order['id'], 3, '0', STR_PAD_LEFT) ?></td>
                        <td><?= $order['ten_khach_hang'] ?? 'N/A' ?></td>
                        <td><?= $order['ten_nhan_vien'] ?? 'N/A' ?></td>
                        <td><?= $order['ngay_lap'] ?? $order['created_at'] ?></td>
                        <td class="text-danger fw-bold">
                            <?= number_format($order['tong_tien'], 0, ',', '.') ?> VNĐ
                        </td>
                        <td>
                            <?php 
                                $badgeClass = 'bg-info';
                                if ($order['trang_thai'] === 'da_giao') $badgeClass = 'bg-success';
                                elseif ($order['trang_thai'] === 'huy') $badgeClass = 'bg-danger';
                            ?>
                            <span class="badge <?= $badgeClass ?>"><?= $order['trang_thai'] ?></span>
                        </td>
                        <td>
                            <a href="Main.php?controller=donhang&action=detail&id=<?= $order['id'] ?>" 
                               class="btn btn-sm btn-primary">Chi tiết</a>
                            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'quanly'): ?>
                                <form action="Main.php?controller=donhang&action=updateStatus" method="POST" class="d-inline">
                                    <input type="hidden" name="id" value="<?= $order['id'] ?>">
                                    <select name="trang_thai" class="form-select form-select-sm d-inline w-auto">
                                        <option value="dang_xu_ly" <?= $order['trang_thai']=='dang_xu_ly'?'selected':'' ?>>Đang xử lý</option>
                                        <option value="da_giao" <?= $order['trang_thai']=='da_giao'?'selected':'' ?>>Đã giao</option>
                                        <option value="huy" <?= $order['trang_thai']=='huy'?'selected':'' ?>>Hủy</option>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-warning">Cập nhật</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="8" class="text-center">Không có dữ liệu đơn hàng</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p class="mt-3">
        <a href="Main.php?controller=user&action=logout" class="btn btn-danger">Đăng xuất</a>
    </p>
</div>

<?php include "views/layout/footer.php"; ?>
