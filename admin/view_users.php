<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Fetch all users from the users table
$sql = "SELECT id, name, email, diet_preference, daily_calorie_limit, category, age, activity_level, calorie_limit FROM users";
$result = $conn->query($sql);

// Check for query success
if (!$result) {
    die("Error fetching users: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        
        body { display: flex; height: 100vh; background: url('assets/1.jpg') no-repeat center center fixed; background-size: cover; }
        .sidebar { width: 250px; background-color: #333; color: white; padding-top: 20px; position: fixed; height: 100%; }
        .sidebar h2 { text-align: center; color: #83acf1; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { padding: 15px; text-align: left; border-bottom: 1px solid #444; }
        .sidebar ul li a { color: white; text-decoration: none; font-size: 18px; display: flex; align-items: center; }
        .sidebar ul li:hover { background: #575757; transition: 0.3s; }
        .main-content { margin-left: 250px; width: calc(100% - 250px); padding: 20px; text-align: center; }
        .user-table { width: 100%; background: white; margin-top: 20px; border-radius: 8px; text-align: center; }
        .user-table th, .user-table td { padding: 12px; border-bottom: 1px solid #ddd; }
        .user-table th { background: #83acf1; color: white; }
        .user-table tr:hover { background: #f0f0f0; }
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
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <h2>View All Users</h2>

        <!-- User List Table -->
        <table class="user-table" border="1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Diet Preference</th>
                <th>Daily Calorie Limit</th>
                <th>Category</th>
                <th>Age</th>
                <th>Activity Level</th>
                <th>Calorie Limit</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['diet_preference']) ?></td>
                        <td><?= $row['daily_calorie_limit'] ?></td>
                        <td><?= htmlspecialchars($row['category']) ?></td>
                        <td><?= $row['age'] ?></td>
                        <td><?= htmlspecialchars($row['activity_level']) ?></td>
                        <td><?= $row['calorie_limit'] ?></td>
                    </tr>
                <?php }
            } else { ?>
                <tr><td colspan="9">No users found.</td></tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
