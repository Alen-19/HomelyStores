<?php
session_start();
require_once 'includes/config.php';
require_once 'vendor/autoload.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die('Unauthorized access');
}

// Get order ID
if (!isset($_GET['order_id'])) {
    die('Order ID not provided');
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];
$is_admin = isset($_GET['admin']) && $_SESSION['role'] === 'admin';

// Get order details
$query = "SELECT o.*, 
          u.username, u.email,
          p.name as product_name, p.price
          FROM orders o
          JOIN users u ON o.user_id = u.id
          JOIN products p ON o.product_id = p.id
          WHERE o.id = ? AND (o.user_id = ? OR ?) AND (o.status = 'paid' OR o.status = 'completed')";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "iii", $order_id, $user_id, $is_admin);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$order = mysqli_fetch_assoc($result)) {
    die('Order not found or not paid');
}

// Create new PDF document
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('HomelyStores');
$pdf->SetAuthor('HomelyStores');
$pdf->SetTitle('Invoice #' . $order_id);
$pdf->SetSubject('Order Invoice');

// Remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// Add a page
$pdf->AddPage();

// Set font to support Unicode characters including rupee symbol
$pdf->SetFont('dejavusans', '', 10);

// Company Logo and Header
$pdf->SetFont('dejavusans', 'B', 24);
$pdf->SetTextColor(139, 69, 19); // Brown color
$pdf->Cell(0, 15, 'HomelyStores', 0, 1, 'C');

$pdf->SetFont('dejavusans', '', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->Cell(0, 5, 'Fresh Baked Goodness', 0, 1, 'C');
$pdf->Ln(10);

// Invoice Header
$pdf->SetFont('dejavusans', 'B', 16);
$pdf->Cell(0, 10, 'INVOICE', 0, 1, 'C');
$pdf->Ln(5);

// Invoice Details
$pdf->SetFont('dejavusans', '', 10);

// Left side - Customer details
$pdf->SetXY(15, $pdf->GetY());
$pdf->SetFont('dejavusans', 'B', 11);
$pdf->Cell(0, 6, 'Bill To:', 0, 1);
$pdf->SetFont('dejavusans', '', 10);
$pdf->Cell(0, 5, htmlspecialchars($order['username']), 0, 1);
$pdf->Cell(0, 5, htmlspecialchars($order['email']), 0, 1);

// Right side - Invoice details
$pdf->SetXY(120, $pdf->GetY() - 21);
$pdf->SetFont('dejavusans', 'B', 10);
$pdf->Cell(40, 5, 'Invoice Number:', 0, 0);
$pdf->SetFont('dejavusans', '', 10);
$pdf->Cell(0, 5, '#INV-' . str_pad($order_id, 6, '0', STR_PAD_LEFT), 0, 1);

$pdf->SetX(120);
$pdf->SetFont('dejavusans', 'B', 10);
$pdf->Cell(40, 5, 'Order ID:', 0, 0);
$pdf->SetFont('dejavusans', '', 10);
$pdf->Cell(0, 5, '#' . $order_id, 0, 1);

$pdf->SetX(120);
$pdf->SetFont('dejavusans', 'B', 10);
$pdf->Cell(40, 5, 'Date:', 0, 0);
$pdf->SetFont('dejavusans', '', 10);
$pdf->Cell(0, 5, date('F j, Y', strtotime($order['created_at'])), 0, 1);

$pdf->SetX(120);
$pdf->SetFont('dejavusans', 'B', 10);
$pdf->Cell(40, 5, 'Payment ID:', 0, 0);
$pdf->SetFont('dejavusans', '', 10);
$pdf->Cell(0, 5, htmlspecialchars($order['payment_id']), 0, 1);

$pdf->Ln(10);

// Table Header
$pdf->SetFillColor(139, 69, 19); // Brown
$pdf->SetTextColor(255, 255, 255); // White
$pdf->SetFont('dejavusans', 'B', 10);

$pdf->Cell(80, 8, 'Product', 1, 0, 'L', true);
$pdf->Cell(30, 8, 'Quantity', 1, 0, 'C', true);
$pdf->Cell(40, 8, 'Price/kg', 1, 0, 'R', true);
$pdf->Cell(40, 8, 'Total', 1, 1, 'R', true);

// Table Body
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFont('dejavusans', '', 10);
$pdf->SetFillColor(240, 240, 240);

$pdf->Cell(80, 8, htmlspecialchars($order['product_name']), 1, 0, 'L');
$pdf->Cell(30, 8, $order['quantity_kg'] . ' kg', 1, 0, 'C');
$pdf->Cell(40, 8, '₹' . number_format($order['price'], 2), 1, 0, 'R');
$pdf->Cell(40, 8, '₹' . number_format($order['total_price'], 2), 1, 1, 'R');

// Totals
$pdf->Ln(5);
$pdf->SetFont('dejavusans', 'B', 11);
$pdf->Cell(150, 8, 'Subtotal:', 0, 0, 'R');
$pdf->Cell(40, 8, '₹' . number_format($order['total_price'], 2), 0, 1, 'R');

$pdf->SetFont('dejavusans', 'B', 12);
$pdf->Cell(150, 10, 'Total Amount:', 0, 0, 'R');
$pdf->SetTextColor(139, 69, 19);
$pdf->Cell(40, 10, '₹' . number_format($order['total_price'], 2), 0, 1, 'R');

// Footer
$pdf->SetY(-40);
$pdf->SetFont('dejavusans', 'I', 9);
$pdf->SetTextColor(128, 128, 128);
$pdf->Cell(0, 5, 'Thank you for shopping with HomelyStores!', 0, 1, 'C');
$pdf->Cell(0, 5, 'For any queries, contact us at: support@homelystores.com', 0, 1, 'C');

// Output PDF
$pdf->Output('Invoice_' . $order_id . '.pdf', 'D');
?>