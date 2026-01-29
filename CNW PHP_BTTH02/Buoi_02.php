<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="style.scss">
    <title>ABC Shop</title>
</head>

<body>

    <?php

    use function PHPSTORM_META\map;

    $conn = mysqli_connect("localhost", "root", "", "abc_shop");
    if (!$conn) {
        die("Lỗi kết nối ! " . mysqli_connect_error());
    }

    ?>
    <div class="shop-container container">
        <div class="shop-header">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <a class="name-shop navbar-brand" href="#">ABC Shop</a>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mr-auto">
                        <li class="nav-item active">
                            <a class="nav-link" href="#">Trang chính </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#">Giới thiệu</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Danh mục
                            </a>
                            <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <a class="dropdown-item" href="#">Action</a>
                                <a class="dropdown-item" href="#">Another action</a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#">Something else here</a>
                            </div>
                        </li>
                    </ul>

                </div>
                <div class="Auth">
                    <button>Đăng nhập</button>
                    <button>Đăng ký</button>
                </div>
            </nav>
        </div>

        <div class="shop-content">
            <h3>Tất cả sản phẩm</h3>
            <div id="productCarousel" class="list-product carousel slide carousel-fade" data-bs-ride="carousel"
                data-bs-interval="3000">
                <div class="carousel-inner">
                    <?php
                    $sql = "SELECT * FROM sanpham";
                    $sanPham = mysqli_query($conn, $sql);
                    $listSP = mysqli_fetch_all($sanPham, MYSQLI_ASSOC);

                    $count = 0;
                    $isFirst = true;
                    foreach ($listSP as $p) {

                        // echo '<pre>';
                        // print_r($p['HinhAnh']);
                        // echo '</pre>';

                        if ($count % 4 === 0) {
                            $active = $isFirst ? 'active' : '';
                            $isFirst = false;
                            echo "<div class=' carousel-item $active'><div class='row '>";
                        }

                        echo "
                            <div class='col-4 product'>
                                <img src='images/{$p['HinhAnh']}'/>
                                <p class='name'>{$p['TenSP']} </p>
                                <p class='price'>{$p['Gia']} đ</p>
                                <button>Chọn mua</button>
                            </div>
                        ";

                        $count++;

                        if ($count % 4 === 0) {
                            echo "</div>
                            </div>";
                        }
                    }
                    if ($count % 4 !== 0) {
                        echo "</div>
                        </div>";
                    }
                    ?>
                </div>
            </div>
            <div class="pagination text-center">
                <nav aria-label="Page navigation example t">
                    <ul class="pagination ext-center">
                        <li class="page-item"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>

        </div>


    </div>
    <div id="carouselExampleIndicators" class="carousel slide shop-footer">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="./images/carousel/h1.jpg" alt="...">
            </div>
            <div class="carousel-item">
                <img src="./images/carousel/h2.jpg" alt="...">
            </div>
            <div class="carousel-item">
                <img src="./images/carousel/h3.jpg" alt="...">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>



    </div>
    <div class="row mt-3 footer-content">
        <!-- Grid column -->
        <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4" style="color:white">
            <!-- Content -->
            <h6 class="text-uppercase fw-bold mb-4">
                ABC Shop - Cửa hàng văn phòng phẩm
            </h6>
            <p>
                Địa chỉ: 18 Ung Văn Khiêm,Phường Long Xuyên, TP Long Xuyên, An Giang.
            </p>
            <p>
                SĐT: 076 3841190 - Email: abc@abc.com
            </p>
        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
            <!-- Links -->
            <h6 class="text-uppercase fw-bold mb-4">
                Danh mục hàng
            </h6>
            <p>
                <a href="#!" class="text-reset">Liên kết</a>
            </p>
            <p>
                <a href="#!" class="text-reset">Liên kết</a>
            </p>
            <p>
                <a href="#!" class="text-reset">Liên kết</a>
            </p>

        </div>
        <!-- Grid column -->

        <!-- Grid column -->
        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
            <!-- Links -->
            <h6 class="text-uppercase fw-bold mb-4">
                Dịch vụ khách hàng </h6>
            <p>
                <a href="#!" class="text-reset">Hướng dẫn mua hàng</a>
            </p>
            <p>
                <a href="#!" class="text-reset">Câu hỏi thường gặp</a>
            </p>
            <p>
                <a href="#!" class="text-reset">Liên hệ với chúng tôi</a>
            </p>
        </div>
        <!-- Grid column -->
        <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05); font-weight:bold ">
            © 2026 Copyright: ABC Shop
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>