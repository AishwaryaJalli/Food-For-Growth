<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include("../admin/includes/db.php");

$user_email = $_SESSION['user'];

// Fetch user details
$query = $conn->prepare("SELECT name, email, diet_preference, category, age, activity_level, daily_calorie_limit FROM users WHERE email = ?");
$query->bind_param("s", $user_email);
$query->execute();
$result = $query->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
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
            background: #155724; /* Dark Green */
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
            cursor: pointer;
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
            text-align: center;
            max-width: 400px;
            width: 100%;
        }

        h2 {
            color: #28A745;
            margin-bottom: 15px;
        }

        .profile-info {
            text-align: left;
            margin-bottom: 15px;
        }

        .profile-info p {
            font-size: 16px;
            margin: 10px 0;
            color: #333;
        }

        .profile-info strong {
            color: #155724;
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
            text-decoration: none;
            text-align: center;
            font-size: 16px;
        }

        .btn:hover {
            background: #218838;
        }

        .delete-btn {
            background: #ff4d4d;
        }

        .delete-btn:hover {
            background: #cc0000;
        }

        .success-message {
            color: green;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <h1>User Profile</h1>
        <a href="logout.php" class="logout-btn"><i class="fa fa-sign-out"></i> Logout</a>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        
    <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="food_log.php"><i class="fas fa-utensils"></i> Log Food</a></li>
            <li><a href="view_food_log.php"><i class="fas fa-list"></i> View Food Log</a></li>
            <li><a href="history.php"><i class="fas fa-history"></i> Food log History</a></li>
            <li class="active"><a href="profile.php"><i class="fa fa-user"></i> Profile</a></li>
            <li><a href="recommendations.php"><i class="fa fa-leaf"></i> Food Recommendations</a></li>
            <li><a href="warnings.php"><i class="fas fa-bell"></i> View Warnings</a></li>
            <li><a href="warning_history.php"><i class="fas fa-history"></i> Warning History</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="container">
            <h2>Your Profile</h2>

            <?php if (isset($_SESSION['success_message'])): ?>
                <p class="success-message"><?= $_SESSION['success_message']; ?></p>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <div class="profile-info">
                <p><strong>Name:</strong> <?= htmlspecialchars($user['name']); ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>
                <p><strong>Diet Preference:</strong> <?= htmlspecialchars($user['diet_preference']); ?></p>
                <p><strong>Category:</strong> <?= htmlspecialchars(ucwords(str_replace("_", " ", $user['category']))); ?></p>
                <p><strong>Age:</strong> <?= htmlspecialchars($user['age']); ?> years</p>
                <p><strong>Activity Level:</strong> <?= htmlspecialchars(ucwords(str_replace("_", " ", $user['activity_level']))); ?></p>
                <p><strong>Daily Calorie Limit:</strong> <?= htmlspecialchars($user['daily_calorie_limit']); ?> kcal</p>
            </div>

            <a href="edit_profile.php" class="btn"><i class="fa fa-edit"></i> Edit Profile</a>
            <a href="delete_account.php" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone!');">
                <i class="fa fa-trash"></i> Delete Account
            </a>
            <a href="dashboard.php" class="btn"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>

</body>
</html>
