<?php
require_once('../includes/adidasdb.php');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Thực hiện xóa sản phẩm dựa trên ID
    $sql = "DELETE FROM products WHERE product_id = $id";

    if ($conn->query($sql) === TRUE) {
        header("Location: product_list.php");
        exit();
    } else {
        echo "Lỗi khi xóa sản phẩm: " . $conn->error;
    }
} else {
    header("Location: product_list.php");
    exit();
}