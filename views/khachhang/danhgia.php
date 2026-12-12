<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <h2 class="mb-4 text-primary">
        Đánh giá đơn hàng #DH<?= str_pad($order['id'], 3, '0', STR_PAD_LEFT) ?>
    </h2>

    <!-- Thông tin đơn hàng -->
    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Ngày đặt:</strong> <?= htmlspecialchars($order['created_at']); ?></p>
            <p><strong>Địa chỉ giao:</strong> <?= htmlspecialchars($order['address']); ?></p>
            <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($order['phone']); ?></p>
            <p><strong>Tổng cộng:</strong> <?= number_format($order['tong_cong'], 0, ',', '.'); ?> VNĐ</p>
            <p><strong>Trạng thái:</strong> 
                <span class="badge bg-success">Đã giao</span>
            </p>
        </div>
    </div>

    <!-- Form đánh giá -->
    <form method="post" class="card p-4 shadow-sm">
        <div class="mb-3">
            <label class="form-label">Nội dung đánh giá</label>
            <textarea name="noi_dung" class="form-control" rows="4" 
                      placeholder="Nhập cảm nhận của bạn..." required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Số sao</label>
            <select name="rating" class="form-select" required>
                <option value="5">★★★★★ - Rất hài lòng</option>
                <option value="4">★★★★ - Hài lòng</option>
                <option value="3">★★★ - Bình thường</option>
                <option value="2">★★ - Chưa tốt</option>
                <option value="1">★ - Rất tệ</option>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success">Gửi đánh giá</button>
            <a href="Main.php?controller=donhang&action=history" class="btn btn-secondary">⬅ Quay lại lịch sử</a>
        </div>
    </form>
</div>

<?php include "views/layout/footer.php"; ?>
