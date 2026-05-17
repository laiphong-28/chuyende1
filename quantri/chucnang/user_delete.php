<?php
require_once('../includes/adidasdb.php');

// Lấy ID cần xóa và ép kiểu số nguyên
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Thực hiện lệnh xóa
    $sql = "DELETE FROM users WHERE user_id = $id";

    if ($conn->query($sql) === TRUE) {
        // Xóa thành công, quay về danh sách
        header("Location: users.php");
        exit();
    } else {
        echo "Lỗi khi xóa: " . $conn->error;
    }
} else {
    // ID không hợp lệ thì quay về danh sách luôn
    header("Location: users.php");
    exit();
}