<?php
session_start();
include 'config.php';

// Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

// Check if the cart is empty
if (empty($_SESSION['cart'])) {
    header("location: cart.php");
    exit;
}

$message = '';
$message_type = '';
$user_info = null;

// Get user information from the database
$user_id = $_SESSION['id'];
$sql_user = "SELECT full_name, email, phone_number, address FROM users WHERE id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
if ($result_user->num_rows > 0) {
    $user_info = $result_user->fetch_assoc();
}
$stmt_user->close();

// Function to format price
function format_price($price) {
    return number_format($price, 0, ',', '.') . '₫';
}

// Handle order confirmation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_order'])) {
    $total_amount = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    // Start a transaction to ensure data integrity
    $conn->begin_transaction();

    try {
        // 1. Insert the order into the `orders` table
        $sql_order = "INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')";
        $stmt_order = $conn->prepare($sql_order);
        $stmt_order->bind_param("id", $user_id, $total_amount); // 'i' for user_id, 'd' for total_amount
        $stmt_order->execute();
        $order_id = $conn->insert_id;
        $stmt_order->close();

        // 2. Insert each product of the order into the `order_items` table
        $sql_items = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt_items = $conn->prepare($sql_items);
        foreach ($_SESSION['cart'] as $item) {
            $stmt_items->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']); // 'i' for order_id, product_id, quantity; 'd' for price
            $stmt_items->execute();
        }
        $stmt_items->close();

        // If everything is successful, commit the transaction
        $conn->commit();
        
        // Clear the cart after a successful order
        unset($_SESSION['cart']);

        $message = "Your order (#$order_id) has been placed successfully!";
        $message_type = 'success';

        // Redirect to an order confirmation page (if available)
        // For now, we will display the message on this page
        // header("location: order_confirmation.php?id=$order_id");
        // exit;

    } catch (Exception $e) {
        // If an error occurs, roll back the transaction
        $conn->rollback();
        $message = "An error occurred while placing the order. Please try again.";
        $message_type = 'error';
    }
}
$conn->close();

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total_amount = 0;
foreach ($cart as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #d10000;
            --secondary-color: #333;
            --background-color: #f4f6f8;
            --card-background: #fff;
            --text-color: #444;
            --border-color: #e0e0e0;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: var(--background-color);
            color: var(--text-color);
            margin: 0;
        }
        .container {
            width: 100%;
            max-width: 900px;
            margin: 20px auto;
            padding: 20px;
            background-color: var(--card-background);
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        h1 {
            color: var(--primary-color);
            text-align: center;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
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
        .checkout-summary, .user-info-section {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .checkout-summary h2, .user-info-section h2 {
            margin-top: 0;
            color: var(--secondary-color);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 10px;
        }
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-table th, .summary-table td {
            padding: 10px 0;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        .summary-table td:last-child {
            text-align: right;
            font-weight: bold;
        }
        .total-amount-row {
            font-size: 18px;
            font-weight: bold;
            color: var(--primary-color);
        }
        .total-amount-row td:first-child {
            font-weight: normal;
            color: var(--secondary-color);
        }
        .user-info-section p {
            margin: 5px 0;
        }
        .confirm-btn {
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            padding: 15px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            display: block;
            width: 100%;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            font-weight: bold;
        }
        .confirm-btn:hover {
            background-color: #a00000;
        }
        .back-to-cart {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: var(--secondary-color);
            text-decoration: none;
        }
        .back-to-cart:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Checkout</h1>
        
        <?php if (!empty($message)): ?>
            <div class="message-box message-<?php echo htmlspecialchars($message_type); ?>">
                <?php echo htmlspecialchars($message); ?>
                <br>
                <?php if ($message_type == 'success'): ?>
                    <a href="index.php" class="back-to-cart" style="margin-top:10px;">Back to Homepage</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            
            <div class="user-info-section">
                <h2>Shipping Information</h2>
                <?php if ($user_info): ?>
                    <p><strong>Full Name:</strong> <?php echo htmlspecialchars($user_info['full_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($user_info['email']); ?></p>
                    <p><strong>Phone Number:</strong> <?php echo htmlspecialchars($user_info['phone_number']); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($user_info['address']); ?></p>
                <?php else: ?>
                    <p>Unable to retrieve user information. Please update your account.</p>
                <?php endif; ?>
            </div>

            <div class="checkout-summary">
                <h2>Order Summary</h2>
                <table class="summary-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cart as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['name']); ?> x <?php echo htmlspecialchars($item['quantity']); ?></td>
                                <td><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="total-amount-row">
                            <td>Total</td>
                            <td><span><?php echo format_price($total_amount); ?></span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <form action="checkout.php" method="post">
                <input type="hidden" name="confirm_order" value="1">
                <button type="submit" class="confirm-btn">Confirm Order</button>
            </form>
            <a href="cart.php" class="back-to-cart">Return to Cart</a>
        <?php endif; ?>
    </div>
</body>
</html>