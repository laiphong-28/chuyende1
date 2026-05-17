<?php
require_once('../includes/adidasdb.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $res = $conn->query("SELECT * FROM products WHERE product_id = $id");
    $pro = $res->fetch_assoc();
    if (!$pro) {
        header("Location: product_list.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['product_name']);
    $price = $_POST['price'];
    // Đổi tên biến cho đồng nhất với database
    $stock_qty = $_POST['stock'];

    // QUAN TRỌNG: Cập nhật đúng tên cột stock_quantity trong database của bạn
    $sql = "UPDATE products SET product_name='$name', price='$price', stock_quantity='$stock_qty' WHERE product_id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Cập nhật sản phẩm thành công!'); window.location.href='product_list.php';</script>";
        exit();
    }
}

require('../includes/header.php');
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Sửa sản phẩm</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label>Tên sản phẩm</label>
                    <input type="text" name="product_name" class="form-control"
                        value="<?php echo htmlspecialchars($pro['product_name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label>Giá bán ($USD)</label>
                    <input type="number" name="price" class="form-control" value="<?php echo $pro['price'] ?? 0; ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Số lượng trong kho</label>
                    <input type="number" name="stock" class="form-control"
                        value="<?php echo $pro['stock_quantity'] ?? 0; ?>" required>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-warning">Cập nhật</button>
                    <a href="product_list.php" class="btn btn-secondary">Hủy</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require('../includes/footer.php'); ?>