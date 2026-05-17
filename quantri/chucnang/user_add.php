<?php
// 1. Kết nối database - Lùi 1 cấp để vào includes
require_once('../includes/adidasdb.php');

// 2. Xử lý khi nhấn nút Thêm
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $role = $conn->real_escape_string($_POST['role']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Mã hóa mật khẩu

    // Kiểm tra xem username đã tồn tại chưa
    $check_user = $conn->query("SELECT * FROM users WHERE username = '$username'");

    if ($check_user->num_rows > 0) {
        echo "<script>alert('Tên đăng nhập đã tồn tại!');</script>";
    } else {
        $sql = "INSERT INTO users (username, password, full_name, role, created_at) 
                VALUES ('$username', '$password', '$full_name', '$role', NOW())";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Thêm tài khoản thành công!'); window.location.href='users.php';</script>";
            exit();
        } else {
            echo "Lỗi: " . $conn->error;
        }
    }
}

// Nạp Header
require('../includes/header.php');
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Thêm tài khoản nhân viên mới</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label>Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" placeholder="Nhập tên đăng nhập..."
                        required>
                </div>
                <div class="form-group">
                    <label>Mật khẩu</label>
                    <input type="password" name="password" class="form-control" placeholder="Nhập mật khẩu..." required>
                </div>
                <div class="form-group">
                    <label>Họ và tên</label>
                    <input type="text" name="full_name" class="form-control" placeholder="Nhập họ và tên..." required>
                </div>
                <div class="form-group">
                    <label>Quyền hạn</label>
                    <select name="role" class="form-control">
                        <option value="Staff">Nhân viên (Staff)</option>
                        <option value="Admin">Quản trị viên (Admin)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Tạo tài khoản</button>
                <a href="users.php" class="btn btn-secondary">Quay lại</a>
            </form>
        </div>
    </div>
</div>

<?php require('../includes/footer.php'); ?>