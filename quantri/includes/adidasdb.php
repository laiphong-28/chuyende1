<?php
$servername = "localhost";
$username = "root";
$password = ""; // Mặc định của Laragon là trống
$dbname = "adidasdb"; // Tên database của bạn

// Tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
// Thiết lập font tiếng Việt để không bị lỗi hiển thị
$conn->set_charset("utf8mb4");
