<?php
require_once('../includes/adidasdb.php');
require('../includes/header.php');

// Truy vấn các sản phẩm có số lượng kho <= mức cảnh báo đặt hàng
$sql = "SELECT * FROM products WHERE stock_quantity <= reorder_level ORDER BY stock_quantity ASC";
$result = $conn->query($sql);
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-danger">Cảnh báo: Sản phẩm sắp hết hàng</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="bg-danger text-white">
                        <tr>
                            <th>Tên sản phẩm</th>
                            <th>Tồn kho thực tế</th>
                            <th>Mức cảnh báo</th>
                            <th>Tình trạng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>{$row['product_name']}</td>
                                        <td><b class='text-danger'>{$row['stock_quantity']}</b></td>
                                        <td>{$row['reorder_level']}</td>
                                        <td><span class='badge badge-warning'>Cần nhập hàng ngay</span></td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>Kho hàng vẫn đang ở mức an toàn.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require('../includes/footer.php'); ?>