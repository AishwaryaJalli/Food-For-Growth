<?php
session_start();
include("includes/db.php");

// Enable MySQL error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Fetch users who exceeded their calorie limits
$query = "
    SELECT u.id, u.name, u.email, u.daily_calorie_limit, 
           SUM(l.total_calories) AS total_calories
    FROM users u
    JOIN user_food_log l ON u.email = l.user_email
    WHERE DATE(l.log_date) = CURDATE()
    GROUP BY u.id
    HAVING total_calories > u.daily_calorie_limit
";

$result = $conn->query($query);

// Fetch warning status for today
$warning_status_query = "
    SELECT user_email FROM warnings WHERE DATE(warning_date) = CURDATE()
";
$warning_status_result = $conn->query($warning_status_query);

// Store emails with warnings sent today in an array
$warned_users = [];
while ($row = $warning_status_result->fetch_assoc()) {
    $warned_users[] = $row['user_email'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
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
        .user-table {
            width: 100%;
            background: white;
            margin-top: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 5px rgba(0,0,0,0.2);
            text-align: center;
            border-collapse: collapse;
        }
        .user-table th, .user-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        .user-table th {
            background: #83acf1;
            color: white;
        }
        .user-table tr:hover {
            background: #f0f0f0;
        }
        .warning-btn {
            padding: 8px 12px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .warning-btn:hover {
            background: #c82333;
        }
        .disabled-btn {
            padding: 8px 12px;
            background: #aaa;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: not-allowed;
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
            <h2>Users Exceeding Calorie Limits</h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <!-- User Table -->
        <table class="user-table">
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Calorie Limit</th>
                <th>Total Intake</th>
                <th>Action</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $user_email = htmlspecialchars($row['email']);
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td>
                            <a href="view_user_log.php?user_email=<?= $user_email ?>" style="color: #007bff; text-decoration: none;">
                                <?= $user_email ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($row['daily_calorie_limit']) ?> kcal</td>
                        <td><?= number_format($row['total_calories'], 2) ?> kcal</td>
                        <td>
                            <?php if (in_array($user_email, $warned_users)) { ?>
                                <button class="disabled-btn" disabled>
                                    <i class="fas fa-ban"></i> Warning Sent
                                </button>
                            <?php } else { ?>
                                <a href="send_warning.php?user_email=<?= $user_email ?>" class="warning-btn">
                                    <i class="fas fa-exclamation-triangle"></i> Send Warning
                                </a>
                            <?php } ?>
                        </td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="6">No users exceeded their calorie limits today.</td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>
