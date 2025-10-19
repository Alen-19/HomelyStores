<?php
require_once 'includes/header.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

require_once 'src/Config/Database.php';
require_once 'src/Models/Model.php';
require_once 'src/Models/Product.php';
require_once 'src/Models/Order.php';
require_once 'src/Controllers/Controller.php';
require_once 'src/Controllers/OrderController.php';

use HomelyStores\Controllers\OrderController;

$controller = new OrderController();
$controller->index();

require_once 'includes/footer.php';
?>