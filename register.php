<?php
session_start();
include 'config.php';

$error = '';
$success = '';
$full_name = $email = $phone_number = $address = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "The confirmation password does not match.";
    } elseif (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d]{8,}$/", $password)) {
        $error = "The password must be at least 8 characters long and include uppercase letters, lowercase letters, and numbers.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (full_name, email, phone_number, address, password) VALUES (?, ?, ?, ?, ?)";

        try {
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("sssss", $full_name, $email, $phone_number, $address, $hashed_password);
                
                if ($stmt->execute()) {
                    $success = "Registration successful! You can log in now.";
                    // Clear form data
                    $full_name = $email = $phone_number = $address = '';
                }
                $stmt->close();
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                $error = "This email is already in use. Please choose another email.";
            } else {
                $error = "An error occurred: " . $e->getMessage();
            }
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Laptop World</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .form-container {
            background-color: var(--card-background);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        .form-container h2 {
            margin-top: 0;
            color: var(--primary-color);
            font-size: 28px;
            margin-bottom: 20px;
            border-left: none;
            padding-left: 0;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
            position: relative;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }

        .form-group .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
        }
        
        .form-container button {
            width: 100%;
            padding: 15px;
            background-color: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 18px;
            margin-top: 15px;
            transition: background-color 0.2s;
        }

        .form-container button:hover {
            background-color: #a00000;
        }
        
        .message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .error {
            background-color: #ffebeb;
            color: #d10000;
        }

        .success {
            background-color: #ebfff0;
            color: #048a04;
        }
        
        .back-link {
            display: block;
            margin-top: 20px;
            color: var(--primary-color);
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Register</h2>
    <?php if ($error): ?>
        <p class="message error"><?php echo $error; ?></p>
    <?php endif; ?>
    <?php if ($success): ?>
        <p class="message success"><?php echo $success; ?></p>
    <?php endif; ?>

    <form action="register.php" method="post">
        <div class="form-group">
            <input type="text" name="full_name" placeholder="Full Name" value="<?php echo htmlspecialchars($full_name); ?>" required>
        </div>
        <div class="form-group">
            <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($email); ?>" required>
        </div>
        <div class="form-group">
            <input type="text" name="phone_number" placeholder="Phone Number" value="<?php echo htmlspecialchars($phone_number); ?>" required>
        </div>
        <div class="form-group">
            <input type="text" name="address" placeholder="Address" value="<?php echo htmlspecialchars($address); ?>" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" id="password" placeholder="Password" required>
            <i class="toggle-password fas fa-eye" onclick="togglePassword('password')"></i>
        </div>
        <div class="form-group">
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required>
            <i class="toggle-password fas fa-eye" onclick="togglePassword('confirm_password')"></i>
        </div>
        <button type="submit">Register</button>
    </form>
    <a href="login.php" class="back-link">Already have an account? Login now</a>
</div>

<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        const icon = input.nextElementSibling;
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = "password";
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

</body>
</html>