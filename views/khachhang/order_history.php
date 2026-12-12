<?php include "views/layout/header.php"; ?>

<div class="container py-4">
    <h2 class="text-primary mb-4">Lịch sử mua hàng</h2>

    <?php if (!empty($orders)): ?>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Ngày đặt</th>
                    <th>Địa chỉ giao</th>
                    <th>Số điện thoại</th>
                    <th>Tổng cộng</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order['id']; ?></td>
                        <td><?= $order['created_at']; ?></td>
                        <td><?= $order['address']; ?></td>
                        <td><?= $order['phone']; ?></td>
                        <td><?= number_format($order['tong_cong'], 0, ',', '.') ?> VNĐ</td>
                        <td>
                            <?php if ($order['trang_thai'] === 'da_giao'): ?>
                                <span class="badge bg-success">Đã giao</span>
                            <?php elseif ($order['trang_thai'] === 'dang_xu_ly'): ?>
                                <span class="badge bg-warning text-dark">Đang xử lý</span>
                            <?php elseif ($order['trang_thai'] === 'huy'): ?>
                                <span class="badge bg-danger">Đã hủy</span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= $order['trang_thai']; ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="Main.php?controller=donhang&action=detail&id=<?= $order['id']; ?>" 
                               class="btn btn-sm btn-info">Xem</a>

                            <?php if ($order['trang_thai'] === 'da_giao'): ?>
                                <a href="Main.php?controller=donhang&action=danhgia&id=<?= $order['id']; ?>" 
                                   class="btn btn-sm btn-warning">Đánh giá</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning">
            Bạn chưa có đơn hàng nào, xin hãy trở lại mua sắm.
        </div>
        <a href="Main.php?controller=product&action=list" class="btn btn-primary">⬅ Tiếp tục mua sắm</a>
    <?php endif; ?>
</div>

<?php include "views/layout/footer.php"; ?>
