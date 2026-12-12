<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <div class="row">
        <!-- Ảnh thuốc -->
        <div class="col-md-4">
            <img src="uploads/<?= $thuoc['anh'] ?>" alt="<?= $thuoc['ten_thuoc'] ?>" class="img-fluid rounded shadow-sm">
        </div>

        <!-- Thông tin chi tiết -->
        <div class="col-md-8">
            <h2 class="text-primary"><?= $thuoc['ten_thuoc'] ?></h2>
            <p><strong>Giá:</strong> <span class="text-danger"><?= number_format($thuoc['gia'], 0, ',', '.') ?> VNĐ</span></p>
            <p><strong>Hạn sử dụng:</strong> <?= $thuoc['han_su_dung'] ?></p>
            <p><strong>Nhà sản xuất:</strong> <?= $thuoc['nha_cung_cap'] ?></p>
            <p><strong>Hướng dẫn sử dụng:</strong> <?= $thuoc['huong_dan'] ?></p>

            <!-- Nút thêm vào giỏ hàng -->
            <form method="POST" action="Main.php?controller=cart&action=add" class="mt-3">
                <input type="hidden" name="id" value="<?= $thuoc['id'] ?>">
                <div class="d-flex mb-3">
                    <input type="number" name="so_luong" value="1" min="1" class="form-control me-2" style="width:100px;">
                    <button type="submit" class="btn btn-success">🛒 Thêm vào giỏ hàng</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Đánh giá và bình luận -->
    <div class="mt-5">
        <h4 class="mb-3">Đánh giá & Bình luận</h4>
        <?php if (!empty($reviews)) : ?>
            <?php foreach ($reviews as $rv) : ?>
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title"><?= $rv['ten_khach'] ?> 
                            <small class="text-muted">(<?= $rv['created_at'] ?>)</small>
                        </h6>
                        <p class="card-text"><?= $rv['comment'] ?></p>
                        <p class="text-warning">⭐ <?= $rv['rating'] ?>/5</p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <p class="text-muted">Chưa có đánh giá nào cho thuốc này.</p>
        <?php endif; ?>

        <form method="POST" action="Main.php?controller=thuoc&action=addReview" class="mt-3">
            <input type="hidden" name="thuoc_id" value="<?= $thuoc['id'] ?>">
            <div class="mb-3">
                <label for="comment" class="form-label">Viết bình luận của bạn:</label>
                <textarea id="comment" name="comment" class="form-control" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="rating" class="form-label">Đánh giá (1-5 sao):</label>
                <select id="rating" name="rating" class="form-select" required>
                    <option value="5">⭐ 5</option>
                    <option value="4">⭐ 4</option>
                    <option value="3">⭐ 3</option>
                    <option value="2">⭐ 2</option>
                    <option value="1">⭐ 1</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
        </form>
    </div>

    <p class="mt-4">
        <a href="Main.php?controller=thuoc&action=list" class="btn btn-secondary">⬅ Quay lại danh sách thuốc</a>
    </p>
</div>

<?php include "views/layout/footer.php"; ?>
