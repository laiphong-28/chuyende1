<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/quantri/index.php">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-shoe-prints"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Adidas Admin</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item active">
        <a class="nav-link" href="/quantri/index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Bảng điều khiển</span></a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Quản lý hệ thống</div>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProduct">
            <i class="fas fa-box"></i>
            <span>Quản lý Kho hàng</span>
        </a>
        <div id="collapseProduct" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="/quantri/chucnang/product_list.php">Liệt kê sản phẩm</a>
                <a class="collapse-item" href="/quantri/chucnang/product_add.php">Nhập hàng mới</a>
                <a class="collapse-item" href="/quantri/chucnang/product_low_stock.php">Cảnh báo tồn kho</a>
            </div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseOrder">
            <i class="fas fa-receipt"></i>
            <span>Đơn hàng & Doanh thu</span>
        </a>
        <div id="collapseOrder" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="/quantri/chucnang/order_list.php">Lịch sử bán hàng</a>
                <a class="collapse-item" href="/quantri/chucnang/retailer_stats.php">Thống kê nhà bán lẻ</a>
            </div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="/quantri/chucnang/users.php">
            <i class="fas fa-user-cog"></i>
            <span>Quản lý Nhân viên</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>