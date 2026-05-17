<?php
// Lùi 1 cấp để vào includes
require_once('../includes/adidasdb.php');

$sql = "SELECT * FROM users ORDER BY user_id ASC";
$result = $conn->query($sql);

require('../includes/header.php');
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Quản lý tài khoản nhân viên</h1>
        <a href="user_add.php" class="btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-user-plus fa-sm text-white-50"></i> Thêm tài khoản
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-dark">
            <h6 class="m-0 font-weight-bold text-white">Danh sách nhân sự quản trị</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-light text-center">
                        <tr>
                            <th>ID</th>
                            <th>Tên đăng nhập</th>
                            <th>Họ và tên</th>
                            <th>Quyền hạn</th>
                            <th>Ngày tạo</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $role_color = ($row['role'] == 'Admin') ? 'text-danger' : 'text-primary';
                                echo "<tr>
                                        <td class='text-center'>{$row['user_id']}</td>
                                        <td><strong>{$row['username']}</strong></td>
                                        <td>{$row['full_name']}</td>
                                        <td class='text-center $role_color font-weight-bold'>{$row['role']}</td>
                                        <td class='text-center'>" . date('d/m/Y', strtotime($row['created_at'])) . "</td>
                                        <td class='text-center'>
                                            <a href='user_edit.php?id={$row['user_id']}' class='btn btn-warning btn-sm'>
                                                <i class='fas fa-edit'></i>
                                            </a>
                                            <a href='user_delete.php?id={$row['user_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Xác nhận xóa tài khoản này?\")'>
                                                <i class='fas fa-trash'></i>
                                            </a>
                                        </td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>Chưa có nhân viên nào</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
require('../includes/footer.php');
// Đảm bảo file script.php cũng lùi 1 cấp nếu nó nằm trong includes
if (file_exists('../includes/script.php')) {
    require('../includes/script.php');
}
?>