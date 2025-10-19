<?php
require_once 'auth_check.php';

// Get order ID from URL
if (!isset($_GET['id'])) {
    header('Location: orders.php');
    exit;
}

$order_id = intval($_GET['id']);

// Fetch order details with customer and product information
$query = "SELECT o.*, 
          u.username, u.email, u.created_at as user_joined,
          p.name as product_name, p.price, p.description as product_description,
          c.name as category_name
          FROM orders o
          JOIN users u ON o.user_id = u.id
          JOIN products p ON o.product_id = p.id
          LEFT JOIN categories c ON p.category_id = c.id
          WHERE o.id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$order = mysqli_fetch_assoc($result)) {
    header('Location: orders.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details #<?php echo $order_id; ?> - Admin</title>
    <link rel="stylesheet" href="/HomelyStores/assets/css/admin.css">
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
                <a href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>
        
        <main class="admin-main">
            <div class="admin-header">
                <h1><i class="fas fa-receipt"></i> Order Details #<?php echo $order_id; ?></h1>
                <div class="header-actions">
                    <a href="orders.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Orders
                    </a>
                    <?php if ($order['status'] === 'paid' || $order['status'] === 'completed'): ?>
                        <a href="/HomelyStores/generate_invoice.php?order_id=<?php echo $order_id; ?>&admin=1" 
                           class="btn btn-primary" 
                           target="_blank">
                            <i class="fas fa-file-pdf"></i> Download Invoice
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="order-details-container">
                <!-- Order Status Card -->
                <div class="detail-card">
                    <h2><i class="fas fa-info-circle"></i> Order Information</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="label">Order ID:</span>
                            <span class="value">#<?php echo $order['id']; ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Order Date:</span>
                            <span class="value"><?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Status:</span>
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="label">Total Amount:</span>
                            <span class="value amount">₹<?php echo number_format($order['total_price'], 2); ?></span>
                        </div>
                        <?php if ($order['payment_id']): ?>
                        <div class="info-item">
                            <span class="label">Payment ID:</span>
                            <span class="value"><?php echo htmlspecialchars($order['payment_id']); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if ($order['razorpay_order_id']): ?>
                        <div class="info-item">
                            <span class="label">Razorpay Order ID:</span>
                            <span class="value"><?php echo htmlspecialchars($order['razorpay_order_id']); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Customer Information Card -->
                <div class="detail-card">
                    <h2><i class="fas fa-user"></i> Customer Information</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="label">Customer Name:</span>
                            <span class="value"><?php echo htmlspecialchars($order['username']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Email:</span>
                            <span class="value"><?php echo htmlspecialchars($order['email']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Customer Since:</span>
                            <span class="value"><?php echo date('F j, Y', strtotime($order['user_joined'])); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Product Information Card -->
                <div class="detail-card">
                    <h2><i class="fas fa-box"></i> Product Details</h2>
                    <div class="product-details">
                        <div class="info-item">
                            <span class="label">Product Name:</span>
                            <span class="value"><?php echo htmlspecialchars($order['product_name']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Category:</span>
                            <span class="value"><?php echo htmlspecialchars($order['category_name']); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Price per kg:</span>
                            <span class="value">₹<?php echo number_format($order['price'], 2); ?></span>
                        </div>
                        <div class="info-item">
                            <span class="label">Quantity:</span>
                            <span class="value"><?php echo $order['quantity_kg']; ?> kg</span>
                        </div>
                        <div class="info-item total-row">
                            <span class="label">Total:</span>
                            <span class="value amount">₹<?php echo number_format($order['total_price'], 2); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Order Actions Card -->
                <div class="detail-card actions-card">
                    <h2><i class="fas fa-tasks"></i> Order Actions</h2>
                    <form id="statusForm" class="status-form">
                        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                        
                        <div class="action-buttons">
                            <?php if ($order['status'] === 'pending'): ?>
                                <button type="button" class="btn btn-success" onclick="updateStatus('accepted')">
                                    <i class="fas fa-check"></i> Accept Order
                                </button>
                                <button type="button" class="btn btn-danger" onclick="updateStatus('rejected')">
                                    <i class="fas fa-times"></i> Reject Order
                                </button>
                            <?php elseif ($order['status'] === 'accepted' || $order['status'] === 'payment_pending'): ?>
                                <div class="info-message">
                                    <i class="fas fa-clock"></i>
                                    Waiting for customer to complete payment
                                </div>
                            <?php elseif ($order['status'] === 'paid'): ?>
                                <button type="button" class="btn btn-success" onclick="updateStatus('completed')">
                                    <i class="fas fa-check-double"></i> Mark as Delivered
                                </button>
                            <?php elseif ($order['status'] === 'completed'): ?>
                                <div class="info-message success">
                                    <i class="fas fa-check-circle"></i>
                                    Order has been completed and delivered
                                </div>
                            <?php elseif ($order['status'] === 'rejected'): ?>
                                <div class="info-message error">
                                    <i class="fas fa-ban"></i>
                                    This order was rejected
                                </div>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <style>
        .order-details-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .detail-card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .detail-card h2 {
            color: #8B4513;
            margin-bottom: 1.5rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .info-item .label {
            font-weight: 600;
            color: #666;
            font-size: 0.9rem;
        }

        .info-item .value {
            font-size: 1.1rem;
            color: #333;
        }

        .info-item .value.amount {
            font-weight: 700;
            color: #8B4513;
            font-size: 1.3rem;
        }

        .product-details {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .total-row {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 2px solid #8B4513;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .info-message {
            padding: 1rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1rem;
        }

        .info-message {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }

        .info-message.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .info-message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .header-actions {
            display: flex;
            gap: 1rem;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-accepted, .status-paid {
            background: #d4edda;
            color: #155724;
        }

        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .status-completed {
            background: #d1ecf1;
            color: #0c5460;
        }

        .status-payment_pending {
            background: #ffeaa7;
            color: #856404;
        }

        @media (max-width: 768px) {
            .admin-header {
                flex-direction: column;
                gap: 1rem;
            }

            .header-actions {
                width: 100%;
                flex-direction: column;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        function updateStatus(newStatus) {
            if (!confirm('Are you sure you want to update this order status?')) {
                return;
            }

            const orderId = <?php echo $order_id; ?>;
            
            fetch('/HomelyStores/admin/update_order_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `order_id=${orderId}&status=${newStatus}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Order status updated successfully!');
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating order status');
            });
        }
    </script>
</body>
</html>
