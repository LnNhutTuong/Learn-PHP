<?php

include("inc/top.php");

$id = isset($_GET['id']) ?? 0;

$mh = new MATHANG();
$mhct = $mh->laymathangtheoid($id);

$mathang = $mh->laymathang()

// echo '<pre>';
// print_r($mathang);
// echo '</pre>';

?>

<div class="row">
    <div class="col-sm-7">

        <h3 class="text-info"><?php echo $mhct["tenmathang"]; ?></h3>

        <div><img width="500px" src="../<?php echo $mhct["hinhanh"]; ?>"></div>


        <div>
            <h4 class="text-primary">Giá bán:
                <span class="text-danger"><?php echo number_format($mhct["giaban"]); ?> đ</span>
            </h4>
            <form method="post" class="form-inline">
                <input type="hidden" name="action" value="chovaogio">
                <input type="hidden" name="id" value="<?php echo $mhct["id"]; ?>">
                <div class="row">
                    <div class="col">
                        <input type="number" class="form-control" name="soluong" value="1">
                    </div>
                    <div class="col">
                        <input type="submit" class="btn btn-primary" value="Chọn mua">
                    </div>
                </div>
            </form>
        </div>

        <div>
            <h4 class="text-primary">Mô tả sản phẩm: </h4>
            <p><?php echo $mhct["mota"]; ?></p>
        </div>
        <br>
    </div>

    <div class="col-sm-5">
        <h3 class="text-warning text-center">Cùng danh mục:</h3>

        <div class="row">
            <?php
            foreach ($mathang as $m):
                if ($m["danhmuc_id"] == $mhct["danhmuc_id"] && $m["id"] != $mhct["id"]) {
            ?>
                    <div class="col-6 mb-4">
                        <div class="card h-100 shadow">

                            <?php if ($m["giaban"] != $m["giagoc"]) { ?>
                                <div class="badge bg-danger text-white position-absolute"
                                    style="top: 0.5rem; right: 0.5rem">
                                    Giảm giá
                                </div>
                            <?php } ?>

                            <a href="?action=detail&id=<?php echo $m["id"]; ?>">
                                <img class="card-img-top img-fluid"
                                    src="../<?php echo $m["hinhanh"]; ?>"
                                    alt="<?php echo $m["tenmathang"]; ?>" />
                            </a>

                            <div class="card-body p-3">
                                <div class="text-center">
                                    <a class="text-decoration-none"
                                        href="?action=detail&id=<?php echo $m["id"]; ?>">
                                        <h6 class="fw-bolder text-info">
                                            <?php echo $m["tenmathang"]; ?>
                                        </h6>
                                    </a>

                                    <?php if ($m["giaban"] != $m["giagoc"]) { ?>
                                        <span class="text-muted text-decoration-line-through">
                                            <?php echo number_format($m["giagoc"]); ?>đ
                                        </span>
                                    <?php } ?>

                                    <div class="text-danger fw-bolder">
                                        <?php echo number_format($m["giaban"] * 0.9); ?>đ
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer p-3 bg-transparent border-top-0 text-center">
                                <a class="btn btn-outline-info btn-sm" href="#">
                                    Chọn mua
                                </a>
                            </div>
                        </div>
                    </div>

            <?php
                }
            endforeach;
            ?>
        </div>
    </div>
</div>



<?php include("inc/bottom.php"); ?>