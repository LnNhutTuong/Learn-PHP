<?php
require("../model/database.php");
require("../model/danhmuc.php");
require("../model/mathang.php");


$dm = new DANHMUC();
$danhmuc = $dm->laydanhmuc();
$mh = new MATHANG();

if (isset($_REQUEST["action"])) {
    $action = $_REQUEST["action"];
} else {
    $action = "null";
}


switch ($action) {
    case "null":
        $mathang = $mh->laymathang();
        include("main.php");
        break;
    case "group":
        include("group.php");
        break;
    case "detail":
        include("detail.php");
        break;
    default:
        break;
}
