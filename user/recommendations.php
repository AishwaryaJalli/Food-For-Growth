<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include("../admin/includes/db.php");

$user_email = $_SESSION['user'];

// Get user dietary preference
$stmt = $conn->prepare("SELECT diet_preference FROM users WHERE email = ?");
$stmt->bind_param("s", $user_email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$diet_preference = $user['diet_preference'];

// Define default food recommendations
$recommendations = [
    "Vegetarian" => ["🥜 Almonds", "🥬 Spinach", "🥦 Broccoli", "🍚 Quinoa", "🌱 Chia Seeds"],
    "Non-Vegetarian" => ["🍗 Chicken Breast", "🥚 Eggs", "🐟 Salmon", "🐠 Tuna", "🥛 Greek Yogurt"],
    "Vegan" => ["🍛 Tofu", "🍲 Lentils", "🥑 Avocado", "🥜 Nuts", "🫘 Chickpeas"]
];

$foods = $recommendations[$diet_preference] ?? [];

// Fetch admin-sent recommendations and warnings
$recommendation_query = "
    SELECT recommendation FROM admin_recommendation 
    WHERE user_email = ?
    ORDER BY id DESC
    LIMIT 5
";
$stmt = $conn->prepare($recommendation_query);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$recommendation_result = $stmt->get_result();

$admin_recommendations = [];
while ($row = $recommendation_result->fetch_assoc()) {
    $admin_recommendations[] = $row['recommendation'];
}

// Fetch the latest warning if any
$warning_query = "
    SELECT message, warning_date FROM warnings
    WHERE user_email = ?
    ORDER BY id DESC
    LIMIT 1
";
$stmt = $conn->prepare($warning_query);
$stmt->bind_param("s", $user_email);
$stmt->execute();
$warning_result = $stmt->get_result();
$warning_data = $warning_result->fetch_assoc();

$warning_message = $warning_data['message'] ?? "No warnings.";
$warning_date = $warning_data['warning_date'] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Recommendations</title>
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
            font-size: 22px;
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
            background: #155724; /* Restored Green Background */
            color: white;
            height: calc(100vh - 60px);
            padding: 20px;
            position: fixed;
            top: 60px;
            left: 0;
            overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #28A745;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            padding: 12px 15px;
            font-size: 18px;
            display: flex;
            align-items: center;
            cursor: pointer;
            border-radius: 5px;
        }

        .sidebar ul li i {
            margin-right: 10px;
        }

        .sidebar ul li a {
            text-decoration: none;
            color: white;
            width: 100%;
            display: flex;
            align-items: center;
        }

        /* Keep hover and active background as green */
        .sidebar ul li:hover, .sidebar .active {
            background: #28A745;
            color: white;
        }

        /* Main Content */
        .main-content {
            margin-left: 270px;
            width: calc(100% - 270px);
            padding: 80px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            height: calc(100vh - 60px);
            overflow-y: auto;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 600px;
            width: 100%;
        }

        h2 {
            color: #28A745;
            margin-bottom: 15px;
        }

        p {
            font-size: 18px;
            color: #155724;
            font-weight: bold;
        }

        ul {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }

        ul li {
            background: #28A745;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin: 8px 0;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .warning-box {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border: 1px solid #f5c6cb;
            border-radius: 5px;
            margin-top: 20px;
        }

        .recommendation-box {
            background: #e2f3e9;
            color: #155724;
            padding: 15px;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin-top: 20px;
        }

        .btn {
            display: block;
            background: #28A745;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 10px;
            text-align: center;
            font-size: 16px;
            text-decoration: none;
        }

        .btn:hover {
            background: #218838;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <h1>Food Recommendations</h1>
        <a href="logout.php" class="logout-btn"><i class="fa fa-sign-out"></i> Logout</a>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>User Panel</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="food_log.php"><i class="fas fa-utensils"></i> Log Food</a></li>
            <li><a href="view_food_log.php"><i class="fas fa-list"></i> View Food Log</a></li>
            <li><a href="history.php"><i class="fas fa-history"></i> View History</a></li>
            <li><a href="profile.php"><i class="fa fa-user"></i> Profile</a></li>
            <li class="active"><a href="recommendations.php"><i class="fa fa-leaf"></i> Food Recommendations</a></li>
            <li><a href="warnings.php"><i class="fas fa-bell"></i> View Warnings</a></li>
            <li><a href="warning_history.php"><i class="fas fa-history"></i> Warning History</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <h2>Food Recommendations</h2>
            <p>Your dietary preference: <strong><?php echo htmlspecialchars($diet_preference); ?></strong></p>
            
            <?php if (!empty($foods)): ?>
                <ul>
                    <?php foreach ($foods as $food): ?>
                        <li><?php echo $food; ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p style="color: red;">No recommendations available for your preference.</p>
            <?php endif; ?>

            <!-- Admin-Sent Recommendations -->
            <?php if (!empty($admin_recommendations)): ?>
                <div class="recommendation-box">
                    <h3>Admin-Suggested Recommendations</h3>
                    <ul>
                        <?php foreach ($admin_recommendations as $admin_food): ?>
                            <li><?php echo htmlspecialchars($admin_food); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Latest Warning -->
            <div class="warning-box">
                <h3>Latest Warning</h3>
                <p><?php echo htmlspecialchars($warning_message); ?></p>
                <?php if (!empty($warning_date)): ?>
                    <small>Sent on: <?php echo date("d M Y, h:i A", strtotime($warning_date)); ?></small>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>
</html>
