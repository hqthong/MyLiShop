
<?php
require_once '../model/connect.php';

// Lấy danh sách sản phẩm còn hàng
$sql = "SELECT * FROM products WHERE status = 0 ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

$products = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyLiShop - Thời trang của bạn</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            background: #f8f9fa;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .navbar {
            background: white;
            padding: 15px 0;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }

        .navbar-brand {
            font-size: 27px;
            font-weight: 800;
            color: #0f8b8d !important;
        }

        .nav-link {
            font-weight: 600;
            color: #444;
            margin: 0 8px;
        }

        .nav-link:hover {
            color: #0f8b8d;
        }

        .section-title {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .product-card {
            background: white;
            border-radius: 13px;
            overflow: hidden;
            height: 100%;
            transition: 0.3s;
            border: 1px solid #eee;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            background: #eee;
        }

        .product-info {
            padding: 18px;
        }

        .product-name {
            font-size: 16px;
            font-weight: 700;
            min-height: 42px;
        }

        .product-price {
            color: #0f8b8d;
            font-size: 19px;
            font-weight: 800;
        }

        .old-price {
            color: #999;
            text-decoration: line-through;
            font-size: 13px;
        }

        .btn-shop {
            background: #0f8b8d;
            color: white;
            border-radius: 25px;
            padding: 9px 20px;
            font-weight: 600;
        }

        .btn-shop:hover {
            background: #087477;
            color: white;
        }

        .service-box {
            background: white;
            border-radius: 12px;
            padding: 25px 15px;
            text-align: center;
            height: 100%;
        }

        .service-box i {
            font-size: 30px;
            color: #0f8b8d;
            margin-bottom: 12px;
        }

        footer {
            background: #202b35;
            color: white;
            padding: 40px 0 20px;
            margin-top: 70px;
        }

        footer p {
            color: #ccc;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <i class="fa-solid fa-bag-shopping"></i> MyLiShop
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Trang chủ</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#products">Sản phẩm</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#services">Dịch vụ</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#footer">Liên hệ</a>
                </li>
            </ul>

            <div class="d-flex gap-2">
                <a href="#" class="btn btn-outline-dark rounded-pill">
                    <i class="fa-regular fa-user"></i> Đăng nhập
                </a>

                <a href="#" class="btn btn-shop">
                    <i class="fa-solid fa-cart-shopping"></i> Giỏ hàng
                </a>
            </div>

        </div>
    </div>
</nav>


<!-- SLIDES -->
<div class="container mt-4">
    <?php include '../model/slides.php'; ?>
</div>


<!-- DỊCH VỤ -->
<div class="container mb-5" id="services">
    <div class="row g-3">

        <div class="col-md-4">
            <div class="service-box">
                <i class="fa-solid fa-truck-fast"></i>
                <h5>Giao hàng nhanh</h5>
                <p class="text-muted mb-0">Giao hàng tận nơi tiện lợi.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="service-box">
                <i class="fa-solid fa-shield-halved"></i>
                <h5>Thanh toán an toàn</h5>
                <p class="text-muted mb-0">Mua sắm an tâm và dễ dàng.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="service-box">
                <i class="fa-solid fa-headset"></i>
                <h5>Hỗ trợ khách hàng</h5>
                <p class="text-muted mb-0">Luôn sẵn sàng hỗ trợ bạn.</p>
            </div>
        </div>

    </div>
</div>


<!-- SẢN PHẨM -->
<div class="container mb-5" id="products">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="section-title mb-1">Sản phẩm mới nhất</h2>
            <p class="text-muted">Khám phá những sản phẩm nổi bật tại MyLiShop.</p>
        </div>
    </div>

    <div class="row g-4">

        <?php if (count($products) > 0): ?>

            <?php foreach ($products as $product): ?>

                <?php
                    $gia = (float)$product['price'];
                    $giam = (float)$product['saleprice'];

                    // saleprice là phần trăm giảm giá
                    $giaSauGiam = $gia - ($gia * $giam / 100);

                    $hinhAnh = !empty($product['image'])
                        ? '../' . ltrim($product['image'], '/')
                        : '../images/background.jpg';
                ?>

                <div class="col-lg-3 col-md-4 col-6">

                    <div class="product-card">

                        <img src="<?php echo htmlspecialchars($hinhAnh); ?>"
                             class="product-image"
                             alt="<?php echo htmlspecialchars($product['name']); ?>">

                        <div class="product-info">

                            <h5 class="product-name">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </h5>

                            <?php if ($giam > 0): ?>

                                <div class="old-price">
                                    <?php echo number_format($gia, 0, ',', '.'); ?> đ
                                </div>

                                <div class="product-price">
                                    <?php echo number_format($giaSauGiam, 0, ',', '.'); ?> đ
                                </div>

                                <span class="badge bg-danger">
                                    -<?php echo $giam; ?>%
                                </span>

                            <?php else: ?>

                                <div class="product-price">
                                    <?php echo number_format($gia, 0, ',', '.'); ?> đ
                                </div>

                            <?php endif; ?>

                            <button class="btn btn-shop w-100 mt-3" type="button">
                                <i class="fa-solid fa-cart-plus"></i>
                                Xem sản phẩm
                            </button>

                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12 text-center py-5">
                <i class="fa-solid fa-box-open fa-3x text-muted mb-3"></i>
                <h5>Hiện chưa có sản phẩm</h5>
                <p class="text-muted">Vui lòng quay lại sau nhé!</p>
            </div>

        <?php endif; ?>

    </div>
</div>


<!-- FOOTER -->
<footer id="footer">
    <div class="container">

        <div class="row g-4">

            <div class="col-md-4">
                <h3 class="fw-bold">MyLiShop</h3>
                <p>Khám phá phong cách thời trang của riêng bạn.</p>
            </div>

            <div class="col-md-4">
                <h5>Liên kết</h5>
                <p><a href="index.php" class="text-white text-decoration-none">Trang chủ</a></p>
                <p><a href="#products" class="text-white text-decoration-none">Sản phẩm</a></p>
                <p><a href="#services" class="text-white text-decoration-none">Dịch vụ</a></p>
            </div>

            <div class="col-md-4">
                <h5>Thông tin liên hệ</h5>
                <p><i class="fa-solid fa-phone"></i> Hotline: 0123 456 789</p>
                <p><i class="fa-solid fa-envelope"></i> Email: support@mylishop.com</p>
                <p><i class="fa-solid fa-location-dot"></i> Đà Nẵng, Việt Nam</p>
            </div>

        </div>

        <hr class="border-secondary">

        <p class="text-center mb-0">
            © 2026 MyLiShop. All rights reserved.
        </p>

    </div>
</footer>


<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
