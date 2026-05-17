<?php
require_once('../includes/adidasdb.php');
require('../includes/header.php');

$sql = "SELECT * FROM products ORDER BY product_name ASC";
$result = $conn->query($sql);
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Danh mục hàng hóa</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Tên sản phẩm</th>
                            <th>Giá niêm yết</th>
                            <th>Tình trạng kho</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['product_name']; ?></td>
                            <td><?php echo number_format($row['price_per_unit'], 0, ',', '.'); ?> đ</td>
                            <td>
                                <?php
                                    if ($row['stock_quantity'] <= 0) echo '<span class="badge badge-danger">Hết hàng</span>';
                                    elseif ($row['stock_quantity'] <= $row['reorder_level']) echo '<span class="badge badge-warning">Sắp hết (' . $row['stock_quantity'] . ')</span>';
                                    else echo '<span class="badge badge-success">Còn hàng (' . $row['stock_quantity'] . ')</span>';
                                    ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require('../includes/footer.php'); ?>