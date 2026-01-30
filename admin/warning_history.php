<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Fetch all warnings
$warning_query = "
    SELECT w.id, w.user_email, w.message, w.warning_date, u.name
    FROM warnings w
    JOIN users u ON w.user_email = u.email
    ORDER BY w.warning_date DESC
";
$result = $conn->query($warning_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warning History</title>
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
        .user-log-table { width: 100%; background: white; margin-top: 20px; border-radius: 8px; box-shadow: 0px 0px 5px rgba(0,0,0,0.2); text-align: center; border-collapse: collapse; }
        .user-log-table th, .user-log-table td { padding: 12px; border-bottom: 1px solid #ddd; }
        .user-log-table th { background: #83acf1; color: white; }
        .user-log-table tr:hover { background: #f0f0f0; }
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
            <h2>Warning History</h2>
        </div>

        <!-- Warning History Table -->
        <table class="user-log-table">
            <tr>
                <th>ID</th>
                <th>User Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= htmlspecialchars($row['id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['user_email']) ?></td>
                        <td><?= htmlspecialchars($row['message']) ?></td>
                        <td><?= htmlspecialchars($row['warning_date']) ?></td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="5">No warnings found.</td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
