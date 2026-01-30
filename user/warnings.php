<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include("../admin/includes/db.php");

$user_email = $_SESSION['user'];

// Fetch all warnings for today
$warning_query = $conn->prepare("SELECT message, warning_date FROM warnings WHERE user_email = ? AND DATE(warning_date) = CURDATE() ORDER BY warning_date DESC");
$warning_query->bind_param("s", $user_email);
$warning_query->execute();
$result = $warning_query->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Warnings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Arial', sans-serif; }
        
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
            background: #28A745;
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
            font-size: 22px;
        }

        .navbar .logout-btn {
            background: red;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .navbar .logout-btn:hover {
            background: darkred;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background: #155724;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            top: 60px;
            left: 0;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            padding: 15px;
            font-size: 18px;
            display: flex;
            align-items: center;
        }

        .sidebar ul li i {
            margin-right: 10px;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: white;
            width: 100%;
        }

        .sidebar ul li:hover, .sidebar .active {
            background: #28A745;
            border-radius: 5px;
        }

        /* Main Content */
        .main-content {
            margin-left: 270px;
            width: calc(100% - 270px);
            padding: 80px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            height: calc(100vh - 60px);
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        h2 {
            color: #28A745;
        }

        .warning-box {
            background: #fff3cd;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
            color: #856404;
        }

        .btn {
            background: #28A745;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }

        .btn:hover {
            background: #218838;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <h1>🔔 Today's Warning</h1>
        <a href="logout.php" class="logout-btn"><i class="fa fa-sign-out"></i> Logout</a>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>User Panel</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="food_log.php"><i class="fas fa-utensils"></i> Log Food</a></li>
            <li><a href="view_food_log.php"><i class="fas fa-list"></i> View Food Log</a></li>
            <li><a href="history.php"><i class="fas fa-history"></i> Food log History</a></li>
            <li><a href="profile.php"><i class="fa fa-user"></i> Profile</a></li>
            <li><a href="recommendations.php"><i class="fa fa-leaf"></i> Food Recommendations</a></li>
            <li class="active"><a href="warnings.php"><i class="fas fa-bell"></i> View Warnings</a></li>
            <li><a href="warning_history.php"><i class="fas fa-history"></i> Warning History</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <h2>🔔 Today's Warnings</h2>

            <?php if ($result->num_rows > 0) { ?>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <div class="warning-box">
                        <p><?= htmlspecialchars($row['message']) ?></p>
                        <small>Sent on: <?= htmlspecialchars($row['warning_date']) ?></small>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>No warnings found for today.</p>
            <?php } ?>

            <a href="warning_history.php" class="btn"><i class="fas fa-history"></i> View Warning History</a>
        </div>
    </div>

</body>
</html>
