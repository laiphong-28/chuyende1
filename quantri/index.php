<?php
// 1. Kết nối database
require_once('includes/adidasdb.php');

// 2. Lấy ngày từ bộ lọc (Giữ nguyên mặc định của bạn)
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '2020-01-01';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '2021-12-31';

// 3. Truy vấn các chỉ số tổng quát (4 Card) - GIỮ NGUYÊN
$sql = "SELECT SUM(total_sales) as raw_rev, 
               SUM(operating_profit) as raw_profit, 
               SUM(units_sold) as raw_units 
        FROM sales_data 
        WHERE invoice_date BETWEEN '$start_date' AND '$end_date'";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

$display_rev = number_format(($data['raw_rev'] ?? 0) / 1000000, 2, ',', '.');
$display_profit = number_format(($data['raw_profit'] ?? 0) / 1000000, 2, ',', '.');
$display_units = (($data['raw_units'] ?? 0) >= 1000000) ? number_format($data['raw_units'] / 1000000, 1) . "M" : number_format(($data['raw_units'] ?? 0) / 1000, 0) . "K";

// 4. TRUY VẤN BIỂU ĐỒ LINE (Chỉ lấy tên tháng để giống Power BI)
$sql_line = "SELECT MONTH(invoice_date) as m_num, DATE_FORMAT(invoice_date, '%b') as month_display, 
                    SUM(total_sales) as monthly_rev 
             FROM sales_data 
             WHERE invoice_date BETWEEN '$start_date' AND '$end_date'
             GROUP BY m_num, month_display ORDER BY m_num ASC";
$res_line = $conn->query($sql_line);

$labels_line = [];
$values_line = [];
while ($row_l = $res_line->fetch_assoc()) {
    $labels_line[] = $row_l['month_display'];
    $values_line[] = round($row_l['monthly_rev'] / 1000000, 1);
}

// 5. TRUY VẤN BIỂU ĐỒ PIE (Tổng doanh thu theo Region - JOIN với bảng locations)
$sql_pie = "SELECT l.region, SUM(s.total_sales) as region_rev 
            FROM sales_data s JOIN locations l ON s.location_id = l.location_id
            WHERE s.invoice_date BETWEEN '$start_date' AND '$end_date'
            GROUP BY l.region";
$res_pie = $conn->query($sql_pie);
$labels_pie = [];
$values_pie = [];
while ($row_p = $res_pie->fetch_assoc()) {
    $labels_pie[] = $row_p['region'];
    $values_pie[] = round($row_p['region_rev'] / 1000000, 1);
}

// 6. Cảnh báo kho - GIỮ NGUYÊN
$sql_warn = "SELECT COUNT(*) as total FROM products WHERE stock_quantity <= reorder_level";
$low_stock = ($conn->query($sql_warn)->fetch_assoc())['total'] ?? 0;

require('includes/header.php');
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Adidas Sales Dashboard</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" class="form-inline">
                <label class="mr-2">Từ ngày:</label>
                <input type="date" name="start_date" class="form-control mr-3" value="<?php echo $start_date; ?>">
                <label class="mr-2">Đến ngày:</label>
                <input type="date" name="end_date" class="form-control mr-3" value="<?php echo $end_date; ?>">
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-filter fa-sm"></i> Lọc dữ
                    liệu</button>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Tổng Doanh Thu</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo $display_rev; ?>M</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Tổng Lợi Nhuận</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">$<?php echo $display_profit; ?>M</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Số Lượng Bán</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $display_units; ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Cảnh Báo Kho</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $low_stock; ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold text-primary">Doanh thu theo tháng ($M)</h6>
                </div>
                <div class="card-body">
                    <div style="height: 350px;"><canvas id="chartLine"></canvas></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-light">
                    <h6 class="m-0 font-weight-bold text-primary">Doanh thu theo khu vực</h6>
                </div>
                <div class="card-body">
                    <div style="height: 350px;"><canvas id="chartPie"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-primary">
                    <h6 class="m-0 font-weight-bold text-white">Top 5 Nhà bán lẻ doanh thu cao nhất</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Nhà bán lẻ</th>
                                    <th>Doanh thu</th>
                                    <th>LN%</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql_top = "SELECT r.retailer_name, SUM(s.total_sales) as rev, SUM(s.operating_profit) as profit 
                                            FROM sales_data s JOIN retailers r ON s.retailer_id = r.retailer_id 
                                            WHERE s.invoice_date BETWEEN '$start_date' AND '$end_date' 
                                            GROUP BY r.retailer_id, r.retailer_name ORDER BY rev DESC LIMIT 5";
                                $res_top = $conn->query($sql_top);
                                while ($row = $res_top->fetch_assoc()) {
                                    $m = ($row['rev'] > 0) ? round(($row['profit'] / $row['rev']) * 100, 1) : 0;
                                    echo "<tr><td><b>{$row['retailer_name']}</b></td><td>$" . number_format($row['rev'] / 1000000, 2, ',', '.') . "M</td><td><span class='badge badge-success'>{$m}%</span></td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-danger">
                    <h6 class="m-0 font-weight-bold text-white">Mặt hàng cần nhập gấp</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Tồn kho</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $sql_list = "SELECT product_name, stock_quantity FROM products WHERE stock_quantity <= reorder_level ORDER BY stock_quantity ASC LIMIT 8";
                                $res_list = $conn->query($sql_list);
                                while ($r = $res_list->fetch_assoc()) {
                                    echo "<tr><td class='small py-2 px-3'>{$r['product_name']}</td><td class='py-2'><span class='text-danger font-weight-bold'>{$r['stock_quantity']}</span></td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Biểu đồ Line
    var ctxL = document.getElementById('chartLine').getContext('2d');
    new Chart(ctxL, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels_line); ?>,
            datasets: [{
                label: 'Doanh thu',
                data: <?php echo json_encode($values_line); ?>,
                borderColor: '#36A2EB',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                fill: true,
                tension: 0.4,
                pointRadius: 5
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(v) {
                            return v + 'M';
                        }
                    }
                }
            }
        }
    });

    // Biểu đồ Pie (Region)
    var ctxP = document.getElementById('chartPie').getContext('2d');
    new Chart(ctxP, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($labels_pie); ?>,
            datasets: [{
                data: <?php echo json_encode($values_pie); ?>,
                backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b']
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>

<?php
require('includes/footer.php');
require('includes/script.php');
?>