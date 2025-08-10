<?php
session_start();
include 'config.php';

// Check admin privileges
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header("location: index.php");
    exit;
}

// Function to format price
function format_price($price) {
    if (is_null($price)) {
        return '0đ';
    }
    return number_format($price, 0, ',', '.') . 'đ';
}

// ----------------------------------------------------------------------
// 1. Monthly sales statistics
// ----------------------------------------------------------------------
$sales_by_month = [];
$sql_monthly_sales = "SELECT
                        YEAR(o.created_at) AS year,
                        MONTH(o.created_at) AS month,
                        SUM(oi.quantity * oi.price) AS total_monthly_revenue
                      FROM orders o
                      JOIN order_items oi ON o.id = oi.order_id
                      WHERE o.status = 'completed'
                      GROUP BY year, month
                      ORDER BY year DESC, month DESC";
$result_monthly_sales = $conn->query($sql_monthly_sales);

if ($result_monthly_sales && $result_monthly_sales->num_rows > 0) {
    while($row = $result_monthly_sales->fetch_assoc()) {
        $sales_by_month[] = $row;
    }
}

// ----------------------------------------------------------------------
// 2. Sales statistics by product category
// ----------------------------------------------------------------------
$sales_by_category = [];
$sql_category_sales = "SELECT
                        c.name AS category_name,
                        SUM(oi.quantity * oi.price) AS total_category_revenue
                       FROM order_items oi
                       JOIN products p ON oi.product_id = p.id
                       JOIN categories c ON p.category_id = c.id
                       JOIN orders o ON oi.order_id = o.id
                       WHERE o.status = 'completed'
                       GROUP BY c.name
                       ORDER BY total_category_revenue DESC";
$result_category_sales = $conn->query($sql_category_sales);

if ($result_category_sales && $result_category_sales->num_rows > 0) {
    while($row = $result_category_sales->fetch_assoc()) {
        $sales_by_category[] = $row;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Sales Statistics</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #d10000;
            --secondary-color: #333;
            --background-color: #f4f6f8;
            --card-background: #fff;
            --text-color: #444;
            --border-color: #e0e0e0;
            --sidebar-width: 250px;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            background-color: var(--background-color);
            color: var(--text-color);
            display: flex;
            min-height: 100vh;
        }

        /* --- Sidebar --- */
        .sidebar {
            width: var(--sidebar-width);
            background-color: #2c3e50;
            color: #ecf0f1;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar .admin-logo {
            font-weight: bold;
            font-size: 28px;
            color: #ecf0f1;
            text-align: center;
            margin-bottom: 30px;
            text-decoration: none;
            display: block;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            margin-bottom: 10px;
        }

        .sidebar ul li a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 15px;
            color: #ecf0f1;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.2s, color 0.2s;
        }

        .sidebar ul li a i {
            font-size: 18px;
            color: #ecf0f1;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: #34495e;
            color: #fff;
        }
        .sidebar ul li a:hover i,
        .sidebar ul li a.active i {
            color: #fff;
        }

        /* --- Main Content --- */
        .main-content {
            flex-grow: 1;
            padding: 30px;
            background-color: var(--background-color);
        }

        .main-content h1 {
            color: var(--secondary-color);
            margin-bottom: 30px;
            border-bottom: 2px solid var(--primary-color);
            padding-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stats-card-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .stats-card {
            background-color: var(--card-background);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .stats-card h2 {
            margin-top: 0;
            font-size: 1.2rem;
            color: var(--secondary-color);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 10px;
        }

        .stats-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .stats-table th, .stats-table td {
            padding: 10px;
            border-bottom: 1px solid var(--border-color);
        }

        .stats-table th {
            font-weight: bold;
        }

        .stats-table td:last-child {
            font-weight: bold;
            color: var(--primary-color);
            text-align: right;
        }
        .stats-table tr:last-child td {
            border-bottom: none;
        }

        .empty-message {
            text-align: center;
            padding: 20px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="admin_dashboard.php" class="admin-logo">Admin Panel</a>
    <ul>
        <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="admin_customer_management.php"><i class="fas fa-users"></i> Customer Management</a></li>
        <li><a href="admin_product_management.php"><i class="fas fa-box-open"></i> Product Management</a></li>
        <li><a href="admin_order_management.php"><i class="fas fa-shopping-basket"></i> Order Management</a></li>
        <li><a href="admin_sales_statistics.php" class="active"><i class="fas fa-chart-line"></i> Sales Statistics</a></li>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 20px 0;">
        <li><a href="index.php"><i class="fas fa-home"></i> Back to Homepage</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h1>Sales Statistics</h1>
    
    <div class="stats-card-list">
        <div class="stats-card">
            <h2>Monthly Revenue</h2>
            <?php if (!empty($sales_by_month)): ?>
                <table class="stats-table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sales_by_month as $row): ?>
                        <tr>
                            <td>Month <?php echo htmlspecialchars($row['month']) . '/' . htmlspecialchars($row['year']); ?></td>
                            <td><?php echo format_price($row['total_monthly_revenue']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-message">
                    <p>No monthly sales data available.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="stats-card">
            <h2>Revenue by Category</h2>
            <?php if (!empty($sales_by_category)): ?>
                <table class="stats-table">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sales_by_category as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                            <td><?php echo format_price($row['total_category_revenue']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-message">
                    <p>No revenue data by category available.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>