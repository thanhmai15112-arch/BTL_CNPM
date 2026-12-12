<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <h2 class="mb-4 text-success">🛒 Giỏ hàng của bạn</h2>

    <?php if (!empty($cart)) : ?>
        <table class="table table-striped table-hover align-middle shadow-sm rounded">
            <thead class="table-dark">
                <tr>
                    <th>Tên thuốc</th>
                    <th>Số lượng</th>
                    <th>Giá</th>
                    <th>Thành tiền</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $tong_tien = 0; ?>
                <?php foreach ($cart as $item) : ?>
                    <?php $thanh_tien = $item['so_luong'] * $item['gia']; ?>
                    <?php $tong_tien += $thanh_tien; ?>
                    <tr>
                        <td><?= htmlspecialchars($item['ten_thuoc']) ?></td>
                        <td>
                            <form method="POST" action="Main.php?controller=cart&action=update" class="d-flex">
                                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                <input type="number" name="so_luong" value="<?= $item['so_luong'] ?>" min="1" 
                                       class="form-control me-2" style="width:80px;">
                                <button type="submit" class="btn btn-sm btn-outline-primary">Cập nhật</button>
                            </form>
                        </td>
                        <td><?= number_format($item['gia'], 0, ',', '.') ?> VNĐ</td>
                        <td class="text-danger fw-bold"><?= number_format($thanh_tien, 0, ',', '.') ?> VNĐ</td>
                        <td>
                            <a href="Main.php?controller=cart&action=remove&id=<?= $item['id'] ?>" 
                               class="btn btn-sm btn-outline-danger">Xóa</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Tổng tiền -->
        <div class="alert alert-info shadow-sm rounded">
            <h5>Tổng tiền: <span class="text-danger"><?= number_format($tong_tien, 0, ',', '.') ?> VNĐ</span></h5>
            <h5>Tổng cộng: <span class="text-danger"><?= number_format($tong_tien, 0, ',', '.') ?> VNĐ</span></h5>
        </div>

        <!-- Nút đặt hàng -->
        <!-- Chuyển sang checkoutPage để hiển thị views/khachhang/checkout.php -->
        <form method="POST" action="Main.php?controller=donhang&action=checkoutPage" class="glass-card">
            <button type="submit" class="btn btn-success w-100 mt-3">Đặt hàng ngay</button>
        </form>
    <?php else : ?>
        <div class="alert alert-warning">Giỏ hàng của bạn đang trống.</div>
        <a href="Main.php?controller=thuoc&action=list" class="btn btn-primary">Tiếp tục mua sắm</a>
    <?php endif; ?>

    <p class="mt-4">
        <a href="Main.php?controller=user&action=logout" class="btn btn-danger">Đăng xuất</a>
    </p>
</div>

<?php include "views/layout/footer.php"; ?>
