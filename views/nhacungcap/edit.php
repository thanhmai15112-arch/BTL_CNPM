<?php include "views/layout/header.php"; ?>

<div class="container mt-4">
    <h2 class="mb-4 text-primary">✏️ Chỉnh sửa nhà cung cấp</h2>

    <form method="POST" action="Main.php?controller=nhacungcap&action=update" style="max-width:600px;">
        <input type="hidden" name="id" value="<?= $ncc['id'] ?>">

        <div class="mb-3">
            <label for="ten_nha_cung_cap" class="form-label">Tên nhà cung cấp</label>
            <input type="text" id="ten_nha_cung_cap" name="ten_nha_cung_cap" 
                   value="<?= $ncc['ten_nha_cung_cap'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="dia_chi" class="form-label">Địa chỉ</label>
            <input type="text" id="dia_chi" name="dia_chi" 
                   value="<?= $ncc['dia_chi'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="so_dien_thoai" class="form-label">Số điện thoại</label>
            <input type="text" id="so_dien_thoai" name="so_dien_thoai" 
                   value="<?= $ncc['so_dien_thoai'] ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" 
                   value="<?= $ncc['email'] ?>" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="Main.php?controller=nhacungcap&action=list" class="btn btn-secondary ms-2">Quay lại danh sách</a>
    </form>
</div>

<?php include "views/layout/footer.php"; ?>
