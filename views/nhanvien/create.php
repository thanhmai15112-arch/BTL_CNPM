<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm nhân viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="mb-3">Thêm nhân viên mới</h2>
    <form action="Main.php?controller=nhanvien&action=store" method="POST">
        <div class="mb-3">
            <label class="form-label">Mã nhân viên</label>
            <input type="text" name="ma_nv" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input type="text" name="ho_ten" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Giới tính</label>
            <select name="gioi_tinh" class="form-select">
                <option value="Nam">Nam</option>
                <option value="Nữ">Nữ</option>
                <option value="Khác">Khác</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Ngày sinh</label>
            <input type="date" name="ngay_sinh" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="so_dien_thoai" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" name="dia_chi" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Chức vụ</label>
            <input type="text" name="chuc_vu" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Lương</label>
            <input type="number" step="0.01" name="luong" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Ngày vào làm</label>
            <input type="date" name="ngay_vao_lam" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select name="trang_thai" class="form-select">
                <option value="Đang làm">Đang làm</option>
                <option value="Nghỉ việc">Nghỉ việc</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Lưu</button>
        <a href="Main.php?controller=nhanvien&action=list" class="btn btn-secondary">Hủy</a>
    </form>
</div>
</body>
</html>
