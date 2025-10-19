<?php
session_start();
require_once '../includes/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

if (!isset($_POST['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Product ID is required']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];

// Check if product exists in wishlist
$check = mysqli_query($conn, "SELECT id FROM wishlist WHERE user_id = $user_id AND product_id = $product_id");

if (mysqli_num_rows($check) > 0) {
    // Remove from wishlist
    $query = "DELETE FROM wishlist WHERE user_id = $user_id AND product_id = $product_id";
    $message = 'Removed from wishlist';
} else {
    // Add to wishlist
    $query = "INSERT INTO wishlist (user_id, product_id) VALUES ($user_id, $product_id)";
    $message = 'Added to wishlist';
}

if (mysqli_query($conn, $query)) {
    echo json_encode(['success' => true, 'message' => $message]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating wishlist']);
}
?>