<?php include "views/layout/header.php"; ?>

<div class="container py-4">
    <h2 class="text-primary mb-4">
        <?php if (!empty($searchKeyword)): ?>
            Kết quả tìm kiếm cho từ khóa: 
            <span class="text-danger"><?= htmlspecialchars($searchKeyword); ?></span>
            <a href="Main.php?controller=thuoc&action=khachhang_list" 
               class="btn btn-sm btn-outline-secondary ms-3">Xem tất cả sản phẩm</a>
        <?php elseif (!empty($_GET['phan_loai'])): ?>
            Danh sách sản phẩm: <?= htmlspecialchars($_GET['phan_loai']); ?>
        <?php else: ?>
            Danh sách tất cả sản phẩm
        <?php endif; ?>
    </h2>

    <div class="row">
        <?php if (!empty($data)): ?>
            <?php foreach($data as $thuoc): ?>
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm h-100">
                        <!-- Hiển thị ảnh từ assets/images -->
                        <img src="assets/images/<?= htmlspecialchars($thuoc['anh'] ?? '') ?>" 
                             class="card-img-top" 
                             alt="<?= htmlspecialchars($thuoc['ten_thuoc'] ?? 'Ảnh thuốc') ?>" 
                             style="height:200px; object-fit:cover;">
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= htmlspecialchars($thuoc['ten_thuoc'] ?? '') ?></h5>
                            <p class="card-text text-muted" style="font-size:14px;">
                                <?= htmlspecialchars($thuoc['mo_ta'] ?? '') ?>
                            </p>
                            <p class="text-success fw-bold">
                                <?php if (isset($thuoc['gia'])): ?>
                                    <?= number_format($thuoc['gia'], 0, ',', '.') ?> VNĐ
                                <?php endif; ?>
                            </p>
                            <p class="text-secondary" style="font-size:13px;">
                                Phân loại: <?= htmlspecialchars($thuoc['phan_loai'] ?? '') ?><br>
                                Nhà cung cấp: <?= htmlspecialchars($thuoc['ten_nha_cung_cap'] ?? '') ?>
                            </p>
                            
                            <!-- Nút xem chi tiết -->
                            <a href="Main.php?controller=thuoc&action=khachhang_detail&id=<?= $thuoc['id']; ?>" 
                               class="btn btn-info btn-sm mb-2">Xem chi tiết</a>
                            
                            <!-- Nút mua ngay -->
                            <a href="Main.php?controller=cart&action=add&id=<?= $thuoc['id']; ?>&ten=<?= urlencode($thuoc['ten_thuoc']); ?>&gia=<?= (int)$thuoc['gia']; ?>" 
                               class="btn btn-primary btn-sm">Mua ngay</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-warning">
                <?php if (!empty($searchKeyword)): ?>
                    Không tìm thấy sản phẩm nào cho từ khóa 
                    "<strong><?= htmlspecialchars($searchKeyword); ?></strong>".
                <?php else: ?>
                    Không có sản phẩm nào để hiển thị.
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "views/layout/footer.php"; ?>
