<?php

include("inc/top.php");

$id = isset($_GET['id']) ?? 0;

$dm = new DANHMUC();
$danhmuc = $dm->laydanhmuctheoid($id);

$mh = new MATHANG();
$mathang = $mh->laymathangtheodanhmuc($id);

?>

<div class="category-container container">
    <h3 class="text-info"><?php echo $danhmuc["tendanhmuc"];  ?> </h3>
    <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">

        <?php foreach ($mathang as $m): ?>
            <div class="col mb-5">
                <div class="card h-100 shadow">

                    <?php if ($m["giagoc"] != $m["giaban"]): ?>
                        <div class="badge bg-danger position-absolute"
                            style="top: 0.5rem; right: 0.5rem">
                            Giảm giá
                        </div>
                    <?php endif; ?>

                    <a href="?action=detail&id=<?= $m["id"]; ?>">
                        <img class="card-img-top"
                            src="../<?= $m["hinhanh"]; ?>"
                            alt="<?= $m["tenmathang"]; ?>">
                    </a>

                    <div class="card-body text-center">
                        <a class="text-decoration-none"
                            href="?action=detail&id=<?= $m["id"]; ?>">
                            <h5 class="fw-bold text-info">
                                <?= $m["tenmathang"]; ?>
                            </h5>
                        </a>

                        <?php if ($m["giagoc"] != $m["giaban"]): ?>
                            <span class="text-muted text-decoration-line-through">
                                <?= number_format($m["giagoc"]); ?>đ
                            </span>
                        <?php endif; ?>

                        <div class="text-danger fw-bold">
                            <?= number_format($m["giaban"]); ?>đ
                        </div>
                    </div>

                    <div class="card-footer bg-transparent border-top-0 text-center">
                        <a class="btn btn-outline-info">
                            Chọn mua
                        </a>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>

    </div>
</div>