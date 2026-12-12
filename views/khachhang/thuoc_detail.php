<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <?php if (!empty($thuoc)): ?>
        <div class="row">
            <div class="col-md-5">
                <?php if (!empty($thuoc['anh'])): ?>
                    <img src="assets/images/<?= htmlspecialchars($thuoc['anh']); ?>" 
                         class="img-fluid rounded shadow-sm" 
                         alt="<?= htmlspecialchars($thuoc['ten_thuoc']); ?>">
                <?php else: ?>
                    <div class="alert alert-secondary">Không có ảnh sản phẩm</div>
                <?php endif; ?>
            </div>
            <div class="col-md-7">
                <h2 class="text-primary"><?= htmlspecialchars($thuoc['ten_thuoc']); ?></h2>
                <p class="text-muted"><?= htmlspecialchars($thuoc['mo_ta']); ?></p>
                <h4 class="text-success fw-bold">
                    <?= number_format($thuoc['gia'], 0, ',', '.') ?> VNĐ
                </h4>
                <p><strong>Phân loại:</strong> <?= htmlspecialchars($thuoc['phan_loai']); ?></p>
                <p><strong>Nhà cung cấp:</strong> <?= htmlspecialchars($thuoc['ten_nha_cung_cap']); ?></p>
                <p><strong>Hạn sử dụng:</strong> <?= htmlspecialchars($thuoc['han_su_dung']); ?></p>
                <p><strong>Số lượng còn:</strong> <?= htmlspecialchars($thuoc['so_luong']); ?></p>
                
                <a href="Main.php?controller=cart&action=add&id=<?= $thuoc['id']; ?>" 
                   class="btn btn-primary btn-lg mt-3">Mua ngay</a>
                <a href="Main.php?controller=thuoc&action=khachhang_list" 
                   class="btn btn-secondary btn-lg mt-3">⬅ Quay lại danh sách</a>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-danger">Không tìm thấy sản phẩm.</div>
    <?php endif; ?>
</div>

<?php include "views/layout/footer.php"; ?>
