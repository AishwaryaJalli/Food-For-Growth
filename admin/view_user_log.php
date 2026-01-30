<?php
session_start();
include("includes/db.php");

// Enable MySQL error reporting for debugging
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Get user email from URL
if (isset($_GET['user_email']) && !empty($_GET['user_email'])) {
    $user_email = $_GET['user_email'];

    // Fetch today's food log
    $query = "
        SELECT l.id, l.food_id, l.quantity, l.total_calories, l.log_date, 
               f.name AS food_name, f.calories_per_100g
        FROM user_food_log l
        JOIN food_items f ON l.food_id = f.id
        WHERE l.user_email = ? AND DATE(l.log_date) = CURDATE()
        ORDER BY l.log_date DESC
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Fetch user details
    $user_query = "SELECT name, daily_calorie_limit FROM users WHERE email = ?";
    $user_stmt = $conn->prepare($user_query);
    $user_stmt->bind_param("s", $user_email);
    $user_stmt->execute();
    $user_result = $user_stmt->get_result();
    $user_data = $user_result->fetch_assoc();

    // Check if warning was sent today
    $warning_query = "
        SELECT id FROM warnings 
        WHERE user_email = ? AND DATE(warning_date) = CURDATE()
    ";
    $stmt = $conn->prepare($warning_query);
    $stmt->bind_param("s", $user_email);
    $stmt->execute();
    $warning_result = $stmt->get_result();
    $warning_sent_today = ($warning_result->num_rows > 0);
} else {
    die("Invalid request. User email is missing.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View User Log</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { display: flex; height: 100vh; background: url('assets/1.jpg') no-repeat center center fixed; background-size: cover; }
        .sidebar { width: 250px; background-color: #333; color: white; padding-top: 20px; position: fixed; height: 100%; }
        .sidebar h2 { text-align: center; margin-bottom: 20px; font-size: 24px; color: #83acf1; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { padding: 15px; text-align: left; border-bottom: 1px solid #444; }
        .sidebar ul li a { color: white; text-decoration: none; font-size: 18px; display: flex; align-items: center; }
        .sidebar ul li a i { margin-right: 10px; font-size: 20px; }
        .sidebar ul li:hover { background: #575757; transition: 0.3s; }
        .main-content { margin-left: 250px; width: calc(100% - 250px); padding: 20px; }
        .dashboard-header { background-color: white; padding: 15px; box-shadow: 0px 0px 5px rgba(0,0,0,0.2); display: flex; justify-content: space-between; align-items: center; }
        .dashboard-header h2 { color: #333; }
        .dashboard-header .back-btn { background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        .dashboard-header .back-btn:hover { background: #0056b3; }
        .user-log-table { width: 100%; background: white; margin-top: 20px; border-radius: 8px; box-shadow: 0px 0px 5px rgba(0,0,0,0.2); text-align: center; border-collapse: collapse; }
        .user-log-table th, .user-log-table td { padding: 12px; border-bottom: 1px solid #ddd; }
        .user-log-table th { background: #83acf1; color: white; }
        .user-log-table tr:hover { background: #f0f0f0; }
        .warning-btn { padding: 8px 12px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; }
        .warning-btn:hover { background: #c82333; }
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
            <h2>Food Log of <?= htmlspecialchars($user_data['name']) ?> (<?= htmlspecialchars($user_email) ?>)</h2>
            <a href="manage_users.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back</a>
        </div>

        <div style="margin-top: 20px; background: #f9f9f9; padding: 15px; border-radius: 8px; box-shadow: 0 0 5px rgba(0,0,0,0.1);">
            <strong>Name:</strong> <?= htmlspecialchars($user_data['name']) ?><br>
            <strong>Email:</strong> <?= htmlspecialchars($user_email) ?><br>
            <strong>Daily Calorie Limit:</strong> <?= htmlspecialchars($user_data['daily_calorie_limit']) ?> kcal
        </div>

        <!-- User Log Table -->
        <table class="user-log-table">
            <tr>
                <th>Log ID</th>
                <th>Food Name</th>
                <th>Quantity</th>
                <th>Total Calories</th>
                <th>Log Time</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['food_name']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?> g</td>
                        <td><?= number_format($row['total_calories'], 2) ?> kcal</td>
                        <td><?= htmlspecialchars($row['log_date']) ?></td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="5">No food log available for today.</td>
                </tr>
            <?php } ?>
        </table>

        <!-- Send Warning Button -->
        <div style="margin-top: 20px;">
            <?php if (!$warning_sent_today) { ?>
                <a href="send_warning.php?user_email=<?= htmlspecialchars($user_email) ?>" class="warning-btn">
                    <i class="fas fa-exclamation-triangle"></i> Send Warning
                </a>
            <?php } else { ?>
                <button class="warning-btn" disabled><i class="fas fa-ban"></i> Warning Already Sent</button>
            <?php } ?>
        </div>
    </div>
</body>
</html>
