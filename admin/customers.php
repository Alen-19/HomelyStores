<?php
require_once 'auth_check.php';

// Get customers with their order counts
$query = "SELECT u.*, 
          COUNT(DISTINCT o.id) as total_orders,
          COUNT(DISTINCT w.id) as total_wishlist,
          MAX(o.created_at) as last_order_date
          FROM users u
          LEFT JOIN orders o ON u.id = o.user_id
          LEFT JOIN wishlist w ON u.id = w.user_id
          WHERE u.role = 'customer'
          GROUP BY u.id
          ORDER BY u.created_at DESC";

$customers = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - HomelyStores</title>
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
                <a href="orders.php">
                    <i class="fas fa-shopping-bag"></i> Orders
                </a>
                <a href="customers.php" class="active">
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
                <h1>Customer Management</h1>
            </header>

            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Total Orders</th>
                        <th>Wishlist Items</th>
                        <th>Last Order</th>
                        <th>Joined Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($customer = mysqli_fetch_assoc($customers)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($customer['username']); ?></td>
                            <td><?php echo htmlspecialchars($customer['email']); ?></td>
                            <td><?php echo $customer['total_orders']; ?></td>
                            <td><?php echo $customer['total_wishlist']; ?></td>
                            <td>
                                <?php 
                                echo $customer['last_order_date'] 
                                    ? date('M j, Y', strtotime($customer['last_order_date']))
                                    : 'No orders';
                                ?>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($customer['created_at'])); ?></td>
                            <td>
                                <a href="customer_orders.php?id=<?php echo $customer['id']; ?>" class="btn btn-small">
                                    View Orders
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>