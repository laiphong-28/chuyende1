<?php
require_once('../includes/adidasdb.php');
$sql = "SELECT * FROM products ORDER BY product_id DESC";
$result = $conn->query($sql);
require('../includes/header.php');
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Quản lý Sản phẩm</h1>
        <a href="product_add.php" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Thêm sản phẩm mới
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Tên sản phẩm</th>
                            <th>Giá bán</th>
                            <th>Số lượng kho</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                        <td>{$row['product_id']}</td>
                                        <td>{$row['product_name']}</td>
                                        <td>" . number_format($row['price_per_unit'], 0, ',', '.') . "$</td>
                                        <td>{$row['stock_quantity']}</td>
                                        <td class='text-center'>
                                            <a href='product_edit.php?id={$row['product_id']}' class='btn btn-warning btn-sm'><i class='fas fa-edit'></i></a>
                                            <a href='product_delete.php?id={$row['product_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Xác nhận xóa?\")'><i class='fas fa-trash'></i></a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>Chưa có sản phẩm nào</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require('../includes/footer.php'); ?>