<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <h2 class="mb-4 text-primary">Chi tiết khách hàng</h2>

    <!-- Thông tin khách hàng -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <p><strong>ID:</strong> <?= htmlspecialchars($customer['id'] ?? 'Chưa có') ?></p>
            <p><strong>Họ tên:</strong> <?= htmlspecialchars($customer['ho_ten'] ?? 'Chưa cập nhật') ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($customer['email'] ?? 'Chưa cập nhật') ?></p>
            <p><strong>Số điện thoại:</strong> <?= htmlspecialchars($customer['so_dien_thoai'] ?? 'Chưa cập nhật') ?></p>
            <p><strong>Địa chỉ:</strong> <?= htmlspecialchars($customer['dia_chi'] ?? 'Chưa cập nhật') ?></p>
            <p><strong>Ngày sinh:</strong> <?= htmlspecialchars($customer['ngay_sinh'] ?? 'Chưa cập nhật') ?></p>
            <p><strong>Giới tính:</strong> <?= htmlspecialchars($customer['gioi_tinh'] ?? 'Chưa cập nhật') ?></p>
            <p><strong>Ngày tạo:</strong> <?= htmlspecialchars($customer['created_at'] ?? 'Chưa cập nhật') ?></p>
        </div>
    </div>

    <!-- Danh sách đơn hàng của khách hàng -->
    <h4 class="mb-3">Danh sách đơn hàng</h4>
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Ngày đặt</th>
                <th>Tổng tiền</th>
                <th>Trạng thái</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($orders)) : ?>
                <?php foreach ($orders as $donhang) : ?>
                    <tr>
                        <td><?= htmlspecialchars($donhang['id'] ?? '') ?></td>
                        <td><?= htmlspecialchars($donhang['ngay_lap'] ?? $donhang['created_at'] ?? 'Chưa cập nhật') ?></td>
                        <td class="text-danger fw-bold">
                            <?= isset($donhang['tong_tien']) ? number_format($donhang['tong_tien'], 0, ',', '.') . ' VNĐ' : 'Chưa cập nhật' ?>
                        </td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($donhang['trang_thai'] ?? 'Chưa cập nhật') ?></span></td>
                        <td>
                            <a href="Main.php?controller=donhang&action=detail&id=<?= $donhang['id'] ?>" class="btn btn-sm btn-primary">Chi tiết</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="5" class="text-center">Khách hàng này chưa có đơn hàng nào</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Nút quay lại -->
    <p class="mt-4">
        <a href="Main.php?controller=khachhang&action=list" class="btn btn-secondary">⬅ Quay lại danh sách khách hàng</a>
    </p>
</div>

<?php include "views/layout/footer.php"; ?>
