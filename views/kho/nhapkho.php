<?php include "views/layout/header.php"; ?>

<h2>Nhập kho</h2>

<form method="POST" action="Main.php?controller=kho&action=nhapkho" style="max-width:500px; margin:auto;">
    <div style="margin-bottom:10px;">
        <label for="thuoc_id">ID thuốc:</label><br>
        <input type="number" id="thuoc_id" name="thuoc_id" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="so_luong">Số lượng nhập:</label><br>
        <input type="number" id="so_luong" name="so_luong" required style="width:100%; padding:8px;">
    </div>

    <button type="submit" style="padding:10px 20px; background:#28a745; color:white; border:none; cursor:pointer;">
        Nhập kho
    </button>
    <a href="Main.php?controller=kho&action=report" style="margin-left:10px; color:#007bff;">Quay lại báo cáo kho</a>
</form>

<?php include "views/layout/footer.php"; ?>
