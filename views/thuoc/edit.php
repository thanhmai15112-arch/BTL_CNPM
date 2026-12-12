<?php include "views/layout/header.php"; ?>

<h2>Sửa thông tin thuốc</h2>

<form method="POST" action="Main.php?controller=thuoc&action=edit" enctype="multipart/form-data" style="max-width:600px; margin:auto;">
    <input type="hidden" name="id" value="<?= $thuoc['id'] ?>">

    <div style="margin-bottom:10px;">
        <label for="ma_thuoc">Mã thuốc:</label><br>
        <input type="text" id="ma_thuoc" name="ma_thuoc" value="<?= $thuoc['ma_thuoc'] ?>" readonly style="width:100%; padding:8px; background:#eee;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="ten_thuoc">Tên thuốc:</label><br>
        <input type="text" id="ten_thuoc" name="ten_thuoc" value="<?= $thuoc['ten_thuoc'] ?>" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="gia">Giá (VNĐ):</label><br>
        <input type="number" id="gia" name="gia" value="<?= $thuoc['gia'] ?>" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="so_luong">Số lượng:</label><br>
        <input type="number" id="so_luong" name="so_luong" value="<?= $thuoc['so_luong'] ?>" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="han_su_dung">Hạn sử dụng:</label><br>
        <input type="date" id="han_su_dung" name="han_su_dung" value="<?= $thuoc['han_su_dung'] ?>" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="nha_cung_cap_id">Nhà cung cấp (ID):</label><br>
        <input type="number" id="nha_cung_cap_id" name="nha_cung_cap_id" value="<?= $thuoc['nha_cung_cap_id'] ?>" required style="width:100%; padding:8px;">
    </div>

    <div style="margin-bottom:10px;">
        <label for="anh">Ảnh thuốc hiện tại:</label><br>
        <?php if (!empty($thuoc['anh'])) : ?>
            <img src="uploads/<?= $thuoc['anh'] ?>" alt="<?= $thuoc['ten_thuoc'] ?>" style="width:100px; height:auto; margin-bottom:10px;">
        <?php else : ?>
            <p>Không có ảnh</p>
        <?php endif; ?>
        <br>
        <input type="file" id="anh" name="anh" accept="image/*">
    </div>

    <button type="submit" style="padding:10px 20px; background:#007bff; color:white; border:none; cursor:pointer;">
        Cập nhật thuốc
    </button>
    <a href="Main.php?controller=thuoc&action=list" style="margin-left:10px; color:#007bff;">Quay lại danh sách</a>
</form>

<?php include "views/layout/footer.php"; ?>
