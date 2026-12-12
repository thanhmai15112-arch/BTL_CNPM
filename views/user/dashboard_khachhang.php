<?php include "views/layout/header.php"; ?>

<!-- Carousel khuyến mãi -->
<div id="promoCarousel" class="carousel slide mb-4 shadow-sm" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active text-center bg-info text-white p-5 rounded">
            <h4 class="fw-bold">Ưu đãi đặc biệt</h4>
            <p>Giảm giá đến <strong>20%</strong> cho các sản phẩm tăng đề kháng và bảo vệ hô hấp!</p>
        </div>
        <div class="carousel-item text-center bg-success text-white p-5 rounded">
            <h4 class="fw-bold">Sức khỏe toàn diện</h4>
            <p>Mua 2 tặng 1 cho các sản phẩm vitamin và khoáng chất.</p>
        </div>
        <div class="carousel-item text-center bg-warning text-dark p-5 rounded">
            <h4 class="fw-bold">Dược phẩm chính hãng</h4>
            <p>Cam kết chất lượng, giá tốt nhất thị trường.</p>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Danh mục sản phẩm -->
<h3 class="text-primary mb-3">Danh mục sản phẩm</h3>
<div class="row">
    <?php 
    $categories = [
        ["Thuốc", "thuoc.jpg", "Các loại thuốc chính hãng, đảm bảo chất lượng."],
        ["Thực phẩm chức năng", "tpcn.jpg", "Hỗ trợ sức khỏe, tăng cường đề kháng."],
        ["Dược mỹ phẩm", "mypham.jpg", "Sản phẩm chăm sóc da và sắc đẹp."],
        ["Thiết bị y tế", "thietbiyte.jpg", "Các thiết bị hỗ trợ chăm sóc sức khỏe tại nhà."]
    ];
    foreach ($categories as $cat): ?>
    <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="assets/images/<?= $cat[1] ?>" class="card-img-top" alt="<?= $cat[0] ?>" style="height:200px; object-fit:cover;">
            <div class="card-body text-center">
                <h5 class="card-title"><?= $cat[0] ?></h5>
                <p class="card-text"><?= $cat[2] ?></p>
                <a href="Main.php?controller=thuoc&action=khachhang_list" class="btn btn-primary">Xem ngay</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Sản phẩm bán chạy -->
<h3 class="text-primary mt-5 mb-3">Sản phẩm bán chạy</h3>
<div class="row">
    <?php 
    $products = [
        [1, "Vitamin C 1000mg", 120000, "vitamin.jpg", "Tăng cường miễn dịch, chống oxy hóa."],
        [2, "Khẩu trang y tế 4 lớp", 50000, "khau_trang.jpg", "Bảo vệ hô hấp, ngăn ngừa vi khuẩn."],
        [3, "Nước súc miệng diệt khuẩn", 80000, "suc_mieng.jpg", "Giữ vệ sinh răng miệng, bảo vệ sức khỏe."],
        [4, "Máy đo huyết áp điện tử", 650000, "huyet_ap.jpg", "Theo dõi huyết áp tại nhà tiện lợi."],
        [5, "Vitamin D3 + K2", 150000, "vitamin_d3.jpg", "Hỗ trợ xương chắc khỏe, tăng hấp thụ canxi."],
        [6, "Gel rửa tay kháng khuẩn", 45000, "gel_rua_tay.jpg", "Bảo vệ tay sạch khuẩn mọi lúc."]
    ];
    foreach ($products as $p): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="assets/images/<?= $p[3] ?>" class="card-img-top" alt="<?= $p[1] ?>" style="height:200px; object-fit:cover;">
            <div class="card-body text-center">
                <h5 class="card-title"><?= $p[1] ?></h5>
                <p class="card-text"><?= $p[4] ?></p>
                <a href="Main.php?controller=cart&action=add&id=<?= $p[0] ?>&ten=<?= urlencode($p[1]) ?>&gia=<?= $p[2] ?>&anh=<?= $p[3] ?>" 
                   class="btn btn-success">Mua ngay</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Tin tức sức khỏe -->
<h3 class="text-primary mt-5 mb-3">Tin tức sức khỏe</h3>
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="assets/images/news1.jpg" class="card-img-top" alt="Tin tức 1" style="height:200px; object-fit:cover;">
            <div class="card-body">
                <h5 class="card-title">Cách tăng cường hệ miễn dịch mùa hè</h5>
                <p class="card-text">Chế độ ăn uống hợp lý, bổ sung vitamin và luyện tập thể dục đều đặn giúp cơ thể khỏe mạnh hơn.</p>
                <a href="#" class="btn btn-outline-primary">Đọc thêm</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card h-100 shadow-sm">
            <img src="assets/images/news2.jpg" class="card-img-top" alt="Tin tức 2" style="height:200px; object-fit:cover;">
            <div class="card-body">
                <h5 class="card-title">Phòng ngừa bệnh hô hấp cho trẻ nhỏ</h5>
                <p class="card-text">Giữ vệ sinh môi trường, đeo khẩu trang và bổ sung dinh dưỡng đầy đủ là cách phòng bệnh hiệu quả.</p>
                <a href="#" class="btn btn-outline-primary">Đọc thêm</a>
            </div>
        </div>
    </div>
</div>

<!-- Khách hàng đánh giá -->
<h3 class="text-primary mt-5 mb-3">Khách hàng đánh giá</h3>
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm text-center p-3">
            <img src="assets/images/customer1.jpg" class="rounded-circle mx-auto mb-3" alt="Khách hàng 1" style="width:100px; height:100px; object-fit:cover;">
            <h5 class="card-title">Nguyễn Văn A</h5>
            <p class="card-text">“Sản phẩm chất lượng, giao hàng nhanh chóng. Tôi rất hài lòng!”</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm text-center p-3">
            <img src="assets/images/customer2.jpg" class="rounded-circle mx-auto mb-3" alt="Khách hàng 2" style="width:100px; height:100px; object-fit:cover;">
            <h5 class="card-title">Trần Thị B</h5>
            <p class="card-text">“Giá cả hợp lý, dịch vụ chăm sóc khách hàng tận tình.”</p>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm text-center p-3">
            <img src="assets/images/customer3.jpg" class="rounded-circle mx-auto mb-3" alt="Khách hàng 3" style="width:100px; height:100px; object-fit:cover;">
            <h5 class="card-title">Phạm Văn C</h5>
            <p class="card-text">“Website dễ sử dụng, nhiều sản phẩm đa dạng để lựa chọn.”</p>
        </div>
    </div>
</div>

<?php include "views/layout/footer.php"; ?>
