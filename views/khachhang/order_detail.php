<?php include "views/layout/header.php"; ?>

<div class="container py-4">
    <h2 class="text-primary mb-4">
        Chi tiết đơn hàng #DH<?= str_pad($order['id'], 3, '0', STR_PAD_LEFT) ?>
    </h2>

    <!-- Thông tin chung -->
    <p><strong>Ngày đặt:</strong> <?= htmlspecialchars($order['created_at'] ?? '') ?></p>
    <p><strong>Trạng thái:</strong> <?= htmlspecialchars($order['trang_thai'] ?? '') ?></p>
    <p><strong>Tổng tiền:</strong> 
        <span class="text-success fw-bold"><?= number_format($order['tong_tien'] ?? 0, 0, ',', '.') ?> VNĐ</span>
    </p>

    <!-- Danh sách sản phẩm -->
    <h4 class="mt-4">Danh sách sản phẩm</h4>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Tên thuốc</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($orderItems)): ?>
                <?php foreach($orderItems as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['ten_thuoc'] ?? '') ?></td>
                        <td><?= htmlspecialchars($item['so_luong'] ?? 0) ?></td>
                        <td><?= number_format($item['gia'] ?? 0, 0, ',', '.') ?> VNĐ</td>
                        <td><?= number_format(($item['gia'] ?? 0) * ($item['so_luong'] ?? 0), 0, ',', '.') ?> VNĐ</td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">Không có sản phẩm nào trong đơn hàng.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Đánh giá của bạn -->
    <h4 class="mt-5 mb-3">Đánh giá của bạn</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $rv): ?>
                    <div class="mb-3 border-bottom pb-2">
                        <p><strong>Số sao:</strong> <?= $rv['rating']; ?>/5</p>
                        <p><strong>Nội dung:</strong> <?= htmlspecialchars($rv['noi_dung']); ?></p>
                        <p class="text-muted"><small>Ngày: <?= $rv['created_at']; ?></small></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">Bạn chưa đánh giá đơn hàng này.</p>
                <?php if ($order['trang_thai'] === 'da_giao'): ?>
                    <a href="Main.php?controller=donhang&action=danhgia&id=<?= $order['id']; ?>" 
                       class="btn btn-warning">Đánh giá ngay</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Nút quay lại -->
    <p class="mt-4">
        <a href="Main.php?controller=donhang&action=history" class="btn btn-secondary">⬅ Quay lại lịch sử đơn hàng</a>
    </p>
</div>

<?php include "views/layout/footer.php"; ?>
