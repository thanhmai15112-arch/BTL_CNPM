<?php include "views/layout/header.php"; ?>

<div class="container py-4">
    <h2 class="text-primary mb-4">Lịch sử đơn hàng</h2>
    <?php if (!empty($orders)): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>Mã đơn</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($orders as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order['id'] ?? '') ?></td>
                        <td><?= htmlspecialchars($order['created_at'] ?? '') ?></td>
                        <td class="text-success fw-bold"><?= number_format($order['tong_tien'] ?? 0, 0, ',', '.') ?> VNĐ</td>
                        <td><?= htmlspecialchars($order['trang_thai'] ?? '') ?></td>
                        <td>
                            <a href="Main.php?controller=donhang&action=detail&id=<?= $order['id']; ?>" 
                               class="btn btn-info btn-sm">Xem</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">Bạn chưa có đơn hàng nào.</div>
    <?php endif; ?>
</div>

<?php include "views/layout/footer.php"; ?>
