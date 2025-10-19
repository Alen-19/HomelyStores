<?php
require_once __DIR__ . '/../src/Config/Database.php';

use HomelyStores\Config\Database;

// Get database connection from singleton
$conn = Database::getInstance()->getConnection();
?>