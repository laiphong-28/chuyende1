<?php
require_once('../includes/adidasdb.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['product_name']);
    $price = $_POST['price_per_unit'];
    $stock = $_POST['stock_quantity'];
    $reorder = $_POST['reorder_level'];

    $sql = "INSERT INTO products (product_name, price_per_unit, stock_quantity, reorder_level) 
            VALUES ('$name', '$price', '$stock', '$reorder')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Nhập hàng thành công!'); window.location.href='product_list.php';</script>";
        exit();
    }
}
require('../includes/header.php');
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Nhập hàng Adidas mới</h1>
    <div class="card shadow mb-4 col-md-6">
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="product_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Giá nhập ($USD)</label>
                    <input type="number" name="price_per_unit" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Số lượng kho</label>
                    <input type="number" name="stock_quantity" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Mức cảnh báo (Reorder Level)</label>
                    <input type="number" name="reorder_level" class="form-control" value="50">
                </div>
                <button type="submit" class="btn btn-primary">Xác nhận nhập kho</button>
            </form>
        </div>
    </div>
</div>

<?php require('../includes/footer.php'); ?>