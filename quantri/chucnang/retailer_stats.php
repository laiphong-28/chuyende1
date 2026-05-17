<?php
require_once('../includes/adidasdb.php');
require('../includes/header.php');

// Truy vấn tổng doanh thu theo nhà bán lẻ dựa trên cấu trúc bảng thực tế
$sql = "SELECT r.retailer_name, SUM(s.total_sales) as total_revenue 
        FROM retailers r
        JOIN sales_data s ON r.retailer_id = s.retailer_id
        GROUP BY r.retailer_id, r.retailer_name";

$result = $conn->query($sql);
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Thống kê Doanh thu theo Nhà bán lẻ</h1>

    <div class="row">
        <?php
        if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                <?php echo $row['retailer_name']; ?>
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                $<?php echo number_format($row['total_revenue'], 0, ',', '.'); ?>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-store fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
            endwhile;
        else:
            echo "<div class='col-12'><div class='alert alert-danger'>Không tìm thấy dữ liệu thống kê. Vui lòng kiểm tra lại liên kết retailer_id giữa hai bảng.</div></div>";
        endif;
        ?>
    </div>
</div>

<?php require('../includes/footer.php'); ?>