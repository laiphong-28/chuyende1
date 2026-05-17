<?php
// 1. Kết nối database - Lùi 1 cấp để vào includes
require_once('../includes/adidasdb.php');

// Lấy ID nhân viên từ thanh địa chỉ và ép kiểu số nguyên để bảo mật
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $res = $conn->query("SELECT * FROM users WHERE user_id = $id");
    $user = $res->fetch_assoc();
    if (!$user) {
        header("Location: users.php");
        exit();
    }
} else {
    header("Location: users.php");
    exit();
}

// 2. Xử lý khi nhấn nút Cập nhật
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $role = $conn->real_escape_string($_POST['role']);
    $username = $conn->real_escape_string($_POST['username']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username='$username', password='$password', full_name='$full_name', role='$role' WHERE user_id=$id";
    } else {
        $sql = "UPDATE users SET username='$username', full_name='$full_name', role='$role' WHERE user_id=$id";
    }

    if ($conn->query($sql) === TRUE) {
        // Thông báo thành công và chuyển hướng
        echo "<script>alert('Cập nhật thành công!'); window.location.href='users.php';</script>";
        exit();
    } else {
        echo "Lỗi: " . $conn->error;
    }
}

// Nạp Header - Lùi 1 cấp
require('../includes/header.php');
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Chỉnh sửa thông tin nhân viên</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="POST">
                <div class="form-group">
                    <label>Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" value="<?php echo $user['username']; ?>"
                        required>
                </div>
                <div class="form-group">
                    <label>Mật khẩu mới (Để trống nếu không muốn đổi)</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="form-group">
                    <label>Họ và tên</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo $user['full_name']; ?>"
                        required>
                </div>
                <div class="form-group">
                    <label>Quyền hạn</label>
                    <select name="role" class="form-control">
                        <option value="Staff" <?php if ($user['role'] == 'Staff') echo 'selected'; ?>>Nhân viên (Staff)
                        </option>
                        <option value="Admin" <?php if ($user['role'] == 'Admin') echo 'selected'; ?>>Quản trị viên
                            (Admin)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning">Cập nhật thông tin</button>
                <a href="users.php" class="btn btn-secondary">Hủy</a>
            </form>
        </div>
    </div>
</div>

<?php
// Nạp Footer - Lùi 1 cấp
require('../includes/footer.php');
?>