<?php
session_start();
include 'config.php';

// Check admin privileges
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header("location: index.php");
    exit;
}

// Initialize variables for Add form
$add_name = '';
$add_category_id = '';
$add_image_path = '';
$add_price = '';
$add_description = '';
$message = '';
$message_type = '';

// Get category list
$categories = [];
$sql_categories = "SELECT id, name FROM categories ORDER BY name ASC";
$result_categories = $conn->query($sql_categories);
if ($result_categories && $result_categories->num_rows > 0) {
    while($row = $result_categories->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Function to format price
function format_price($price) {
    return number_format($price, 0, ',', '.') . 'đ';
}

// Function to handle image upload
function handle_image_upload($file) {
    $target_dir = "uploads/";
    $uploadOk = 1;
    $message = '';
    
    $original_file_name = basename($file["name"]);
    $unique_file_name = uniqid() . '_' . $original_file_name;
    $target_file = $target_dir . $unique_file_name;
    
    // Skip file type check as per your request
    
    // Check file size (e.g., < 5MB)
    if ($file["size"] > 5000000) {
        $message = "File is too large.";
        $uploadOk = 0;
    }
    
    if ($uploadOk == 0) {
        return ['success' => false, 'message' => $message];
    } else {
        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return ['success' => true, 'path' => $target_file, 'message' => "File has been uploaded."];
        } else {
            return ['success' => false, 'message' => "An error occurred while uploading the file."];
        }
    }
}

// Handle POST requests
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = $_POST['action'];
    $name = trim($_POST['name']);
    $category_id = trim($_POST['category_id']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);
    $image_path = '';

    if (empty($name) || empty($price) || empty($category_id)) {
        $message = "Please fill in the Name, Category, and Price fields.";
        $message_type = 'error';
    } else {
        $upload_result = ['success' => true, 'path' => ''];
        
        if (isset($_FILES["image"]) && $_FILES["image"]["error"] == 0) {
            $upload_result = handle_image_upload($_FILES["image"]);
        }

        if (!$upload_result['success']) {
            $message = $upload_result['message'];
            $message_type = 'error';
        } else {
            $image_path = $upload_result['path'];

            if ($action == 'add') {
                if (empty($image_path)) {
                    $message = "Please upload an image.";
                    $message_type = 'error';
                } else {
                    $sql = "INSERT INTO products (name, category_id, image, price, description) VALUES (?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("sisis", $name, $category_id, $image_path, $price, $description);

                    if ($stmt->execute()) {
                        $message = "Product added successfully!";
                        $message_type = 'success';
                    } else {
                        $message = "An error occurred while adding the product: " . $stmt->error;
                        $message_type = 'error';
                    }
                    $stmt->close();
                }
            } elseif ($action == 'edit') {
                $product_id = $_POST['product_id'];
                
                if (empty($image_path)) {
                    $image_path = $_POST['current_image'];
                }

                $sql = "UPDATE products SET name = ?, category_id = ?, image = ?, price = ?, description = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sisiis", $name, $category_id, $image_path, $price, $description, $product_id);

                if ($stmt->execute()) {
                    $message = "Product updated successfully!";
                    $message_type = 'success';
                } else {
                    $message = "An error occurred while updating the product: " . $stmt->error;
                    $message_type = 'error';
                }
                $stmt->close();
            }
        }
    }
} elseif (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    // Handle delete product
    $product_id_to_delete = $_GET['id'];
    
    $sql_get_image = "SELECT image FROM products WHERE id = ?";
    $stmt_get_image = $conn->prepare($sql_get_image);
    $stmt_get_image->bind_param("i", $product_id_to_delete);
    $stmt_get_image->execute();
    $result_get_image = $stmt_get_image->get_result();
    if ($result_get_image && $result_get_image->num_rows == 1) {
        $row_get_image = $result_get_image->fetch_assoc();
        $file_path = $row_get_image['image'];
        if (file_exists($file_path)) {
            unlink($file_path); // Delete file
        }
    }
    $stmt_get_image->close();

    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id_to_delete);

    if ($stmt->execute()) {
        $message = "Product deleted successfully!";
        $message_type = 'success';
    } else {
        $message = "An error occurred while deleting the product: " . $stmt->error;
        $message_type = 'error';
    }
    $stmt->close();
}

// Get product list to display, joined with the categories table
$sql_products = "SELECT p.id, p.name, c.name AS category_name, p.image, p.price, p.description, p.category_id 
                 FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC";
$products_result = $conn->query($sql_products);

$products = [];
if ($products_result && $products_result->num_rows > 0) {
    while($row = $products_result->fetch_assoc()) {
        $products[] = $row;
    }
}
$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Product Management</title>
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

        .form-section {
            background-color: var(--card-background);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .form-section h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: var(--primary-color);
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input[type="text"],
        .form-group input[type="number"],
        .form-group input[type="file"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .form-group input[type="file"] {
             border: none;
             padding: 0;
        }

        .form-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .form-buttons button {
            padding: 10px 20px;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.2s;
        }
        
        .form-buttons .submit-btn {
            background-color: var(--primary-color);
        }
        .form-buttons .submit-btn:hover {
            background-color: #a00000;
        }
        .form-buttons .cancel-btn {
            background-color: #777;
        }
        .form-buttons .cancel-btn:hover {
            background-color: #555;
        }
        
        .table-section {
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
            vertical-align: middle;
        }
        
        table th {
            background-color: #f8f9fa;
            color: var(--secondary-color);
            font-weight: bold;
        }

        table tbody tr:hover {
            background-color: #f1f1f1;
        }
        
        table img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }

        .action-btn {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: #fff;
            transition: background-color 0.2s;
            display: inline-block;
            margin-right: 5px;
        }
        .edit-btn {
            background-color: #3498db;
        }
        .edit-btn:hover {
            background-color: #2980b9;
        }
        .delete-btn {
            background-color: #e74c3c;
        }
        .delete-btn:hover {
            background-color: #c0392b;
        }

        .message-box {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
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
        
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            position: relative;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            animation-name: animatetop;
            animation-duration: 0.4s;
        }

        @keyframes animatetop {
            from {top:-300px; opacity:0}
            to {top:0; opacity:1}
        }
        
        .close-btn {
            position: absolute;
            top: 15px;
            right: 25px;
            color: #aaa;
            font-size: 30px;
            font-weight: bold;
            cursor: pointer;
        }
        .close-btn:hover, .close-btn:focus {
            color: #d10000;
            text-decoration: none;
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
        <li><a href="admin_customer_management.php"><i class="fas fa-users"></i> Customer Management</a></li>
        <li><a href="admin_product_management.php" class="active"><i class="fas fa-box-open"></i> Product Management</a></li>
        <li><a href="admin_order_management.php"><i class="fas fa-shopping-basket"></i> Order Management</a></li>
        <li><a href="admin_sales_statistics.php"><i class="fas fa-chart-line"></i> Revenue Statistics</a></li>
        <hr style="border-color: rgba(255,255,255,0.1); margin: 20px 0;">
        <li><a href="index.php"><i class="fas fa-home"></i> Back to Homepage</a></li>
        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h1>Product Management</h1>

    <div class="form-section">
        <h2>Add New Product</h2>
        <?php if (!empty($message)): ?>
            <div class="message-box message-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
        <form action="admin_product_management.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="add">
            
            <div class="form-group">
                <label for="name">Product Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($add_name); ?>" required>
            </div>
            <div class="form-group">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="image">Upload Image</label>
                <input type="file" id="image" name="image" required>
            </div>
            <div class="form-group">
                <label for="price">Price (VND)</label>
                <input type="number" id="price" name="price" value="<?php echo htmlspecialchars($add_price); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?php echo htmlspecialchars($add_description); ?></textarea>
            </div>
            <div class="form-buttons">
                <button type="submit" class="submit-btn">Add Product</button>
            </div>
        </form>
    </div>

    <div class="table-section">
        <h2>Product List</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['id']); ?></td>
                            <td><img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image"></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                            <td><?php echo format_price($product['price']); ?></td>
                            <td><?php echo htmlspecialchars(substr($product['description'], 0, 50)) . '...'; ?></td>
                            <td>
                                <button class="action-btn edit-btn"
                                   onclick="openEditModal(
                                       '<?php echo htmlspecialchars($product['id']); ?>',
                                       '<?php echo htmlspecialchars(addslashes($product['name'])); ?>',
                                       '<?php echo htmlspecialchars($product['category_id']); ?>',
                                       '<?php echo htmlspecialchars(addslashes($product['price'])); ?>',
                                       '<?php echo htmlspecialchars(addslashes($product['description'])); ?>',
                                       '<?php echo htmlspecialchars($product['image']); ?>'
                                   )">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="admin_product_management.php?action=delete&id=<?php echo htmlspecialchars($product['id']); ?>" class="action-btn delete-btn" 
                                   onclick="return confirm('Are you sure you want to delete this product?');">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;">No products available.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="editProductModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h2>Edit Product</h2>
        <form id="editForm" action="admin_product_management.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="edit">
            <input type="hidden" id="edit-product-id" name="product_id">
            <input type="hidden" id="edit-current-image" name="current_image">

            <div class="form-group">
                <label for="edit-name">Product Name</label>
                <input type="text" id="edit-name" name="name" required>
            </div>
            <div class="form-group">
                <label for="edit-category-id">Category</label>
                <select id="edit-category-id" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="edit-image">Upload New Image (optional)</label>
                <input type="file" id="edit-image" name="image">
                <div style="margin-top: 10px;">
                    <img id="edit-current-image-preview" src="" alt="Current Image" style="max-width: 150px; height: auto;">
                </div>
            </div>
            <div class="form-group">
                <label for="edit-price">Price (VND)</label>
                <input type="number" id="edit-price" name="price" required>
            </div>
            <div class="form-group">
                <label for="edit-description">Description</label>
                <textarea id="edit-description" name="description"></textarea>
            </div>
            <div class="form-buttons">
                <button type="submit" class="submit-btn">Save Changes</button>
                <button type="button" class="cancel-btn" onclick="closeModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, name, categoryId, price, description, imagePath) {
        document.getElementById('edit-product-id').value = id;
        document.getElementById('edit-name').value = name;
        document.getElementById('edit-category-id').value = categoryId;
        document.getElementById('edit-price').value = price;
        document.getElementById('edit-description').value = description;
        document.getElementById('edit-current-image').value = imagePath;
        document.getElementById('edit-current-image-preview').src = imagePath;
        document.getElementById('editProductModal').style.display = 'flex';
    }

    function closeModal() {
        document.getElementById('editProductModal').style.display = 'none';
        document.getElementById('editForm').reset();
    }
</script>

</body>
</html>