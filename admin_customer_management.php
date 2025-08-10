<?php
session_start();
include 'config.php';

// Check if the user is logged in and is an admin
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header("location: index.php");
    exit;
}

// Get customer list from database
$sql = "SELECT id, full_name, email, phone_number, address, created_at FROM users WHERE role = 'customer'";
$result = $conn->query($sql);

$customers = [];
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
}
$conn->close();

// Date format function
function format_date($date_string) {
    return date('d/m/Y H:i', strtotime($date_string));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Customer Management</title>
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
        }

        .table-container {
            background-color: var(--card-background);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        table th, table td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--border-color);
        }
        
        table th {
            background-color: #f8f9fa;
            color: var(--secondary-color);
            font-weight: bold;
        }

        table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .action-btn {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
            transition: background-color 0.2s;
        }
        .delete-btn {
            background-color: #e74c3c;
        }
        .delete-btn:hover {
            background-color: #c0392b;
        }

        /* Responsive adjustments */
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
        }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="admin_dashboard.php" class="admin-logo">Admin Panel</a>
    <ul>
        <li><a href="admin_dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
        <li><a href="admin_customer_management.php" class="active"><i class="fas fa-users"></i> Customer Management</a></li>
        <li><a href="admin_product_management.php"><i class="fas fa-box-open"></i> Product Management</a></li>
        <li><a href="#"><i class="fas fa-shopping-basket"></i> Order Management</a></li>
        <li><a href="#"><i class="fas fa-chart-line"></i> Revenue Statistics</a></li>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 20px 0;">
        <li><a href="index.php"><i class="fas fa-home"></i> Back to Home</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h1>Customer Management</h1>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Address</th>
                    <th>Registration Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($customers)): ?>
                    <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($customer['id']); ?></td>
                            <td><?php echo htmlspecialchars($customer['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($customer['email']); ?></td>
                            <td><?php echo htmlspecialchars($customer['phone_number']); ?></td>
                            <td><?php echo htmlspecialchars($customer['address']); ?></td>
                            <td><?php echo format_date($customer['created_at']); ?></td>
                            <td>
                                <a href="delete_customer.php?id=<?php echo htmlspecialchars($customer['id']); ?>" 
                                   class="action-btn delete-btn" 
                                   onclick="return confirm('Are you sure you want to delete this customer? This action cannot be undone.');">
                                   <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">No customers found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>