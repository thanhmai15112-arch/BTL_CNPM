<?php include "views/layout/header.php"; ?>
   <?php include "views/layout/menu.php"; ?>
<h2>Báo cáo kho hàng</h2>

<table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse; margin-top:15px;">
    <thead style="background:#007bff; color:white;">
        <tr>
            <th>ID</th>
            <th>Tên thuốc</th>
            <th>Số lượng hiện tại</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($data)) : ?>
            <?php foreach ($data as $kho) : ?>
                <tr>
                    <td><?= $kho['id'] ?></td>
                    <td><?= $kho['ten_thuoc'] ?></td>
                    <td><?= $kho['so_luong_hien_tai'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="3" style="text-align:center;">Không có dữ liệu kho hàng</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<p style="margin-top:20px;">
    <a href="Main.php?controller=kho&action=nhapkho" style="padding:8px 12px; background:#28a745; color:white; text-decoration:none;">+ Nhập kho</a>
    <a href="Main.php?controller=kho&action=xuatkho" style="padding:8px 12px; background:#dc3545; color:white; text-decoration:none; margin-left:10px;">- Xuất kho</a>
</p>

<?php include "views/layout/footer.php"; ?>
