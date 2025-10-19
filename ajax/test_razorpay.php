<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once '../includes/config.php';
require_once '../includes/razorpay-config.php';

echo "Config loaded successfully\n";
echo "RAZORPAY_KEY_ID: " . RAZORPAY_KEY_ID . "\n";
echo "RAZORPAY_KEY_SECRET: " . (defined('RAZORPAY_KEY_SECRET') ? 'Defined' : 'Not defined') . "\n";

require_once '../vendor/autoload.php';
echo "Autoload loaded successfully\n";

use Razorpay\Api\Api;
echo "Razorpay API class imported\n";

try {
    $api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
    echo "Razorpay API initialized successfully\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>