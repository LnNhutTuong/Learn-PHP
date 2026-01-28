<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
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
            <!-- <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button> -->
        </div>
    </div>
    </div>
    <div class="shop-footer">
        footer
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>