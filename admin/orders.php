<?php
require_once 'auth_check.php';

$success_message = '';
$error_message = '';

// Handle order status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $stmt = mysqli_prepare($conn, "UPDATE orders SET status = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $status, $order_id);

    if (mysqli_stmt_execute($stmt)) {
        $success_message = "Order status updated successfully";
    } else {
        $error_message = "Error updating order status";
    }
}

// Get orders with customer and product details
$query = "SELECT o.*, 
          u.username as customer_name, 
          p.name as product_name, 
          p.price as price_per_kg
          FROM orders o
          JOIN users u ON o.user_id = u.id
          JOIN products p ON o.product_id = p.id
          ORDER BY o.created_at DESC";

$orders = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - HomelyStores</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="admin-container">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <h2>Admin Panel</h2>
            </div>
            <nav class="admin-nav">
                <a href="dashboard.php">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="products.php">
                    <i class="fas fa-cookie"></i> Products
                </a>
                <a href="categories.php">
                    <i class="fas fa-tags"></i> Categories
                </a>
                <a href="orders.php" class="active">
                    <i class="fas fa-shopping-bag"></i> Orders
                </a>
                <a href="customers.php">
                    <i class="fas fa-users"></i> Customers
                </a>
                <a href="revenue.php">
                    <i class="fas fa-chart-line"></i> Revenue
                </a>
                <a href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Manage Orders</h1>
            </header>

            <?php if ($success_message): ?>
                <div class="message message-success">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="message message-error">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Order Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                            <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                            <td><?php echo $order['quantity_kg']; ?> kg</td>
                            <td>₹<?php echo number_format($order['total_price'], 2); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo $order['status']; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></td>
                            <td>
                                <?php if ($order['status'] === 'pending'): ?>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <input type="hidden" name="status" value="accepted">
                                        <button type="submit" class="btn btn-small btn-success">Accept</button>
                                    </form>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="btn btn-small btn-danger">Reject</button>
                                    </form>
                                <?php elseif ($order['status'] === 'accepted' || $order['status'] === 'payment_pending'): ?>
                                    <span class="text-info">Waiting for payment</span>
                                <?php elseif ($order['status'] === 'paid'): ?>
                                    <form method="POST" style="display: inline-block;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="btn btn-small btn-primary">Mark as Delivered</button>
                                    </form>
                                    <br>
                                    <?php if ($order['payment_id']): ?>
                                        <small>Payment ID: <?php echo htmlspecialchars($order['payment_id']); ?></small><br>
                                    <?php endif; ?>
                                    <a href="../generate_invoice.php?order_id=<?php echo $order['id']; ?>&admin=1" 
                                       class="btn btn-small" 
                                       target="_blank"
                                       style="margin-top: 5px;">
                                        <i class="fas fa-file-pdf"></i> Invoice
                                    </a>
                                <?php elseif ($order['status'] === 'completed'): ?>
                                    <span class="text-success">✓ Delivered</span><br>
                                    <a href="../generate_invoice.php?order_id=<?php echo $order['id']; ?>&admin=1" 
                                       class="btn btn-small" 
                                       target="_blank"
                                       style="margin-top: 5px;">
                                        <i class="fas fa-file-pdf"></i> Invoice
                                    </a>
                                <?php elseif ($order['status'] === 'rejected'): ?>
                                    <span class="text-danger">✗ Rejected</span>
                                <?php else: ?>
                                    No actions available
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>