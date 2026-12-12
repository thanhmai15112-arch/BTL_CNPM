<?php include "views/layout/header.php"; ?>

<div class="container py-4">
  <h2 class="text-primary fw-bold mb-4 text-center">Quản lý người dùng</h2>

  <?php if (isset($message)) : ?>
    <div class="alert alert-success text-center"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <?php if (isset($error)) : ?>
    <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="table-responsive shadow-sm">
    <table class="table table-striped table-hover align-middle border">
      <thead class="table-primary text-center">
        <tr>
          <th>ID</th>
          <th>Họ tên</th>
          <th>Tên đăng nhập</th>
          <th>Email</th>
          <th>Số điện thoại</th>
          <th>Vai trò</th>
          <th>Trạng thái</th>
          <th>Hành động</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($users)) : ?>
          <?php foreach ($users as $u) : ?>
            <tr>
              <td class="text-center"><?= htmlspecialchars($u['id']) ?></td>
              <td><?= htmlspecialchars($u['ho_ten']) ?></td>
              <td><?= htmlspecialchars($u['ten_dang_nhap']) ?></td>
              <td><?= htmlspecialchars($u['email']) ?></td>
              <td><?= htmlspecialchars($u['so_dien_thoai']) ?></td>
              <td class="text-center">
                <span class="badge bg-info text-dark"><?= htmlspecialchars($u['vai_tro']) ?></span>
              </td>
              <td class="text-center">
                <?php if ($u['trang_thai'] === 'hoat_dong') : ?>
                  <span class="badge bg-success">Hoạt động</span>
                <?php else : ?>
                  <span class="badge bg-secondary">Ngừng</span>
                <?php endif; ?>
              </td>
              <td class="text-center">
                <a href="Main.php?controller=user&action=edit&id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">Sửa</a>
                <a href="Main.php?controller=user&action=delete&id=<?= $u['id'] ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Bạn có chắc muốn xóa người dùng này?');">Xóa</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="8" class="text-center text-muted">Không có dữ liệu người dùng</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="text-center mt-3">
    <a href="Main.php?controller=user&action=register" class="btn btn-success">+ Thêm người dùng mới</a>
  </div>
</div>

<?php include "views/layout/footer.php"; ?>
