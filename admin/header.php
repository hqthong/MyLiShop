<?php
$current_page = basename($_SERVER['PHP_SELF'] ?? '');
?>
<header class="admin-topbar">
    <a class="admin-brand" href="index.php">
        <span class="admin-brand-mark"><i class="fa fa-shopping-bag"></i></span>
        <span>MyLiShop <small style="font-size:10px;color:#9aa7b5;font-weight:600">ADMIN</small></span>
    </a>
    <div class="admin-topbar-right"><i class="fa fa-shield"></i> Khu vực quản trị hệ thống</div>
</header>
<aside class="admin-sidebar">
    <div class="sidebar-caption">Menu quản trị</div>
    <ul class="nav" id="side-menu">
        <li class="<?= $current_page === 'index.php' ? 'active' : '' ?>">
            <a href="index.php"><i class="fa fa-dashboard"></i> Tổng quan</a>
        </li>
        <li><a href="category-list.php"><i class="fa fa-tags"></i> Danh mục sản phẩm</a></li>
        <li class="<?= in_array($current_page, ['product-list.php','product-add.php','product-edit.php']) ? 'active' : '' ?>">
            <a href="product-list.php"><i class="fa fa-cube"></i> Sản phẩm</a>
            <ul class="nav-second-level">
                <li><a class="<?= $current_page === 'product-list.php' ? 'active' : '' ?>" href="product-list.php">Danh sách sản phẩm</a></li>
                <li><a class="<?= $current_page === 'product-add.php' ? 'active' : '' ?>" href="product-add.php">Thêm sản phẩm</a></li>
            </ul>
        </li>
        <li><a href="order-list.php"><i class="fa fa-shopping-cart"></i> Đơn hàng</a></li>
        <li><a href="user-list.php"><i class="fa fa-users"></i> Tài khoản người dùng</a></li>
        <li><a href="contact-list.php"><i class="fa fa-comments"></i> Liên hệ</a></li>
    </ul>
</aside>
