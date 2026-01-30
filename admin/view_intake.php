<?php
session_start();
include("includes/db.php"); // Ensure db.php exists in includes/

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Check if database connection is available
if (!isset($conn)) {
    die("Database connection error!");
}

// Fetch user food intake records
$result = $conn->query("SELECT user_id, food_name, category, calories, intake_date FROM user_intake ORDER BY intake_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User Intake</title>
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
        .dashboard-header .logout-btn {
            background: #ff4d4d;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        .dashboard-header .logout-btn:hover {
            background: #cc0000;
        }

        /* Table */
        .intake-table {
            width: 100%;
            background: white;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 5px rgba(0,0,0,0.2);
            text-align: center;
        }
        .intake-table th, .intake-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        .intake-table th {
            background: #83acf1;
            color: white;
        }
        .intake-table tr:hover {
            background: #f0f0f0;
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
            <li><a href="manage_users.php"><i class="fas fa-home"></i>Manage Users</a></li>
            <li><a href="manage_food.php"><i class="fas fa-utensils"></i> Manage Food</a></li>
            <li><a href="view_intake.php"><i class="fas fa-chart-line"></i> User Intake</a></li>
            <li><a href="manage_users.php"><i class="fas fa-exclamation-triangle"></i> Send Warnings</a></li>
            <li><a href="warning_history.php"><i class="fas fa-bell"></i> Warning History</a></li>
            <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="dashboard-header">
            <h2>User Food Intake</h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <!-- User Intake Table -->
        <table class="intake-table">
            <tr>
                <th>User ID</th>
                <th>Food Name</th>
                <th>Category</th>
                <th>Calories</th>
                <th>Intake Date</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['user_id'] ?></td>
                <td><?= $row['food_name'] ?></td>
                <td><?= $row['category'] ?></td>
                <td><?= $row['calories'] ?></td>
                <td><?= $row['intake_date'] ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>
