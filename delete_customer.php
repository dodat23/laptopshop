<?php
session_start();
include 'config.php';

// Check for admin privileges
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['role'] !== 'admin') {
    header("location: index.php");
    exit;
}

// Check if ID is passed in the URL
if (isset($_GET['id']) && !empty(trim($_GET['id']))) {
    $customer_id = trim($_GET['id']);

    // Use a Prepared Statement to prevent SQL Injection
    $sql = "DELETE FROM users WHERE id = ? AND role = 'customer'";

    if ($stmt = $conn->prepare($sql)) {
        // Bind the variable to the prepared statement
        $stmt->bind_param("i", $customer_id);

        // Attempt to execute the prepared statement
        if ($stmt->execute()) {
            // If deletion is successful, redirect to the customer management page
            header("location: admin_customer_management.php");
            exit();
        } else {
            echo "An error occurred, please try again later.";
        }
        $stmt->close();
    }
} else {
    // If no ID is provided, redirect to the customer management page
    header("location: admin_customer_management.php");
    exit();
}

$conn->close();
?>