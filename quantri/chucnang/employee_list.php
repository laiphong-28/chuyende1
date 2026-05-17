<?php
// 1. Kết nối database - Lùi 1 cấp để vào includes
require_once('../includes/adidasdb.php');

// 2. Truy vấn danh sách nhân viên
$sql = "SELECT full_name, role, created_at FROM users ORDER BY role DESC";
$result = $conn->query($sql);

require('../includes/header.php');
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Báo cáo danh sách nhân sự</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary">
            <h6 class="m-0 font-weight-bold text-white">Thông tin nhân viên hệ thống</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Họ và tên nhân viên</th>
                            <th>Chức vụ / Quyền hạn</th>
                            <th>Ngày gia nhập hệ thống</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $badge_class = ($row['role'] == 'Admin') ? 'badge-danger' : 'badge-info';
                                echo "<tr>
                                        <td><strong>{$row['full_name']}</strong></td>
                                        <td><span class='badge $badge_class'>{$row['role']}</span></td>
                                        <td>" . date('d/m/Y', strtotime($row['created_at'])) . "</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center'>Không có dữ liệu nhân sự</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                <button onclick="window.print()" class="btn btn-secondary">
                    <i class="fas fa-print"></i> In danh sách này
                </button>
            </div>
        </div>
    </div>
</div>

<?php require('../includes/footer.php'); ?>