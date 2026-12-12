<?php include "views/layout/header.php"; ?>

<div class="container-fluid">
    <div class="row">
        <?php include "views/layout/menu.php"; ?>

        <!-- Nội dung chính -->
        <main role="main" class="col-md-9 ms-sm-auto col-lg-10 px-4">
            <div class="pt-4">
                <h2 class="text-primary fw-bold mb-3">Trang quản lý - Nhà thuốc EAUT</h2>
                <p class="text-muted">Chào mừng bạn đến với hệ thống quản lý nhà thuốc</p>

                <!-- Thống kê nhanh -->
                <div class="row mt-4 g-4">
                    <!-- Đơn hàng hôm nay -->
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body text-center">
                                <div class="mb-2 text-success fs-1"><i class="bi bi-bag-check-fill"></i></div>
                                <h6 class="card-title">Đơn hàng hôm nay</h6>
                                <p class="card-text fs-4 fw-bold text-dark"><?= $stats['orders_today'] ?? 0 ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Doanh thu -->
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body text-center">
                                <div class="mb-2 text-primary fs-1"><i class="bi bi-currency-dollar"></i></div>
                                <h6 class="card-title">Doanh thu</h6>
                                <p class="card-text fs-4 fw-bold text-dark"><?= $stats['revenue'] ?? '0' ?> VNĐ</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tồn kho -->
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body text-center">
                                <div class="mb-2 text-warning fs-1"><i class="bi bi-box-seam"></i></div>
                                <h6 class="card-title">Tồn kho</h6>
                                <p class="card-text fs-4 fw-bold text-dark"><?= $stats['inventory'] ?? 0 ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Khách hàng mới -->
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body text-center">
                                <div class="mb-2 text-info fs-1"><i class="bi bi-people-fill"></i></div>
                                <h6 class="card-title">Khách hàng mới</h6>
                                <p class="card-text fs-4 fw-bold text-dark"><?= $stats['new_customers'] ?? 0 ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Biểu đồ -->
                <div class="row mt-5 g-4">
                    <!-- Trạng thái đơn hàng -->
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <h5 class="card-title">Tỷ lệ trạng thái đơn hàng</h5>
                                <canvas id="orderStatusChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Top thuốc bán chạy -->
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <h5 class="card-title">Top 10 thuốc bán chạy</h5>
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tên thuốc</th>
                                            <th>Số lượng bán</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($data['banchay'] as $thuoc): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($thuoc['ten_thuoc']) ?></td>
                                                <td><?= $thuoc['tong_ban'] ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top khách hàng -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card shadow-sm border-0">
                            <div class="card-body">
                                <h5 class="card-title">Top 10 khách hàng mua nhiều nhất</h5>
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tên khách hàng</th>
                                            <th>Tổng giá trị mua (VNĐ)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($data['khachhang'] as $kh): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($kh['ten_khachhang']) ?></td>
                                                <td><?= number_format($kh['tong_mua'], 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctxStatus = document.getElementById('orderStatusChart');
    new Chart(ctxStatus, {
        type: 'pie', // pizza chart
        data: {
            labels: ['Đang xử lý', 'Đã giao', 'Hủy'],
            datasets: [{
                data: <?= json_encode([$statusCounts['dang_xu_ly'], $statusCounts['da_giao'], $statusCounts['huy']]) ?>,
                backgroundColor: [
                    'rgba(255, 205, 86, 0.7)',   // vàng
                    'rgba(75, 192, 192, 0.7)',   // xanh
                    'rgba(255, 99, 132, 0.7)'    // đỏ
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>

<?php include "views/layout/footer.php"; ?>
