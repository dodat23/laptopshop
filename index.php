<?php
session_start();
include 'config.php';

// Initialize variable to store category ID if available
$selected_category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;

// Initialize variable to store search query if available
$search_query = isset($_GET['query']) ? trim($_GET['query']) : '';

// Get category list to display in the sidebar
$categories = [];
$sql_categories = "SELECT id, name FROM categories ORDER BY name ASC";
$result_categories = $conn->query($sql_categories);
if ($result_categories && $result_categories->num_rows > 0) {
    while($row = $result_categories->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Build the query to get the product list
$sql_products = "SELECT p.id, p.name, p.image, p.price, p.description, c.name AS category_name, p.category_id 
                 FROM products p LEFT JOIN categories c ON p.category_id = c.id";

$conditions = [];
$params = [];
$types = '';

// Add search condition if there is a query
if (!empty($search_query)) {
    $conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%" . $search_query . "%";
    $params[] = "%" . $search_query . "%";
    $types .= "ss";
}

// Add filter condition by category if available
if ($selected_category_id) {
    $conditions[] = "p.category_id = ?";
    $params[] = $selected_category_id;
    $types .= "i";
}

if (!empty($conditions)) {
    $sql_products .= " WHERE " . implode(' AND ', $conditions);
}

$sql_products .= " ORDER BY p.id DESC";

$stmt = $conn->prepare($sql_products);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$products_result = $stmt->get_result();

$products = [];
if ($products_result && $products_result->num_rows > 0) {
    while($row = $products_result->fetch_assoc()) {
        $products[] = $row;
    }
}
$stmt->close();
$conn->close();

// Function to format price
function format_price($price) {
    return number_format($price, 0, ',', '.') . '₫';
}

// Get the number of items in the cart from the session
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Get message from session if it exists
$message = '';
$message_type = '';
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - Laptop World</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #d10000;
            --secondary-color: #333;
            --background-color: #f4f6f8;
            --card-background: #fff;
            --text-color: #444;
            --border-color: #e0e0e0;
            --sidebar-width: 280px;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0;
            background-color: var(--background-color);
            color: var(--text-color);
            display: grid;
            grid-template-columns: var(--sidebar-width) 1fr;
            min-height: 100vh;
        }

        /* --- Sidebar --- */
        .sidebar {
            background-color: var(--card-background);
            box-shadow: 2px 0 5px rgba(0,0,0,0.05);
            padding: 20px;
            overflow-y: auto;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        
        .sidebar .logo {
            font-weight: bold;
            font-size: 26px;
            color: var(--primary-color);
            text-align: center;
            display: block;
            margin-bottom: 30px;
            text-decoration: none;
        }

        .sidebar h3 {
            color: var(--secondary-color);
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar li a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 15px;
            color: var(--text-color);
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 8px;
            transition: background-color 0.2s, color 0.2s;
        }
        
        .sidebar li a i {
            font-size: 18px;
            color: #777;
        }

        .sidebar li a:hover,
        .sidebar li a.active {
            background-color: var(--primary-color);
            color: #fff;
        }
        
        .sidebar li a:hover i,
        .sidebar li a.active i {
            color: #fff;
        }
        
        /* --- Main Content Area --- */
        .main-content {
            display: flex;
            flex-direction: column;
        }
        
        /* --- Header Style --- */
        .header {
            background-color: var(--card-background);
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .header .navbar-nav {
            display: flex;
            gap: 20px;
            padding: 0;
            list-style: none;
        }
        
        .header .navbar-nav a {
            color: var(--secondary-color);
            text-decoration: none;
            font-size: 16px;
            font-weight: 500;
            padding: 5px 0;
            position: relative;
        }
        
        .header .navbar-nav a::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -3px;
            width: 0;
            height: 2px;
            background-color: var(--primary-color);
            transition: width 0.3s;
        }
        
        .header .navbar-nav a:hover::after {
            width: 100%;
        }

        .header .search-and-user {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .header .search-bar {
            position: relative;
            display: flex;
            align-items: center;
            border: 1px solid var(--border-color);
            border-radius: 25px;
            padding: 5px 15px;
            width: 250px;
        }
        
        .header .search-bar input {
            border: none;
            outline: none;
            width: 100%;
            padding: 5px;
            font-size: 14px;
        }
        
        .header .search-bar i {
            color: #888;
        }

        .header .user-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header .user-actions .cart-icon {
            color: var(--primary-color);
            font-size: 20px;
            position: relative;
            text-decoration: none;
            margin-right: 15px;
        }
        
        .header .user-actions .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--primary-color);
            color: #fff;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 12px;
            line-height: 18px;
            text-align: center;
        }

        .header .user-info-logged-in {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .header .user-info-logged-in .user-name {
            font-weight: bold;
            color: var(--secondary-color);
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 25px;
            border: 1px solid var(--border-color);
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .header .user-info-logged-in .user-name:hover {
            background-color: #eee;
        }
        
        .header .user-info-logged-in a {
            padding: 8px 15px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.2s;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .header .user-info-logged-in .order-history-btn {
            color: var(--secondary-color);
            border: 1px solid var(--border-color);
        }
        .header .user-info-logged-in .order-history-btn:hover {
            background-color: #eee;
        }

        .header .user-info-logged-in .admin-manage-btn {
            color: var(--secondary-color);
            border: 1px solid var(--border-color);
        }
        .header .user-info-logged-in .admin-manage-btn:hover {
            background-color: #eee;
        }

        .header .user-info-logged-in .logout-btn {
            background-color: var(--primary-color);
            color: #fff;
        }
        
        .header .user-info-logged-in .logout-btn:hover {
            background-color: #a00000;
        }

        .header .auth-buttons {
            display: flex;
            gap: 10px;
        }
        
        .header .auth-buttons a {
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.2s;
        }
        
        .header .auth-buttons .login-btn {
            color: var(--secondary-color);
            border: 1px solid var(--border-color);
        }
        
        .header .auth-buttons .login-btn:hover {
            background-color: #eee;
        }
        
        .header .auth-buttons .register-btn {
            background-color: var(--primary-color);
            color: #fff;
        }
        
        .header .auth-buttons .register-btn:hover {
            background-color: #a00000;
        }

        /* --- Main Content --- */
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        
        h2 {
            color: var(--secondary-color);
            border-left: 5px solid var(--primary-color);
            padding-left: 15px;
            margin-bottom: 25px;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .product-item {
            background-color: var(--card-background);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: transform 0.2s, box-shadow 0.2s;
            overflow: hidden;
            position: relative;
        }

        .product-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }
        
        .product-item a {
            text-decoration: none;
            color: inherit;
        }

        .product-item img {
            max-width: 100%;
            height: 180px;
            object-fit: contain;
            margin-bottom: 15px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .product-item h3 {
            font-size: 18px;
            margin: 0 0 10px;
            color: var(--secondary-color);
        }

        .product-item .description {
            font-size: 14px;
            color: #777;
            margin-bottom: 15px;
            min-height: 40px;
        }

        .product-item .price {
            font-size: 22px;
            color: var(--primary-color);
            font-weight: bold;
            margin: 10px 0;
        }

        .product-item .buy-btn {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            padding: 12px 25px;
            border-radius: 50px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.2s;
        }

        .product-item .buy-btn:hover {
            background-color: #a00000;
        }

        .message-box {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
        }
        .message-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .message-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* --- Footer --- */
        .footer {
            background-color: var(--secondary-color);
            color: #fff;
            text-align: center;
            padding: 20px;
            margin-top: 20px;
        }
        
        .footer a {
            color: #fff;
            text-decoration: none;
            margin: 0 10px;
        }
        
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <a href="index.php" class="logo">Laptop World</a>
    <h3>Product Categories</h3>
    <ul>
        <?php foreach ($categories as $category): ?>
            <li>
                <a href="index.php?category_id=<?php echo htmlspecialchars($category['id']); ?>" 
                   class="<?php echo ($selected_category_id == $category['id']) ? 'active' : ''; ?>">
                   <?php echo htmlspecialchars($category['name']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="main-content">
    <div class="header">
        <ul class="navbar-nav">
            <li><a href="#">Homepage</a></li>
            <li><a href="#">Products</a></li>
            <li><a href="#">News</a></li>
            <li><a href="#">Contact</a></li>
        </ul>

        <div class="search-and-user">
            <form action="index.php" method="get" class="search-bar">
                <input type="text" name="query" placeholder="Search for products..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit" style="background: none; border: none; cursor: pointer;"><i class="fas fa-search"></i></button>
            </form>
            
            <div class="user-actions">
                <a href="cart.php" class="cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="cart-count"><?php echo htmlspecialchars($cart_count); ?></span>
                </a>
                
                <?php 
                if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true && isset($_SESSION['full_name'])): 
                ?>
                    <div class="user-info-logged-in">
                        <a href="#" class="user-name">
                            <i class="fas fa-user-circle"></i>
                            <span><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                        </a>
                        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                            <a href="admin_dashboard.php" class="admin-manage-btn">
                                <i class="fas fa-tools"></i> Management
                            </a>
                        <?php else: ?>
                            <a href="order_history.php" class="order-history-btn">
                                <i class="fas fa-history"></i> Order History
                            </a>
                        <?php endif; ?>
                        <a href="logout.php" class="logout-btn">
                             <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                <?php else: ?>
                    <div class="auth-buttons">
                        <a href="login.php" class="login-btn">Login</a>
                        <a href="register.php" class="register-btn">Register</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if (!empty($message)): ?>
            <div class="message-box message-<?php echo htmlspecialchars($message_type); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        <h2>
            <?php 
                if (!empty($search_query)) {
                    echo "Search results for: '" . htmlspecialchars($search_query) . "'";
                } elseif ($selected_category_id) {
                    $category_name = array_filter($categories, function($cat) use ($selected_category_id) {
                        return $cat['id'] == $selected_category_id;
                    });
                    $category_name = reset($category_name);
                    echo htmlspecialchars($category_name['name']);
                } else {
                    echo "Featured Products";
                }
            ?>
        </h2>
        <div class="product-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-item">
                        <a href="product.php?id=<?php echo htmlspecialchars($product['id']); ?>">
                            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </a>
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="description">
                            <?php 
                                if (!empty($product['description'])) {
                                    echo htmlspecialchars($product['description']);
                                } else {
                                    echo "No description available.";
                                }
                            ?>
                        </div>
                        <div class="price"><?php echo format_price($product['price']); ?></div>
                        
                        <form action="cart.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                            <button type="submit" class="buy-btn">Add to Cart</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No products to display.</p>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 Laptop World. All rights reserved.</p>
        <p>
            <a href="#">About Us</a> |
            <a href="#">Privacy Policy</a> |
            <a href="#">Terms of Use</a>
        </p>
    </div>
</div>

</body>
</html>