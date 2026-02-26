<?php
include("inc/top.php");

$dm = new DANHMUC();
$danhmuc = $dm->laydanhmuc();
?>

<div class="container px-4 px-lg-5 mt-5">

    <?php foreach ($danhmuc as $dm): ?>

        <h3 class="mb-4 text-primary">
            <?php echo $dm["tendanhmuc"]; ?>
        </h3>

        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">

            <?php
            $i = 0;
            foreach ($mathang as $m):
                if ($m["danhmuc_id"] == $dm["id"] && $i < 4):
                    $i++;
            ?>

                    <div class="col mb-5">
                        <div class="card h-100 shadow">

                            <?php if ($m["giagoc"] != $m["giaban"]): ?>
                                <div class="badge bg-danger text-white position-absolute"
                                    style="top: 0.5rem; right: 0.5rem">
                                    Giảm giá
                                </div>
                            <?php endif; ?>

                            <!-- Hình ảnh -->
                            <a href="?action=detail&id=<?php echo $m["id"]; ?>">
                                <img class="card-img-top"
                                    src="../<?php echo $m["hinhanh"]; ?>"
                                    alt="<?php echo $m["tenmathang"]; ?>" />
                            </a>

                            <!-- Nội dung -->
                            <div class="card-body p-4">
                                <div class="text-center">

                                    <a class="text-decoration-none"
                                        href="?action=detail&id=<?php echo $m["id"]; ?>">
                                        <h5 class="fw-bolder text-info">
                                            <?php echo $m["tenmathang"]; ?>
                                        </h5>
                                    </a>

                                    <!-- Rating fake -->
                                    <div class="d-flex justify-content-center small text-warning mb-2">
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                        <div class="bi-star-fill"></div>
                                    </div>

                                    <!-- Giá -->
                                    <?php if ($m["giagoc"] != $m["giaban"]): ?>
                                        <span class="text-muted text-decoration-line-through">
                                            <?php echo number_format($m["giagoc"]); ?>đ
                                        </span>
                                    <?php endif; ?>

                                    <span class="text-danger fw-bolder">
                                        <?php echo number_format($m["giaban"]); ?>đ
                                    </span>

                                </div>
                            </div>

                            <!-- Button -->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center">
                                    <a class="btn btn-outline-info mt-auto" href="#">
                                        Chọn mua
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>

            <?php
                endif;
            endforeach;
            ?>

        </div>

    <?php endforeach; ?>

    <!-- Pagination -->
    <ul class="pagination justify-content-center" style="margin:20px 0">
        <li class="page-item">
            <a class="page-link" href="#"><i class="bi bi-caret-left-fill"></i></a>
        </li>
        <li class="page-item"><a class="page-link" href="#">1</a></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item">
            <a class="page-link" href="#"><i class="bi bi-caret-right-fill"></i></a>
        </li>
    </ul>

</div>

<?php include("inc/bottom.php"); ?>