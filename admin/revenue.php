<?php
require_once 'auth_check.php';
require_once '../src/Config/Database.php';

use HomelyStores\Config\Database;

$db = Database::getInstance()->getConnection();

// Get date filter parameters
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01'); // First day of current month
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d'); // Today

// Get total revenue
$revenue_query = "SELECT 
    COUNT(*) as total_orders,
    SUM(total_price) as total_revenue,
    AVG(total_price) as average_order_value
    FROM orders 
    WHERE status IN ('completed', 'accepted') 
    AND DATE(created_at) BETWEEN ? AND ?";
$stmt = $db->prepare($revenue_query);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$revenue_stats = $stmt->get_result()->fetch_assoc();

// Get revenue by status
$status_query = "SELECT 
    status,
    COUNT(*) as count,
    SUM(total_price) as revenue
    FROM orders 
    WHERE DATE(created_at) BETWEEN ? AND ?
    GROUP BY status";
$stmt = $db->prepare($status_query);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$status_breakdown = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get daily revenue for chart
$daily_query = "SELECT 
    DATE(created_at) as date,
    COUNT(*) as orders,
    SUM(total_price) as revenue
    FROM orders 
    WHERE status IN ('completed', 'accepted')
    AND DATE(created_at) BETWEEN ? AND ?
    GROUP BY DATE(created_at)
    ORDER BY date ASC";
$stmt = $db->prepare($daily_query);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$daily_revenue = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get top products by revenue
$products_query = "SELECT 
    p.name,
    p.price,
    COUNT(o.id) as orders,
    SUM(o.quantity_kg) as total_quantity,
    SUM(o.total_price) as revenue
    FROM orders o
    JOIN products p ON o.product_id = p.id
    WHERE o.status IN ('completed', 'accepted')
    AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY o.product_id
    ORDER BY revenue DESC
    LIMIT 10";
$stmt = $db->prepare($products_query);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$top_products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get top customers by revenue
$customers_query = "SELECT 
    u.username,
    u.email,
    COUNT(o.id) as total_orders,
    SUM(o.total_price) as total_spent
    FROM orders o
    JOIN users u ON o.user_id = u.id
    WHERE o.status IN ('completed', 'accepted')
    AND DATE(o.created_at) BETWEEN ? AND ?
    GROUP BY o.user_id
    ORDER BY total_spent DESC
    LIMIT 10";
$stmt = $db->prepare($customers_query);
$stmt->bind_param('ss', $start_date, $end_date);
$stmt->execute();
$top_customers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get monthly comparison (last 6 months)
$monthly_query = "SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as month,
    COUNT(*) as orders,
    SUM(total_price) as revenue
    FROM orders 
    WHERE status IN ('completed', 'accepted')
    AND created_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
    GROUP BY DATE_FORMAT(created_at, '%Y-%m')
    ORDER BY month ASC";
$stmt = $db->prepare($monthly_query);
$stmt->execute();
$monthly_revenue = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revenue Analytics - HomelyStores Admin</title>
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
                <a href="customers.php">
                    <i class="fas fa-users"></i> Customers
                </a>
                <a href="revenue.php" class="active">
                    <i class="fas fa-chart-line"></i> Revenue
                </a>
                <a href="../logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
        </aside>

        <main class="admin-main">
            <header class="admin-header">
                <h1>Revenue Analytics</h1>
                <div class="admin-user">
                    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                </div>
            </header>

    <!-- Date Filter -->
    <div class="filter-section">
        <form method="GET" class="date-filter-form">
            <div class="form-group">
                <label for="start_date">Start Date:</label>
                <input type="date" id="start_date" name="start_date" value="<?php echo $start_date; ?>" required>
            </div>
            <div class="form-group">
                <label for="end_date">End Date:</label>
                <input type="date" id="end_date" name="end_date" value="<?php echo $end_date; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="revenue.php" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <!-- Revenue Summary Cards -->
    <div class="stats-grid">
        <div class="stat-card revenue">
            <div class="stat-icon">
                <i class="fas fa-rupee-sign"></i>
            </div>
            <div class="stat-info">
                <h3>Total Revenue</h3>
                <p class="stat-value">₹<?php echo number_format($revenue_stats['total_revenue'] ?? 0, 2); ?></p>
                <span class="stat-label">Completed & Accepted Orders</span>
            </div>
        </div>

        <div class="stat-card orders">
            <div class="stat-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3>Total Orders</h3>
                <p class="stat-value"><?php echo $revenue_stats['total_orders'] ?? 0; ?></p>
                <span class="stat-label">Completed & Accepted</span>
            </div>
        </div>

        <div class="stat-card average">
            <div class="stat-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <div class="stat-info">
                <h3>Average Order Value</h3>
                <p class="stat-value">₹<?php echo number_format($revenue_stats['average_order_value'] ?? 0, 2); ?></p>
                <span class="stat-label">Per Order</span>
            </div>
        </div>

        <div class="stat-card period">
            <div class="stat-icon">
                <i class="fas fa-calendar"></i>
            </div>
            <div class="stat-info">
                <h3>Date Range</h3>
                <p class="stat-value"><?php echo count($daily_revenue); ?> days</p>
                <span class="stat-label"><?php echo date('M d', strtotime($start_date)); ?> - <?php echo date('M d, Y', strtotime($end_date)); ?></span>
            </div>
        </div>
    </div>

    <!-- Revenue by Status -->
    <div class="revenue-section">
        <h2>Orders Breakdown by Status</h2>
        <p style="color: #666; margin-bottom: 1rem;">Note: Total Revenue above only includes Completed & Accepted orders. This table shows all order statuses for reference.</p>
        <div class="status-table">
            <table>
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Orders</th>
                        <th>Order Value</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_all = array_sum(array_column($status_breakdown, 'revenue'));
                    foreach ($status_breakdown as $status): 
                        $percentage = $total_all > 0 ? ($status['revenue'] / $total_all) * 100 : 0;
                    ?>
                        <tr>
                            <td><span class="status-badge status-<?php echo $status['status']; ?>"><?php echo ucfirst($status['status']); ?></span></td>
                            <td><?php echo $status['count']; ?></td>
                            <td>₹<?php echo number_format($status['revenue'], 2); ?></td>
                            <td>
                                <div class="percentage-bar">
                                    <div class="percentage-fill" style="width: <?php echo $percentage; ?>%"></div>
                                    <span><?php echo number_format($percentage, 1); ?>%</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Daily Revenue Chart -->
    <div class="revenue-section">
        <h2>Daily Revenue Trend</h2>
        <div class="chart-container">
            <canvas id="dailyRevenueChart"></canvas>
        </div>
    </div>

    <!-- Monthly Revenue Chart -->
    <div class="revenue-section">
        <h2>Monthly Revenue (Last 6 Months)</h2>
        <div class="chart-container">
            <canvas id="monthlyRevenueChart"></canvas>
        </div>
    </div>

    <!-- Top Products -->
    <div class="revenue-section">
        <h2>Top 10 Products by Revenue</h2>
        <div class="products-table">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Price/kg</th>
                        <th>Orders</th>
                        <th>Quantity Sold</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($top_products as $index => $product): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>₹<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo $product['orders']; ?></td>
                            <td><?php echo $product['total_quantity']; ?> kg</td>
                            <td class="revenue-cell">₹<?php echo number_format($product['revenue'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Customers -->
    <div class="revenue-section">
        <h2>Top 10 Customers by Spending</h2>
        <div class="customers-table">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Total Orders</th>
                        <th>Total Spent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($top_customers as $index => $customer): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo htmlspecialchars($customer['username']); ?></td>
                            <td><?php echo htmlspecialchars($customer['email']); ?></td>
                            <td><?php echo $customer['total_orders']; ?></td>
                            <td class="revenue-cell">₹<?php echo number_format($customer['total_spent'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.filter-section {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    margin-bottom: 2rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.date-filter-form {
    display: flex;
    gap: 1rem;
    align-items: flex-end;
    flex-wrap: wrap;
}

.date-filter-form .form-group {
    flex: 1;
    min-width: 200px;
}

.date-filter-form label {
    display: block;
    margin-bottom: 0.5rem;
    color: var(--text-color);
    font-weight: 600;
}

.date-filter-form input[type="date"] {
    width: 100%;
    padding: 0.6rem;
    border: 2px solid var(--border-color);
    border-radius: 6px;
    font-size: 1rem;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: white;
    padding: 1.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    display: flex;
    gap: 1rem;
    align-items: center;
    border-left: 4px solid var(--primary-color);
}

.stat-card.revenue {
    border-left-color: #28a745;
}

.stat-card.orders {
    border-left-color: #007bff;
}

.stat-card.average {
    border-left-color: #ffc107;
}

.stat-card.period {
    border-left-color: #6c757d;
}

.stat-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    font-size: 1.5rem;
}

.stat-card.revenue .stat-icon {
    background: linear-gradient(135deg, #28a745, #20c997);
}

.stat-card.orders .stat-icon {
    background: linear-gradient(135deg, #007bff, #0056b3);
}

.stat-card.average .stat-icon {
    background: linear-gradient(135deg, #ffc107, #ff9800);
}

.stat-card.period .stat-icon {
    background: linear-gradient(135deg, #6c757d, #495057);
}

.stat-info h3 {
    font-size: 0.9rem;
    color: #666;
    margin-bottom: 0.3rem;
}

.stat-value {
    font-size: 1.8rem;
    font-weight: bold;
    color: var(--primary-color);
    margin-bottom: 0.3rem;
}

.stat-label {
    font-size: 0.8rem;
    color: #999;
}

.revenue-section {
    background: white;
    padding: 2rem;
    border-radius: 8px;
    margin-bottom: 2rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.revenue-section h2 {
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
}

.status-table table,
.products-table table,
.customers-table table {
    width: 100%;
    border-collapse: collapse;
}

.status-table th,
.products-table th,
.customers-table th {
    background: var(--primary-color);
    color: white;
    padding: 1rem;
    text-align: left;
    font-weight: 600;
}

.status-table td,
.products-table td,
.customers-table td {
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
}

.status-table tr:hover,
.products-table tr:hover,
.customers-table tr:hover {
    background: #f8f9fa;
}

.revenue-cell {
    font-weight: bold;
    color: #28a745;
}

.percentage-bar {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.percentage-fill {
    height: 20px;
    background: linear-gradient(90deg, #28a745, #20c997);
    border-radius: 10px;
    transition: width 0.3s;
}

.percentage-bar span {
    font-weight: 600;
    min-width: 50px;
}

.status-badge {
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    display: inline-block;
}

.status-badge.status-pending {
    background: #ffc107;
    color: #000;
}

.status-badge.status-accepted {
    background: #28a745;
    color: white;
}

.status-badge.status-completed {
    background: #007bff;
    color: white;
}

.status-badge.status-rejected {
    background: #dc3545;
    color: white;
}

.chart-container {
    position: relative;
    height: 400px;
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .date-filter-form {
        flex-direction: column;
    }
    
    .date-filter-form .form-group {
        width: 100%;
    }
}
</style>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Daily Revenue Chart
const dailyCtx = document.getElementById('dailyRevenueChart').getContext('2d');
const dailyRevenueChart = new Chart(dailyCtx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode(array_column($daily_revenue, 'date')); ?>,
        datasets: [{
            label: 'Daily Revenue (₹)',
            data: <?php echo json_encode(array_column($daily_revenue, 'revenue')); ?>,
            borderColor: 'rgb(92, 51, 23)',
            backgroundColor: 'rgba(92, 51, 23, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₹' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Monthly Revenue Chart
const monthlyCtx = document.getElementById('monthlyRevenueChart').getContext('2d');
const monthlyRevenueChart = new Chart(monthlyCtx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_column($monthly_revenue, 'month')); ?>,
        datasets: [{
            label: 'Monthly Revenue (₹)',
            data: <?php echo json_encode(array_column($monthly_revenue, 'revenue')); ?>,
            backgroundColor: 'rgba(92, 51, 23, 0.8)',
            borderColor: 'rgb(92, 51, 23)',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top'
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₹' + value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>

        </main>
    </div>
</body>
</html>
