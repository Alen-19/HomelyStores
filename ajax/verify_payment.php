<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/razorpay-config.php';
require_once '../vendor/autoload.php';

use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_POST['payment_id']) || !isset($_POST['signature']) || !isset($_POST['razorpay_order_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$payment_id = $_POST['payment_id'];
$signature = $_POST['signature'];
$razorpay_order_id = $_POST['razorpay_order_id'];

// Get order details by razorpay_order_id
$query = "SELECT * FROM orders WHERE razorpay_order_id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "si", $razorpay_order_id, $_SESSION['user_id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$order = mysqli_fetch_assoc($result)) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

$order_id = $order['id'];

// Initialize Razorpay
$api = new Api(RAZORPAY_KEY_ID, RAZORPAY_KEY_SECRET);

try {
    // Verify signature
    $attributes = [
        'razorpay_payment_id' => $payment_id,
        'razorpay_order_id' => $_POST['razorpay_order_id'],
        'razorpay_signature' => $signature
    ];

    $api->utility->verifyPaymentSignature($attributes);

    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Update order with payment details
        $stmt = mysqli_prepare($conn, "UPDATE orders SET payment_id = ?, status = 'paid' WHERE id = ? AND status = 'payment_pending'");
        mysqli_stmt_bind_param($stmt, "si", $payment_id, $order_id);
        
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Error updating order');
        }
        
        // Reduce product stock
        $update_stock = "UPDATE products SET stock_kg = stock_kg - ? WHERE id = ? AND stock_kg >= ?";
        $stock_stmt = mysqli_prepare($conn, $update_stock);
        mysqli_stmt_bind_param($stock_stmt, "did", $order['quantity_kg'], $order['product_id'], $order['quantity_kg']);
        
        if (!mysqli_stmt_execute($stock_stmt)) {
            throw new Exception('Error updating stock');
        }
        
        // Check if stock was actually updated
        if (mysqli_affected_rows($conn) == 0) {
            throw new Exception('Insufficient stock available');
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        echo json_encode(['success' => true, 'message' => 'Payment verified and stock updated']);
    } catch (Exception $e) {
        // Rollback on error
        mysqli_rollback($conn);
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
} catch (SignatureVerificationError $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid payment signature'
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>