<?php
/**
 * Customer Inquiry Handler for Make.com AI Agent
 * Logs customer inquiries and AI responses
 */

header('Content-Type: application/json');
require_once '../includes/config.php';

$api_key = $_POST['api_key'] ?? $_SERVER['HTTP_X_API_KEY'] ?? '';
if ($api_key !== 'homelystores_ai_2024') {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? 'log_inquiry';

switch($action) {
    case 'log_inquiry':
        logInquiry();
        break;
    case 'get_inquiries':
        getInquiries();
        break;
    default:
        echo json_encode(['error' => 'Invalid action']);
}

/**
 * Log customer inquiry and AI response
 */
function logInquiry() {
    global $conn;
    
    $customer_email = $_POST['customer_email'] ?? '';
    $customer_name = $_POST['customer_name'] ?? '';
    $inquiry_text = $_POST['inquiry_text'] ?? '';
    $ai_response = $_POST['ai_response'] ?? '';
    $products_found = $_POST['products_found'] ?? '[]';
    $status = $_POST['status'] ?? 'answered';
    
    if (empty($customer_email) || empty($inquiry_text)) {
        echo json_encode(['error' => 'Email and inquiry text required']);
        return;
    }
    
    $sql = "INSERT INTO customer_inquiries 
            (customer_email, customer_name, inquiry_text, ai_response, products_found, status) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssss", 
        $customer_email, $customer_name, $inquiry_text, 
        $ai_response, $products_found, $status
    );
    
    if (mysqli_stmt_execute($stmt)) {
        $inquiry_id = mysqli_insert_id($conn);
        echo json_encode([
            'success' => true,
            'inquiry_id' => $inquiry_id,
            'message' => 'Inquiry logged successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to log inquiry: ' . mysqli_error($conn)
        ]);
    }
}

/**
 * Get inquiry history (for admin dashboard)
 */
function getInquiries() {
    global $conn;
    
    $limit = min((int)($_GET['limit'] ?? 50), 100);
    $status = $_GET['status'] ?? '';
    
    $sql = "SELECT * FROM customer_inquiries";
    if ($status) {
        $sql .= " WHERE status = ?";
    }
    $sql .= " ORDER BY created_at DESC LIMIT ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    if ($status) {
        mysqli_stmt_bind_param($stmt, "si", $status, $limit);
    } else {
        mysqli_stmt_bind_param($stmt, "i", $limit);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $inquiries = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $inquiries[] = $row;
    }
    
    echo json_encode([
        'success' => true,
        'count' => count($inquiries),
        'inquiries' => $inquiries
    ]);
}
?>
