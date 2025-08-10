<?php
session_start();
include 'config.php';

// Check if the user is logged in and is admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header("location: index.php");
    exit;
}

// Get statistics from database
$total_customers = 0;
$total_products = 0;
$total_orders = 0;
$total_revenue = 0;

// 1. Total customers
$sql_customers = "SELECT COUNT(id) AS total_customers FROM users WHERE role = 'customer'";
$result_customers = $conn->query($sql_customers);
if ($result_customers && $result_customers->num_rows > 0) {
    $row_customers = $result_customers->fetch_assoc();
    $total_customers = $row_customers['total_customers'];
}

// 2. Total products
$sql_products = "SELECT COUNT(id) AS total_products FROM products";
$result_products = $conn->query($sql_products);
if ($result_products && $result_products->num_rows > 0) {
    $row_products = $result_products->fetch_assoc();
    $total_products = $row_products['total_products'];
}

// 3. Total orders
$sql_orders = "SELECT COUNT(id) AS total_orders FROM orders";
$result_orders = $conn->query($sql_orders);
if ($result_orders && $result_orders->num_rows > 0) {
    $row_orders = $result_orders->fetch_assoc();
    $total_orders = $row_orders['total_orders'];
}

// 4. Total revenue
$sql_revenue = "SELECT SUM(oi.quantity * oi.price) AS total_revenue 
                FROM orders o JOIN order_items oi ON o.id = oi.order_id
                WHERE o.status = 'completed'";
$result_revenue = $conn->query($sql_revenue);
if ($result_revenue && $result_revenue->num_rows > 0) {
    $row_revenue = $result_revenue->fetch_assoc();
    $total_revenue = $row_revenue['total_revenue'] ? $row_revenue['total_revenue'] : 0;
}

// Price format function
function format_price($price) {
    return '$' . number_format($price, 2, '.', ',');
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Dashboard</title>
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

        /* Sidebar */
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

        /* Main Content */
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
        }

        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background-color: var(--card-background);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .stat-card .icon {
            font-size: 40px;
            color: #fff;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .stat-card .icon.users { background-color: #3498db; }
        .stat-card .icon.products { background-color: #2ecc71; }
        .stat-card .icon.orders { background-color: #f39c12; }
        .stat-card .icon.revenue { background-color: #e74c3c; }

        .stat-card .info h3 {
            margin: 0;
            font-size: 28px;
            color: var(--secondary-color);
        }

        .stat-card .info p {
            margin: 5px 0 0;
            color: #777;
            font-size: 16px;
        }

        @media (max-width: 768px) {
            body {
                display: block;
            }
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            .main-content {
                padding: 20px;
            }
            .dashboard-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="admin_dashboard.php" class="admin-logo">Admin Panel</a>
    <ul>
        <li><a href="admin_dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="admin_customer_management.php"><i class="fas fa-users"></i> Customer Management</a></li>
        <li><a href="admin_product_management.php"><i class="fas fa-box-open"></i> Product Management</a></li>
        <li><a href="admin_order_management.php"><i class="fas fa-shopping-basket"></i> Order Management</a></li>
        <li><a href="admin_sales_statistics.php"><i class="fas fa-chart-line"></i> Sales Statistics</a></li>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 20px 0;">
        <li><a href="index.php"><i class="fas fa-home"></i> Back to Home</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h1>Dashboard</h1>

    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="icon users"><i class="fas fa-users"></i></div>
            <div class="info">
                <h3><?php echo $total_customers; ?></h3>
                <p>Total Customers</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="icon products"><i class="fas fa-box"></i></div>
            <div class="info">
                <h3><?php echo $total_products; ?></h3>
                <p>Total Products</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="icon orders"><i class="fas fa-file-invoice"></i></div>
            <div class="info">
                <h3><?php echo $total_orders; ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="icon revenue"><i class="fas fa-dollar-sign"></i></div>
            <div class="info">
                <h3><?php echo format_price($total_revenue); ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>

</div>

</body>
</html>