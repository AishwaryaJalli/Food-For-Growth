<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include("../admin/includes/db.php");

$user_email = $_SESSION['user'];

// Fetch user details
$stmt = $conn->prepare("SELECT name FROM users WHERE email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$name = $user['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background: url('assets/2.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        /* Navbar */
        .navbar {
            width: 100%;
            height: 60px;
            background: #28A745; /* Green */
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .navbar h1 {
            font-size: 24px;
        }

        .navbar .logout-btn {
            background: #ff4d4d;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .navbar .logout-btn:hover {
            background: #cc0000;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #155724; /* Dark Green */
            padding: 20px;
            position: fixed;
            top: 60px;
            left: 0;
            height: calc(100% - 60px);
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
            font-size: 18px;
            padding: 12px 20px;
            width: 100%;
            text-align: left;
            border-radius: 5px;
            transition: 0.3s ease-in-out;
            margin-bottom: 10px;
        }

        .sidebar a i {
            margin-right: 12px;
            font-size: 20px;
        }

        .sidebar a:hover {
            background: #28A745; /* Green */
        }

        /* Active link */
        .sidebar a.active {
            background: #28A745;
            font-weight: bold;
        }

        /* Main Content */
        .main-content {
            margin-left: 270px;
            padding: 80px 40px;
            width: calc(100% - 270px);
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .welcome-card {
            background: white;
            padding: 30px;
            width: 100%;
            max-width: 600px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.2);
        }

        h2 {
            color: #155724;
        }

        .dashboard-options {
            margin-top: 20px;
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .dashboard-options a {
            background: #28A745; /* Green */
            color: white;
            padding: 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 18px;
            text-align: center;
            transition: 0.3s;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
        }

        .dashboard-options a:hover {
            background: #1e7e34;
            transform: scale(1.05);
        }

        .fa {
            margin-right: 8px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 10px;
                display: flex;
                flex-direction: row;
                justify-content: space-around;
                top: 0;
            }

            .sidebar a {
                padding: 8px;
                font-size: 14px;
                text-align: center;
                flex: 1;
            }

            .sidebar a i {
                margin-right: 5px;
                font-size: 16px;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 20px;
            }

            .dashboard-options {
                grid-template-columns: repeat(1, 1fr);
            }

            .navbar {
                flex-direction: column;
                height: auto;
                padding: 10px;
            }

            .navbar h1 {
                font-size: 20px;
                margin-bottom: 5px;
            }

            .navbar .logout-btn {
                font-size: 14px;
                padding: 5px 10px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <h1>Welcome, <?php echo htmlspecialchars($name); ?>!</h1>
        <a href="logout.php" class="logout-btn"><i class="fa fa-sign-out"></i> Logout</a>
    </div>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <a href="dashboard.php" class="active"><i class="fa fa-home"></i> Dashboard</a>
        <a href="food_log.php"><i class="fa fa-cutlery"></i> Log Food</a>
        <a href="view_food_log.php"><i class="fa fa-list"></i> View Food Log</a>
        <a href="history.php"><i class="fa fa-history"></i> Food Log History</a> <!-- Correct Icon -->
        <a href="profile.php"><i class="fa fa-user"></i> Profile</a>
        <a href="warnings.php"><i class="fa fa-exclamation-triangle"></i> Warnings</a>
        <a href="warning_history.php"><i class="fa fa-warning"></i> Warning History</a> <!-- Correct Icon -->
        <a href="recommendations.php"><i class="fa fa-leaf"></i> Food Recommendations</a>
        <a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="welcome-card">
            <h2>Hello, <?php echo htmlspecialchars($name); ?>!</h2>
            <p>Choose an option below:</p>

            <div class="dashboard-options">
                <a href="food_log.php"><i class="fa fa-cutlery"></i> Log Your Food</a>
                <a href="view_food_log.php"><i class="fa fa-list"></i> View Food Log</a>
                <a href="warnings.php"><i class="fa fa-exclamation-triangle"></i> View Warnings</a>
                <a href="profile.php"><i class="fa fa-user"></i> Manage Profile</a>
                <a href="recommendations.php"><i class="fa fa-leaf"></i> Food Recommendations</a>
                <a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a>
            </div>
        </div>
    </div>

</body>
</html>
