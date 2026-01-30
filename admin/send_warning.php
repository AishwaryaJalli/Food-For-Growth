<?php
session_start();
include("includes/db.php");

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Get user email from URL
if (isset($_GET['user_email']) && !empty($_GET['user_email'])) {
    $user_email = $_GET['user_email'];

    // Check if the user exists
    $user_query = "SELECT name FROM users WHERE email = ?";
    $stmt = $conn->prepare($user_query);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die("Error: User not found.");
    }

    $user_data = $result->fetch_assoc();
    $user_name = $user_data['name'];

    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $warning_message = $_POST['warning_message'];

        // Check if a warning has already been sent today
        $check_query = "
            SELECT id FROM warnings 
            WHERE user_email = ? AND DATE(warning_date) = CURDATE()
        ";
        $stmt = $conn->prepare($check_query);
        $stmt->bind_param("s", $user_email);
        $stmt->execute();
        $result = $stmt->get_result();

        // If no warning was sent today, insert the new warning
        if ($result->num_rows == 0) {
            $insert_query = "
                INSERT INTO warnings (user_email, message, warning_date)
                VALUES (?, ?, NOW())
            ";
            $stmt = $conn->prepare($insert_query);
            $stmt->bind_param("ss", $user_email, $warning_message);

            if ($stmt->execute()) {
                // Success: Show pop-up message and redirect
                echo "<script>
                    alert('Warning sent successfully to $user_name.');
                    window.location.href = 'manage_users.php';
                </script>";
                exit();
            } else {
                $error_message = "Error sending warning. Please try again.";
            }
        } else {
            // Warning already sent today
            echo "<script>
                alert('Warning has already been sent to $user_name today.');
                window.location.href = 'manage_users.php';
            </script>";
            exit();
        }
    }
} else {
    die("Invalid request. User email is missing.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Warning</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
            height: 100vh;
            background: url('assets/1.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #333;
            color: white;
            padding-top: 20px;
            position: fixed;
            height: 100%;
        }
        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
            color: #83acf1;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #444;
        }
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            display: flex;
            align-items: center;
        }
        .sidebar ul li a i {
            margin-right: 10px;
            font-size: 20px;
        }
        .sidebar ul li:hover {
            background: #575757;
            transition: 0.3s;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 20px;
        }
        .dashboard-header {
            background-color: white;
            padding: 15px;
            box-shadow: 0px 0px 5px rgba(0,0,0,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .dashboard-header h2 {
            color: #333;
        }
        .dashboard-header .back-btn {
            background: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        .dashboard-header .back-btn:hover {
            background: #0056b3;
        }

        /* Warning Form */
        .warning-form {
            margin-top: 20px;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .warning-form label {
            font-size: 18px;
            font-weight: bold;
        }
        .warning-form textarea {
            width: 100%;
            height: 120px;
            padding: 10px;
            margin-top: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: none;
        }
        .warning-form button {
            margin-top: 10px;
            padding: 10px 15px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .warning-form button:hover {
            background: #c82333;
        }

        /* Success and Error Messages */
        .success-message, .error-message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 5px;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            .main-content {
                margin-left: 200px;
                width: calc(100% - 200px);
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="view_users.php"><i class="fas fa-users"></i> View Users</a></li>
            <li><a href="manage_food.php"><i class="fas fa-utensils"></i> Manage Food</a></li>
            
            <li><a href="manage_users.php"><i class="fas fa-exclamation-triangle"></i> Send Warnings</a></li>
            <li><a href="warning_history.php"><i class="fas fa-bell"></i> Warning History</a></li>
            <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="dashboard-header">
            <h2>Send Warning to <?= htmlspecialchars($user_name) ?> (<?= htmlspecialchars($user_email) ?>)</h2>
            <a href="view_user_log.php?user_email=<?= htmlspecialchars($user_email) ?>" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>

        <!-- Warning Form -->
        <div class="warning-form">
            <form method="POST" action="">
                <label for="warning_message">Enter Warning Message:</label>
                <textarea name="warning_message" id="warning_message" required>Dear <?= htmlspecialchars($user_name) ?>, your calorie intake has exceeded the limit. Please be mindful of your food choices.</textarea>
                <button type="submit"><i class="fas fa-exclamation-triangle"></i> Send Warning</button>
            </form>
        </div>
    </div>

</body>
</html>
