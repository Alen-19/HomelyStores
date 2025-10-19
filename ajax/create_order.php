<?php
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || !isset($_POST['product_id']) || !isset($_POST['quantity_kg'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$product_id = $_POST['product_id'];
$quantity_kg = $_POST['quantity_kg'];
$user_id = $_SESSION['user_id'];

// Get product details and calculate total price
$query = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$product = mysqli_fetch_assoc($result)) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

$total_price = $product['price'] * $quantity_kg;

// Create order record with pending status
$query = "INSERT INTO orders (user_id, product_id, quantity_kg, total_price, status) VALUES (?, ?, ?, ?, 'pending')";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "iidd", $user_id, $product_id, $quantity_kg, $total_price);

if (!mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => false, 'message' => 'Error creating order']);
    exit;
}

$order_id = mysqli_insert_id($conn);

// Redirect to orders page
echo json_encode([
    'success' => true,
    'message' => 'Order placed successfully. Please wait for admin approval.',
    'order_id' => $order_id,
    'redirect' => '/HomelyStores/orders.php'
]);
?>