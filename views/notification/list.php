<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <h2 class="mb-4 text-warning">Thông báo của bạn</h2>

    <?php if (!empty($notifications)) : ?>
        <ul class="list-group">
            <?php foreach ($notifications as $index => $noti) : ?>
                <li class="list-group-item d-flex justify-content-between align-items-center 
                    <?= !empty($noti['is_read']) && $noti['is_read'] ? '' : 'list-group-item-warning'; ?>">
                    
                    <div>
                        <h6 class="mb-1">
                            <?php if ($noti['type'] == 'khuyenmai') : ?>
                                <span class="badge bg-success me-2">Khuyến mãi</span>
                            <?php elseif ($noti['type'] == 'donhang') : ?>
                                <span class="badge bg-info me-2">Đơn hàng</span>
                            <?php elseif ($noti['type'] == 'nhacnho') : ?>
                                <span class="badge bg-primary me-2">Nhắc nhở</span>
                            <?php endif; ?>
                            <?= htmlspecialchars($noti['title']) ?>
                        </h6>
                        <small class="text-muted"><?= $noti['created_at'] ?></small>
                        <p class="mt-2"><?= htmlspecialchars($noti['message']) ?></p>
                    </div>

                    <div class="d-flex flex-column align-items-end">
                        <?php if (!empty($noti['link'])) : ?>
                            <a href="<?= $noti['link'] ?>" class="btn btn-sm btn-outline-primary mb-1">Xem chi tiết</a>
                        <?php endif; ?>

                        <?php if (empty($noti['is_read']) || !$noti['is_read']) : ?>
                            <a href="Main.php?controller=notification&action=markAsRead&id=<?= $index ?>" 
                               class="btn btn-sm btn-outline-success">Đánh dấu đã đọc</a>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else : ?>
        <div class="alert alert-info">Bạn chưa có thông báo nào.</div>
    <?php endif; ?>

    <p class="mt-4">
        <a href="Main.php?controller=user&action=dashboard_khachhang" class="btn btn-secondary">⬅ Quay lại trang khách hàng</a>
        <a href="Main.php?controller=user&action=logout" class="btn btn-danger">Đăng xuất</a>
    </p>
</div>

<?php include "views/layout/footer.php"; ?>
