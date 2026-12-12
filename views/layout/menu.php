<!-- Navbar với nút burger -->
<nav class="navbar navbar-light navbar-transparent">
  <div class="container-fluid">
    <!-- Burger bar màu đen -->
    <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!-- Logo -->
    <a class="navbar-brand fw-bold ms-2 text-dark" href="Main.php?controller=user&action=dashboard_quanly">
      Nhà thuốc EAUT
    </a>
  </div>
</nav>

<!-- Sidebar dạng offcanvas -->
<div class="offcanvas offcanvas-start sidebar" tabindex="-1" id="sidebarMenu">
  <div class="offcanvas-header">
    <h4 class="sidebar-title">Hệ thống quản lý</h4>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <div class="menu-buttons">
      <a class="menu-btn" href="Main.php?controller=thuoc&action=list">Quản lý thuốc</a>
      <a class="menu-btn" href="Main.php?controller=donhang&action=list">Quản lý đơn hàng</a>
      <a class="menu-btn" href="Main.php?controller=nhanvien&action=list">Quản lý nhân viên</a>
      <a class="menu-btn" href="Main.php?controller=khachhang&action=list">Quản lý khách hàng</a>
      <a class="menu-btn" href="Main.php?controller=user&action=manage">Quản lý người dùng</a>
      <a class="menu-btn" href="Main.php?controller=nhacungcap&action=list">Nhà cung cấp</a>
      <a class="menu-btn" href="Main.php?controller=kho&action=report">Kho hàng</a>
      <a class="menu-btn" href="Main.php?controller=report&action=statistics">Báo cáo thống kê</a>
      <a class="menu-btn logout" href="Main.php?controller=user&action=logout">Đăng xuất</a>
    </div>
  </div>
</div>
