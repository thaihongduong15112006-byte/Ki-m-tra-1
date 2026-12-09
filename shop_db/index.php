
<?php
require_once "config/database.php";
require_once "controllers/ProductController.php";

$controller = new ProductController($conn);

$controller->index();
?>
