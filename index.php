<?php
require_once 'src/Controllers/HomeController.php';

use HomelyStores\Controllers\HomeController;

$controller = new HomeController();
$controller->index();