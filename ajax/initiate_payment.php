<?php
// Disable all error output to prevent JSON corruption
error_reporting(0);
ini_set('display_errors', 0);

session_start();
require_once '../includes/config.php';
require_once '../includes/razorpay-config.php';
require_once '../vendor/autoload.php';

use Razorpay\Api\Api;

// Start output buffering to catch any stray output
ob_start();

try {
    // Clear any output that might have occurred
    ob_clean();
    
    header('Content-Type: application/json');
    
    if (!isset($_SESSION['user_id']) || !isset($_POST['order_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
        exit;
    }
    
    $order_id = intval($_POST['order_id']);
    $user_id = intval($_SESSION['user_id']);
    
    // Check if order exists and is approved
    $query = "SELECT * FROM orders WHERE id = ? AND user_id = ? AND (status = 'accepted' OR status = 'payment_pending')";
    $stmt = mysqli_prepare($conn, $query);
    
    if (!$stmt) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit;
    }
    
    mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (!$order = mysqli_fetch_assoc($result)) {
        echo json_encode(['success' => false, 'message' => 'Order not found or not approved for payment']);
        exit;
    }
    
    // Update status to payment_pending if it's accepted
    if ($order['status'] === 'accepted') {
        $update_query = "UPDATE orders SET status = 'payment_pending' WHERE id = ?";
        $update_stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($update_stmt, "i", $order_id);
        mysqli_stmt_execute($update_stmt);
    }
    
    // Initialize Razorpay
    $api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);
    
    // Amount should be in paise
    $amount_in_paise = intval($order['total_price'] * 100);
    
    $razorpay_order = $api->order->create([
        'amount' => $amount_in_paise,
        'currency' => 'INR',
        'receipt' => 'order_' . $order_id,
        'payment_capture' => 1
    ]);
    
    // Update order with Razorpay order ID
    $query = "UPDATE orders SET razorpay_order_id = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "si", $razorpay_order->id, $order_id);
    mysqli_stmt_execute($stmt);
    
    echo json_encode([
        'success' => true,
        'order_id' => $razorpay_order->id,
        'amount' => $amount_in_paise,
        'currency' => 'INR'
    ]);
    
} catch (Exception $e) {
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

ob_end_flush();
?>