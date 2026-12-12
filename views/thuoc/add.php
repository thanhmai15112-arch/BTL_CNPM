<?php include "views/layout/header.php"; ?>

<h2>Thêm thuốc mới</h2>

<form method="POST" action="Main.php?controller=thuoc&action=add" enctype="multipart/form-data" style="max-width:600px; margin:auto;">
    <div style="margin-bottom:10px;">
        <label for="ma_thuoc">Mã thuốc:</label><br>
        <input type="text" id="ma_thuoc" name="ma_thuoc" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="ten_thuoc">Tên thuốc:</label><br>
        <input type="text" id="ten_thuoc" name="ten_thuoc" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="gia">Giá (VNĐ):</label><br>
        <input type="number" id="gia" name="gia" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="so_luong">Số lượng:</label><br>
        <input type="number" id="so_luong" name="so_luong" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="han_su_dung">Hạn sử dụng:</label><br>
        <input type="date" id="han_su_dung" name="han_su_dung" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="nha_cung_cap_id">Nhà cung cấp (ID):</label><br>
        <input type="number" id="nha_cung_cap_id" name="nha_cung_cap_id" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="anh">Ảnh thuốc:</label><br>
        <input type="file" id="anh" name="anh" accept="image/*" style="width:100%; padding:8px;">
    </div>

    <button type="submit" style="padding:10px 20px; background:#28a745; color:white; border:none; cursor:pointer;">
        Lưu thuốc
    </button>
    <a href="Main.php?controller=thuoc&action=list" style="margin-left:10px; color:#007bff;">Quay lại danh sách</a>
</form>

<?php include "views/layout/footer.php"; ?>
