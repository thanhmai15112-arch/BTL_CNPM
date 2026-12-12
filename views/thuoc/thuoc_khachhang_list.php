<?php include "views/layout/header.php"; ?>

<div class="container py-4">
    <h2 class="text-primary mb-4">Sản phẩm - Thuốc</h2>
    <div class="row">
        <?php if (!empty($data)): ?>
            <?php foreach($data as $thuoc): ?>
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="public/images/<?= $thuoc['image']; ?>" 
                             class="card-img-top" 
                             alt="<?= $thuoc['ten']; ?>" 
                             style="height:200px; object-fit:cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= $thuoc['ten']; ?></h5>
                            <p class="card-text text-muted" style="font-size:14px;"><?= $thuoc['mo_ta']; ?></p>
                            <p class="text-success fw-bold"><?= number_format($thuoc['gia'], 0, ',', '.') ?> VNĐ</p>
                            
                            <!-- Nút xem chi tiết -->
                            <a href="Main.php?controller=thuoc&action=khachhang_detail&id=<?= $thuoc['id']; ?>" 
                               class="btn btn-info btn-sm mb-2">Xem chi tiết</a>
                            
                            <!-- Nút mua ngay -->
                            <a href="Main.php?controller=cart&action=add&id=<?= $thuoc['id']; ?>" 
                               class="btn btn-primary btn-sm">Mua ngay</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-warning">Không có sản phẩm nào để hiển thị.</div>
        <?php endif; ?>
    </div>
</div>

<?php include "views/layout/footer.php"; ?>
