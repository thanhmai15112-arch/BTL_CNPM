<?php include "views/layout/header.php"; ?>

<h2>Xuất kho</h2>

<form method="POST" action="Main.php?controller=kho&action=xuatkho" style="max-width:500px; margin:auto;">
    <div style="margin-bottom:10px;">
        <label for="thuoc_id">ID thuốc:</label><br>
        <input type="number" id="thuoc_id" name="thuoc_id" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="so_luong">Số lượng xuất:</label><br>
        <input type="number" id="so_luong" name="so_luong" required style="width:100%; padding:8px;">
    </div>

    <button type="submit" style="padding:10px 20px; background:#dc3545; color:white; border:none; cursor:pointer;">
        Xuất kho
    </button>
    <a href="Main.php?controller=kho&action=report" style="margin-left:10px; color:#007bff;">Quay lại báo cáo kho</a>
</form>

<?php include "views/layout/footer.php"; ?>
