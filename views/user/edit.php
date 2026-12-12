<?php include "views/layout/header.php"; ?>

<div class="glass-card">
  <h3>✏️ Chỉnh sửa người dùng</h3>
  <p>Điền thông tin để cập nhật dữ liệu</p>

  <?php if (isset($error)) : ?>
    <p class="error-message"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <form method="post" action="Main.php?controller=user&action=edit">
    <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">

    <div class="form-group">
      <label for="ho_ten">Họ tên</label>
      <input type="text" id="ho_ten" name="ho_ten" 
             value="<?= htmlspecialchars($user['ho_ten']) ?>" 
             class="form-control" required>
    </div>

    <div class="form-group">
      <label for="ten_dang_nhap">Tên đăng nhập</label>
      <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" 
             value="<?= htmlspecialchars($user['ten_dang_nhap']) ?>" 
             class="form-control" required>
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" 
             value="<?= htmlspecialchars($user['email']) ?>" 
             class="form-control">
    </div>

    <div class="form-group">
      <label for="so_dien_thoai">Số điện thoại</label>
      <input type="text" id="so_dien_thoai" name="so_dien_thoai" 
             value="<?= htmlspecialchars($user['so_dien_thoai']) ?>" 
             class="form-control">
    </div>

    <div class="form-group">
      <label for="vai_tro">Vai trò</label>
      <select id="vai_tro" name="vai_tro" class="form-select">
        <option value="quanly" <?= $user['vai_tro']=='quanly'?'selected':'' ?>>Quản lý</option>
        <option value="nhanvien" <?= $user['vai_tro']=='nhanvien'?'selected':'' ?>>Nhân viên</option>
        <option value="khachhang" <?= $user['vai_tro']=='khachhang'?'selected':'' ?>>Khách hàng</option>
      </select>
    </div>

    <div class="form-group">
      <label for="trang_thai">Trạng thái</label>
      <select id="trang_thai" name="trang_thai" class="form-select">
        <option value="hoat_dong" <?= $user['trang_thai']=='hoat_dong'?'selected':'' ?>>Hoạt động</option>
        <option value="ngung" <?= $user['trang_thai']=='ngung'?'selected':'' ?>>Ngừng</option>
      </select>
    </div>

    <div class="form-actions" style="text-align:center; margin-top:20px;">
      <button type="submit" class="btn-glass">💾 Cập nhật</button>
      <a href="Main.php?controller=user&action=manage" class="btn-glass" style="margin-left:10px;">↩️ Quay lại danh sách</a>
    </div>
  </form>
</div>

<?php include "views/layout/footer.php"; ?>
