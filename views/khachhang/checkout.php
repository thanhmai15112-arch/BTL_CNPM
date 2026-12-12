<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="checkout-wrapper d-flex justify-content-center align-items-center" style="min-height:100vh;">
    <div class="glass-card">
        <h3>Thanh toán đơn hàng</h3>
        <p>Vui lòng nhập thông tin giao hàng và thanh toán</p>

        <!-- Form gửi tới checkout() trong DonhangController -->
        <form method="POST" action="Main.php?controller=donhang&action=checkout">
            <!-- Địa chỉ giao hàng -->
            <div class="mb-3">
                <label for="address" class="form-label">Địa chỉ giao hàng</label>
                <input type="text" name="address" id="address" class="form-control" required>
            </div>

            <!-- Ngày giờ giao hàng -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="delivery_date" class="form-label">Ngày giao hàng</label>
                    <input type="date" name="delivery_date" id="delivery_date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="delivery_time" class="form-label">Giờ giao hàng</label>
                    <input type="time" name="delivery_time" id="delivery_time" class="form-control" required>
                </div>
            </div>

            <!-- Số điện thoại -->
            <div class="mb-3">
                <label for="phone" class="form-label">Số điện thoại liên hệ</label>
                <input type="text" name="phone" id="phone" class="form-control" required>
            </div>

            <!-- Phương thức giao hàng -->
            <div class="mb-3">
                <label class="form-label">Phương thức giao hàng</label>
                <select name="shipping_method" id="shipping_method" class="form-select" onchange="updateShippingFee()">
                    <option value="Nhanh">Giao hàng nhanh (+30.000 VND)</option>
                    <option value="Thuong">Giao hàng tiêu chuẩn (+15.000 VND)</option>
                </select>
            </div>

            <!-- Phương thức thanh toán -->
            <div class="mb-3">
                <label class="form-label">Phương thức thanh toán</label>
                <select name="payment" id="payment" class="form-select" onchange="togglePaymentOptions()">
                    <option value="COD">Thanh toán khi nhận hàng (COD)</option>
                    <option value="card">Chuyển khoản ngân hàng</option>
                    <option value="momo">Ví Momo</option>
                </select>
            </div>

            <!-- Lựa chọn cho Bank -->
            <div id="bankOptions" class="mb-3" style="display:none;">
                <p>Quét mã QR để thanh toán:</p>
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=ThanhToan123" 
                     alt="QR Code" width="200">
                <br>
                <a href="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=ThanhToan123" 
                   download="qr-bank.png" class="btn btn-outline-primary mt-2">Tải xuống QR</a>
            </div>

            <!-- Lựa chọn cho Momo -->
            <div id="momoOptions" class="mb-3" style="display:none;">
                <label class="form-label">Chọn loại ví Momo</label>
                <select id="momoType" name="momo_method" class="form-select" onchange="toggleMomoBank()">
                    <option value="than_tai">Ví thần tài</option>
                    <option value="lien_ket">Ngân hàng liên kết</option>
                </select>

                <div id="momoBankFields" style="display:none;" class="mt-3">
                    <label class="form-label">Ngân hàng</label>
                    <input type="text" name="bank_name" class="form-control" placeholder="Nhập tên ngân hàng">

                    <label class="form-label mt-2">Số thẻ</label>
                    <input type="text" name="card_number" class="form-control" placeholder="Nhập số thẻ">
                </div>
            </div>

            <!-- Tóm tắt giỏ hàng -->
            <h4 class="mt-4">🛒 Giỏ hàng của bạn</h4>
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Tên thuốc</th>
                        <th>Số lượng</th>
                        <th>Giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $tong_tien = 0;
                    if (!empty($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $item): 
                            $thanh_tien = $item['gia'] * $item['so_luong'];
                            $tong_tien += $thanh_tien;
                    ?>
                            <tr>
                                <td><?= htmlspecialchars($item['ten_thuoc']); ?></td>
                                <td><?= $item['so_luong']; ?></td>
                                <td><?= number_format($item['gia'], 0, ',', '.') ?> VNĐ</td>
                                <td><?= number_format($thanh_tien, 0, ',', '.') ?> VNĐ</td>
                            </tr>
                    <?php 
                        endforeach;
                    } else {
                        echo '<tr><td colspan="4" class="text-center text-danger">Giỏ hàng trống</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
            <p id="shippingFee" class="fw-bold text-info">Phí vận chuyển: 30.000 VND</p>
            <p id="totalAmount" class="fw-bold text-success">
                Tổng cộng: <?= number_format($tong_tien + 30000, 0, ',', '.') ?> VND
            </p>

            <!-- Nút -->
            <div class="text-center mt-4">
                <button type="submit" class="btn-glass">Đặt hàng</button>
                <a href="Main.php?controller=cart&action=view" class="btn btn-link">⬅ Quay lại giỏ hàng</a>
            </div>
        </form>
    </div>
</div>

<script>
function updateShippingFee() {
    let method = document.getElementById('shipping_method').value;
    let fee = (method === 'Nhanh') ? 30000 : 15000;
    let baseTotal = <?= $tong_tien ?>;
    document.getElementById('shippingFee').innerText = "Phí vận chuyển: " + fee.toLocaleString() + " VND";
    document.getElementById('totalAmount').innerText = "Tổng cộng: " + (baseTotal + fee).toLocaleString() + " VND";
}

function togglePaymentOptions() {
    let payment = document.getElementById('payment').value;
    document.getElementById('bankOptions').style.display = (payment === 'card') ? 'block' : 'none';
    document.getElementById('momoOptions').style.display = (payment === 'momo') ? 'block' : 'none';
}

function toggleMomoBank() {
    let momoType = document.getElementById('momoType').value;
    document.getElementById('momoBankFields').style.display = (momoType === 'lien_ket') ? 'block' : 'none';
}
</script>
</body>
</html>
