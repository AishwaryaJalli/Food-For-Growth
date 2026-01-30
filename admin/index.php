<?php
session_start();

// Simulating role (Replace this with your session role check)
$role = $_SESSION['role'] ?? 'user'; // Change to 'admin' for admin view

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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

        /* Dashboard Cards */
        .dashboard-cards {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .card {
            background: white;
            padding: 20px;
            width: 30%;
            box-shadow: 0px 0px 5px rgba(0,0,0,0.2);
            text-align: center;
            border-radius: 8px;
        }
        .card i {
            font-size: 40px;
            color: #83acf1;
        }
        .card h3 {
            margin: 15px 0;
        }
        .card p {
            color: gray;
        }
        .card:hover {
            transform: scale(1.05);
            transition: 0.3s;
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
            .dashboard-cards {
                flex-direction: column;
                align-items: center;
            }
            .card {
                width: 80%;
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Dashboard</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Home</a></li>
            <?php if ($role == 'admin') { ?>
                <li><a href="manage_food.php"><i class="fas fa-utensils"></i> Manage Food</a></li>
                <li><a href="view_intake.php"><i class="fas fa-chart-line"></i> User Intake</a></li>
                <li><a href="send_warning.php"><i class="fas fa-exclamation-triangle"></i> Send Warnings</a></li>
            <?php } else { ?>
                <li><a href="add_food.php"><i class="fas fa-plus-circle"></i> Add Food</a></li>
                <li><a href="track_intake.php"><i class="fas fa-chart-pie"></i> Track Intake</a></li>
                <li><a href="view_recommendations.php"><i class="fas fa-heart"></i> Recommendations</a></li>
            <?php } ?>
            <li><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="dashboard-header">
            <h2>Welcome, <?php echo ucfirst($role); ?>!</h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <!-- Dashboard Cards -->
        <div class="dashboard-cards">
            <?php if ($role == 'admin') { ?>
                <a href="manage_food.php" class="card">
                    <i class="fas fa-utensils"></i>
                    <h3>Manage Food</h3>
                    <p>Add, Edit, and Delete Food Items</p>
                </a>
                <a href="view_intake.php" class="card">
                    <i class="fas fa-chart-line"></i>
                    <h3>User Intake</h3>
                    <p>Track Users' Food Consumption</p>
                </a>
                <a href="send_warning.php" class="card">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>Send Warnings</h3>
                    <p>Notify Users About Exceeding Limits</p>
                </a>
            <?php } else { ?>
                <a href="add_food.php" class="card">
                    <i class="fas fa-plus-circle"></i>
                    <h3>Add Food</h3>
                    <p>Log Your Daily Meals</p>
                </a>
                <a href="track_intake.php" class="card">
                    <i class="fas fa-chart-pie"></i>
                    <h3>Track Intake</h3>
                    <p>Monitor Your Daily Calories</p>
                </a>
                <a href="view_recommendations.php" class="card">
                    <i class="fas fa-heart"></i>
                    <h3>Recommendations</h3>
                    <p>Get Personalized Food Suggestions</p>
                </a>
            <?php } ?>
        </div>
    </div>

</body>
</html>
