
<div id="mainSlides" class="carousel slide"
     data-bs-ride="carousel" data-bs-interval="2000">

    <!-- Indicators -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#mainSlides"
            data-bs-slide-to="0" class="active"></button>

        <button type="button" data-bs-target="#mainSlides"
            data-bs-slide-to="1"></button>

        <button type="button" data-bs-target="#mainSlides"
            data-bs-slide-to="2"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">

        <div class="carousel-item active">
            <img src="../images/banner/banner.jpg"
                 class="d-block w-100" alt="Banner 1">

            <div class="carousel-caption">
                <h2>Khám phá phong cách của bạn</h2>
                <p>Bộ sưu tập thời trang mới nhất tại MyLiShop.</p>
                <a href="#products" class="btn btn-light">Mua sắm ngay</a>
            </div>
        </div>

        <div class="carousel-item">
            <img src="../images/banner/2.jpg"
                 class="d-block w-100" alt="Banner 2">

            <div class="carousel-caption">
                <h2>Thời trang tạo nên cá tính</h2>
                <p>Tự tin thể hiện phong cách riêng của bạn.</p>
                <a href="#products" class="btn btn-light">Khám phá ngay</a>
            </div>
        </div>

        <div class="carousel-item">
            <img src="../images/banner/3.jpg"
                 class="d-block w-100" alt="Banner 3">

            <div class="carousel-caption">
                <h2>Ưu đãi dành riêng cho bạn</h2>
                <p>Mua sắm ngay hôm nay tại MyLiShop.</p>
                <a href="#products" class="btn btn-light">Xem sản phẩm</a>
            </div>
        </div>

    </div>

    <!-- Previous -->
    <button class="carousel-control-prev" type="button"
        data-bs-target="#mainSlides" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>

    <!-- Next -->
    <button class="carousel-control-next" type="button"
        data-bs-target="#mainSlides" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>

</div>

<style>
    #mainSlides {
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 40px;
    }

    #mainSlides .carousel-item img {
        width: 100%;
        height: 460px;
        object-fit: cover;
        filter: brightness(65%);
    }

    #mainSlides .carousel-caption {
        top: 50%;
        bottom: auto;
        transform: translateY(-50%);
    }

    #mainSlides .carousel-caption h2 {
        font-size: 38px;
        font-weight: 800;
        margin: 15px 0;
    }

    #mainSlides .carousel-caption p {
        font-size: 17px;
    }

    #mainSlides .carousel-caption .btn {
        border-radius: 25px;
        padding: 10px 25px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        #mainSlides .carousel-item img {
            height: 280px;
        }

        #mainSlides .carousel-caption h2 {
            font-size: 21px;
        }

        #mainSlides .carousel-caption p {
            font-size: 12px;
        }
    }
</style>
