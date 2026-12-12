<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <h2 class="mb-4 text-info">Lịch sử mua hàng</h2>

    <?php if (!empty($donhangs)) : ?>
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Ngày mua</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donhangs as $dh) : ?>
                    <tr>
                        <td><?= $dh['ma_don_hang'] ?></td>
                        <td><?= $dh['ngay_dat'] ?></td>
                        <td><?= number_format($dh['tong_tien'], 0, ',', '.') ?> VNĐ</td>
                        <td>
                            <?php if ($dh['trang_thai'] == 'Đã giao') : ?>
                                <span class="badge bg-success">Đã giao</span>
                            <?php elseif ($dh['trang_thai'] == 'Đang xử lý') : ?>
                                <span class="badge bg-warning text-dark">Đang xử lý</span>
                            <?php elseif ($dh['trang_thai'] == 'Hủy') : ?>
                                <span class="badge bg-danger">Đã hủy</span>
                            <?php else : ?>
                                <span class="badge bg-secondary"><?= $dh['trang_thai'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="Main.php?controller=donhang&action=detail&id=<?= $dh['id'] ?>" 
                               class="btn btn-sm btn-outline-primary">Chi tiết</a>
                            <a href="Main.php?controller=donhang&action=reorder&id=<?= $dh['id'] ?>" 
                               class="btn btn-sm btn-outline-success">Mua lại</a>

                            <?php if ($dh['trang_thai'] == 'Đã giao') : ?>
                                <a href="Main.php?controller=donhang&action=danhgia&id=<?= $dh['id'] ?>" 
                                   class="btn btn-sm btn-outline-warning">Đánh giá</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else : ?>
        <div class="alert alert-warning">Bạn chưa có đơn hàng nào.</div>
        <a href="Main.php?controller=thuoc&action=list" class="btn btn-primary">Mua sắm ngay</a>
    <?php endif; ?>

    <p class="mt-4">
        <a href="Main.php?controller=user&action=logout" class="btn btn-danger">Đăng xuất</a>
    </p>
</div>

<?php include "views/layout/footer.php"; ?>
