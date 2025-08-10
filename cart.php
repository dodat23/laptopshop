<?php
session_start();
include 'config.php';

// Initialize cart if it does not exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';
$message_type = '';

// Handle POST requests (Add, update, delete)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $redirect_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';

    if ($action === 'add' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

        $sql = "SELECT id, name, price, image FROM products WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $product = $result->fetch_assoc();
            
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$product_id] = [
                    'id' => $product['id'],
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => $quantity
                ];
            }
            $message = "Product added to cart successfully!";
            $message_type = 'success';
        } else {
            $message = "Product does not exist.";
            $message_type = 'error';
        }
        $stmt->close();
        
        // Save message to session and redirect to the previous page
        $_SESSION['message'] = $message;
        $_SESSION['message_type'] = $message_type;
        header("Location: " . $redirect_url);
        exit;

    } elseif ($action === 'update' && isset($_POST['quantity'])) {
        foreach ($_POST['quantity'] as $product_id => $quantity) {
            $product_id = intval($product_id);
            $quantity = intval($quantity);
            if ($quantity > 0) {
                $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
        $message = "Cart updated successfully!";
        $message_type = 'success';
    } elseif ($action === 'remove' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        unset($_SESSION['cart'][$product_id]);
        $message = "Product removed from cart.";
        $message_type = 'success';
    }
    
    // Reload cart.php after handling POST requests other than 'add'
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $message_type;
    header("Location: cart.php");
    exit;
}

$conn->close();

// Get message from session if it exists
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    $message_type = $_SESSION['message_type'];
    unset($_SESSION['message']);
    unset($_SESSION['message_type']);
}

// Get product list in cart from session
$cart = $_SESSION['cart'];

// Function to format price
function format_price($price) {
    return number_format($price, 0, ',', '.') . '₫';
}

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
    <title>Your Shopping Cart</title>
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
            margin: 0;
            background-color: var(--background-color);
            color: var(--text-color);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: var(--card-background);
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        
        .header-link {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: bold;
        }

        h1 {
            color: var(--primary-color);
            text-align: center;
            margin-top: 0;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 10px;
        }

        .cart-table-container {
            overflow-x: auto;
        }

        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .cart-table th, .cart-table td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
            text-align: center;
            vertical-align: middle;
        }
        .cart-table td:first-child, .cart-table th:first-child {
             text-align: left;
        }
        .cart-table td:last-child, .cart-table th:last-child {
             text-align: right;
        }


        .cart-table th {
            background-color: #f8f9fa;
        }

        .cart-item-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
            object-fit: contain;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            padding: 5px;
        }
        
        .quantity-input {
            width: 60px;
            text-align: center;
            padding: 5px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
        }

        .remove-btn {
            background: none;
            border: none;
            color: #e74c3c;
            cursor: pointer;
            font-size: 16px;
            transition: color 0.2s;
        }
        .remove-btn:hover {
            color: #c0392b;
        }

        .total-amount-row {
            font-size: 20px;
            font-weight: bold;
            color: var(--secondary-color);
        }
        .total-amount-row span {
            color: var(--primary-color);
            font-size: 24px;
        }

        .cart-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn-update-cart, .btn-checkout {
            padding: 15px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            transition: background-color 0.2s;
            border: none;
        }

        .btn-update-cart {
            background-color: #3498db;
            color: #fff;
        }
        .btn-update-cart:hover {
            background-color: #2980b9;
        }

        .btn-checkout {
            background-color: var(--primary-color);
            color: #fff;
        }
        .btn-checkout:hover {
            background-color: #a00000;
        }
        
        .empty-cart {
            text-align: center;
            padding: 50px;
            font-size: 18px;
            color: #777;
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
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="header-link"><i class="fas fa-arrow-left"></i> Continue Shopping</a>
        <h1>Your Shopping Cart</h1>
        
        <?php if (!empty($message)): ?>
            <div class="message-box message-<?php echo htmlspecialchars($message_type); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($cart)): ?>
            <div class="cart-table-container">
                <form id="cart-form" action="cart.php" method="post">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_amount = 0;
                            foreach ($cart as $item): 
                                $subtotal = $item['price'] * $item['quantity'];
                                $total_amount += $subtotal;
                            ?>
                            <tr>
                                <td>
                                    <div class="cart-item-info">
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="cart-item-image">
                                        <span><?php echo htmlspecialchars($item['name']); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="item-price"><?php echo format_price($item['price']); ?></span>
                                </td>
                                <td>
                                    <input type="number" 
                                           name="quantity[<?php echo $item['id']; ?>]" 
                                           value="<?php echo htmlspecialchars($item['quantity']); ?>" 
                                           min="1" 
                                           class="quantity-input"
                                           data-price="<?php echo htmlspecialchars($item['price']); ?>">
                                </td>
                                <td>
                                    <span class="item-subtotal"><?php echo format_price($subtotal); ?></span>
                                </td>
                                <td>
                                    <button type="submit" name="action" value="remove" class="remove-btn" onclick="this.form.product_id.value='<?php echo $item['id']; ?>'; return confirm('Are you sure you want to delete this product?');">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <input type="hidden" name="product_id" value="">
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align: right;"></td>
                                <td colspan="2" style="text-align: right;">
                                    <div class="total-amount-row">
                                        Total: <span id="total-amount"><?php echo format_price($total_amount); ?></span>
                                    </div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                    <div class="cart-actions">
                        <button type="submit" name="action" value="update" class="btn-update-cart">
                            Update Cart
                        </button>
                       <a href="checkout.php" class="btn-checkout">Proceed to Checkout</a>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <p>Your cart is empty.</p>
                <a href="index.php">Continue Shopping</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>