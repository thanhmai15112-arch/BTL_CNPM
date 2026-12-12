<?php include "views/layout/header.php"; ?>
<?php include "views/layout/menu.php"; ?>

<div class="container py-4">
    <h2 class="text-primary mb-4">📊 Thống kê tổng hợp</h2>

    <!-- Nút xuất báo cáo -->
    <div class="mb-3">
        <a href="Main.php?controller=report&action=exportPdf" class="btn btn-danger me-2">
            <i class="bi bi-file-earmark-pdf"></i> Xuất PDF
        </a>
        <a href="Main.php?controller=report&action=exportExcel" class="btn btn-success">
            <i class="bi bi-file-earmark-excel"></i> Xuất Excel
        </a>
    </div>

    <!-- Biểu đồ doanh thu -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="card-title">Doanh thu theo tháng</h4>
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Biểu đồ tròn -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="card-title">Tỷ lệ doanh thu theo loại sản phẩm</h4>
            <canvas id="productPieChart"></canvas>
        </div>
    </div>

    <!-- Top thuốc bán chạy -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="card-title">Top 10 thuốc bán chạy</h4>
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tên thuốc</th>
                        <th>Số lượng bán</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['banchay'])): ?>
                        <?php foreach ($data['banchay'] as $thuoc): ?>
                            <tr>
                                <td><?= htmlspecialchars($thuoc['ten_thuoc']) ?></td>
                                <td><?= $thuoc['tong_ban'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="2" class="text-center text-muted">Không có dữ liệu</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top khách hàng -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="card-title">Top 10 khách hàng mua nhiều nhất</h4>
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Tên khách hàng</th>
                        <th>Tổng giá trị mua (VNĐ)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($data['khachhang'])): ?>
                        <?php foreach ($data['khachhang'] as $kh): ?>
                            <tr>
                                <td><?= htmlspecialchars($kh['ten_khachhang']) ?></td>
                                <td><?= number_format($kh['tong_mua'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="2" class="text-center text-muted">Không có dữ liệu</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Biểu đồ doanh thu theo tháng
    const ctxRevenue = document.getElementById('revenueChart');
    new Chart(ctxRevenue, {
        type: 'bar',
        data: {
            labels: <?= json_encode(!empty($data['doanhthu']) ? array_column($data['doanhthu'], 'thang') : []) ?>,
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: <?= json_encode(!empty($data['doanhthu']) ? array_column($data['doanhthu'], 'doanh_thu') : []) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)'
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });

    // Biểu đồ tròn doanh thu theo loại sản phẩm
    const ctxPie = document.getElementById('productPieChart');
    new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: <?= json_encode(!empty($data['doanhthu_loai']) ? array_column($data['doanhthu_loai'], 'loai') : []) ?>,
            datasets: [{
                label: 'Doanh thu theo loại',
                data: <?= json_encode(!empty($data['doanhthu_loai']) ? array_column($data['doanhthu_loai'], 'tong') : []) ?>,
                backgroundColor: [
                    'rgba(75, 192, 192, 0.6)',
                    'rgba(255, 206, 86, 0.6)',
                    'rgba(153, 102, 255, 0.6)',
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(54, 162, 235, 0.6)'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>

<?php include "views/layout/footer.php"; ?>
