<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include("../admin/includes/db.php");

$user_email = $_SESSION['user'];

// Fetch past food logs
$stmt = $conn->prepare("
    SELECT f.name, f.food_type, f.proteins_per_100g, f.fats_per_100g, ufl.quantity, ufl.total_calories, ufl.log_date 
    FROM user_food_log ufl
    JOIN food_items f ON ufl.food_id = f.id
    WHERE ufl.user_email = ? AND DATE(ufl.log_date) < CURDATE()
    ORDER BY ufl.log_date DESC
");
if (!$stmt) {
    die("Query Error: " . $conn->error);
}
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Log History</title>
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
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            width: 100%;
            margin: auto;
        }

        h2 {
            color: #28A745;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid #ddd;
            text-align: center;
        }

        th, td {
            padding: 12px;
            font-size: 16px;
            background-color: #fff; /* White row and column background */
        }

        th {
            background-color: #28A745;
            color: white;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .btn-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .btn {
            background: #28A745;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
            font-size: 16px;
        }

        .btn:hover {
            background: #218838;
        }

        /* Notification Icon */
        .notification {
            position: relative;
            margin-left: 15px;
        }

        .notification a {
            color: white;
            text-decoration: none;
        }

        .notification i {
            font-size: 20px;
        }

        .notification .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            padding: 5px 8px;
            border-radius: 50%;
            font-size: 12px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <h1>Food Log History</h1>
        <a href="logout.php" class="logout-btn"><i class="fa fa-sign-out"></i> Logout</a>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
    <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="food_log.php"><i class="fas fa-utensils"></i> Log Food</a></li>
            <li><a href="view_food_log.php"><i class="fas fa-list"></i> View Food Log</a></li>
            <li class="active"><a href="history.php"><i class="fas fa-history"></i> Food Log History</a></li>
            <li><a href="profile.php"><i class="fa fa-user"></i> Profile</a></li>
            <li><a href="recommendations.php"><i class="fa fa-leaf"></i> Food Recommendations</a></li>
            <li><a href="warnings.php"><i class="fas fa-bell"></i> View Warnings</a></li>
            <li><a href="warning_history.php"><i class="fas fa-history"></i> Warning History</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <h2>Past Food Logs</h2>

            <table>
                <tr>
                    <th>Food Item</th>
                    <th>Food Type</th>
                    <th>Proteins (g)</th>
                    <th>Fats (g)</th>
                    <th>Quantity (g)</th>
                    <th>Calories (kcal)</th>
                    <th>Logged On</th>
                </tr>
                <?php if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= ucfirst(htmlspecialchars($row['food_type'])) ?></td>
                            <td><?= htmlspecialchars($row['proteins_per_100g']) ?> g</td>
                            <td><?= htmlspecialchars($row['fats_per_100g']) ?> g</td>
                            <td><?= htmlspecialchars($row['quantity']) ?> g</td>
                            <td><?= htmlspecialchars($row['total_calories']) ?> kcal</td>
                            <td><?= htmlspecialchars($row['log_date']) ?></td>
                        </tr>
                    <?php }
                } else { ?>
                    <tr>
                        <td colspan="7">No past food logs found.</td>
                    </tr>
                <?php } ?>
            </table>

            <!-- Button Container -->
            <div class="btn-container">
                <a href="view_food_log.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Food Log</a>
                <a href="dashboard.php" class="btn"><i class="fas fa-home"></i> Back to Dashboard</a>
            </div>
        </div>
    </div>

</body>
</html>
