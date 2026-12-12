<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <h2 class="mb-4 text-primary">Chi tiết đơn hàng #DH<?= str_pad($order['id'], 3, '0', STR_PAD_LEFT) ?></h2>

    <!-- Thông tin chung -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <p><strong>ID:</strong> <?= $order['id'] ?></p>
            <p><strong>Khách hàng:</strong> <?= $order['ten_khach_hang'] ?? 'N/A' ?></p>
            <p><strong>Nhân viên lập:</strong> <?= $order['ten_nhan_vien'] ?? 'N/A' ?></p>
            <p><strong>Ngày đặt:</strong> <?= $order['ngay_lap'] ?? $order['created_at'] ?></p>
            <p><strong>Tổng tiền:</strong> 
                <span class="text-danger fw-bold"><?= number_format($order['tong_tien'], 0, ',', '.') ?> VNĐ</span>
            </p>
            <p><strong>Trạng thái:</strong> 
                <span class="badge bg-info"><?= $order['trang_thai'] ?></span>
            </p>
            <p><strong>Địa chỉ giao hàng:</strong> <?= $order['address'] ?></p>
            <p><strong>SĐT:</strong> <?= $order['phone'] ?></p>
            <p><strong>Phương thức thanh toán:</strong> <?= $order['payment'] ?></p>
            <p><strong>Phương thức giao hàng:</strong> <?= $order['shipping_method'] ?></p>
        </div>
    </div>

    <!-- Danh sách sản phẩm -->
    <h4 class="mb-3">Sản phẩm trong đơn hàng</h4>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Tên thuốc</th>
                <th>Số lượng</th>
                <th>Giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($orderItems)) : ?>
                <?php foreach ($orderItems as $ct) : ?>
                    <tr>
                        <td><?= $ct['ten_thuoc'] ?? 'Thuốc #' . $ct['thuoc_id'] ?></td>
                        <td><?= $ct['so_luong'] ?></td>
                        <td><?= number_format($ct['gia'], 0, ',', '.') ?> VNĐ</td>
                        <td class="text-danger"><?= number_format($ct['so_luong'] * $ct['gia'], 0, ',', '.') ?> VNĐ</td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="4" class="text-center">Không có sản phẩm trong đơn hàng</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Đánh giá của khách hàng -->
    <h4 class="mt-5 mb-3">Đánh giá của khách hàng</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (!empty($reviews)) : ?>
                <?php foreach ($reviews as $rv) : ?>
                    <div class="mb-3 border-bottom pb-2">
                        <p><strong>Số sao:</strong> <?= $rv['rating']; ?>/5</p>
                        <p><strong>Nội dung:</strong> <?= htmlspecialchars($rv['noi_dung']); ?></p>
                        <p class="text-muted"><small>Ngày: <?= $rv['created_at']; ?></small></p>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="text-muted">Chưa có đánh giá cho đơn hàng này.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Nút quay lại -->
    <p class="mt-4">
        <a href="Main.php?controller=donhang&action=list" class="btn btn-secondary">⬅ Quay lại danh sách đơn hàng</a>
    </p>
</div>

<?php include "views/layout/footer.php"; ?>
