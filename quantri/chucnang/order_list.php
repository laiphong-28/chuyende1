<?php
require_once('../includes/adidasdb.php');
require('../includes/header.php');

// 1. Lấy từ khóa tìm kiếm
$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

// 2. Xử lý sắp xếp
$sort = isset($_GET['sort']) && $_GET['sort'] == 'asc' ? 'ASC' : 'DESC';
$next_sort = ($sort == 'DESC') ? 'asc' : 'desc';

// 3. Cấu hình phân trang
$rows_per_page = 20;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $rows_per_page;

// 4. Thiết lập điều kiện tìm kiếm
$where_sql = "";
if (!empty($search)) {
    $where_sql = " WHERE p.product_name LIKE '%$search%' OR s.sale_id LIKE '%$search%' ";
}

// 5. Lấy tổng số dòng và tính tổng số trang
$total_result = $conn->query("SELECT COUNT(*) as total FROM sales_data s LEFT JOIN products p ON s.product_id = p.product_id $where_sql");
$total_rows = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $rows_per_page);

// 6. Truy vấn dữ liệu
$sql = "SELECT s.*, p.product_name 
        FROM sales_data s
        LEFT JOIN products p ON s.product_id = p.product_id
        $where_sql
        ORDER BY s.invoice_date $sort 
        LIMIT $offset, $rows_per_page";
$result = $conn->query($sql);
?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Lịch sử bán hàng Adidas</h1>
        <div>
            <a href="?sort=<?php echo $next_sort; ?>&search=<?php echo $search; ?>"
                class="btn btn-sm btn-info shadow-sm">
                <i class="fas fa-sort fa-sm text-white-50"></i>
                Ngày: <?php echo ($sort == 'DESC') ? 'Mới nhất' : 'Cũ nhất'; ?>
            </a>
            <span class="badge badge-primary p-2 ml-2">Kết quả:
                <?php echo number_format($total_rows, 0, ',', '.'); ?></span>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary">
            <h6 class="m-0 font-weight-bold text-white">Danh sách hóa đơn</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr class="text-center">
                            <th>Mã đơn</th>
                            <th>Danh mục sản phẩm</th>
                            <th>Ngày hóa đơn</th>
                            <th>Số lượng bán</th>
                            <th>Tổng doanh thu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $qty = (float)$row['units_sold'];
                                $total = (float)$row['total_sales'];
                                $p_name = !empty($row['product_name']) ? $row['product_name'] : "Sản phẩm #" . $row['product_id'];

                                echo "<tr class='text-center'>
                                        <td>#{$row['sale_id']}</td>
                                        <td class='text-left font-weight-bold'>{$p_name}</td>
                                        <td>" . date('d/m/Y', strtotime($row['invoice_date'])) . "</td>
                                        <td>" . number_format($qty, 0, ',', '.') . "</td>
                                        <td class='text-right font-weight-bold text-success'>$" . number_format($total, 0, ',', '.') . "</td>
                                      </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>Không tìm thấy dữ liệu phù hợp.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center mt-4">

                    <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link"
                            href="?page=1&sort=<?php echo $sort; ?>&search=<?php echo $search; ?>">Đầu</a>
                    </li>

                    <li class="page-item <?php if ($page <= 1) echo 'disabled'; ?>">
                        <a class="page-link"
                            href="?page=<?php echo $page - 1; ?>&sort=<?php echo $sort; ?>&search=<?php echo $search; ?>"
                            aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>

                    <?php
                    $range = 2; // Số lượng trang hiển thị trước và sau trang hiện tại
                    for ($i = ($page - $range); $i < (($page + $range) + 1); $i++) {
                        if ($i > 0 && $i <= $total_pages) {
                            echo '<li class="page-item ' . ($i == $page ? 'active' : '') . '">
                                    <a class="page-link" href="?page=' . $i . '&sort=' . $sort . '&search=' . $search . '">' . $i . '</a>
                                  </li>';
                        }
                    }
                    ?>

                    <li class="page-item <?php if ($page >= $total_pages) echo 'disabled'; ?>">
                        <a class="page-link"
                            href="?page=<?php echo $page + 1; ?>&sort=<?php echo $sort; ?>&search=<?php echo $search; ?>"
                            aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>

                    <li class="page-item <?php if ($page >= $total_pages) echo 'disabled'; ?>">
                        <a class="page-link"
                            href="?page=<?php echo $total_pages; ?>&sort=<?php echo $sort; ?>&search=<?php echo $search; ?>">Cuối</a>
                    </li>

                </ul>
            </nav>
            <div class="text-center small text-gray-500">
                Trang <?php echo $page; ?> trên tổng số <?php echo $total_pages; ?>
            </div>
        </div>
    </div>
</div>

<?php require('../includes/footer.php'); ?>