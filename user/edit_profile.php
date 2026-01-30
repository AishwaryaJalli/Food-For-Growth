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

// Update profile
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $diet_preference = trim($_POST['diet_preference']);
    $category = trim($_POST['category']);
    $age = intval($_POST['age']);
    $activity_level = trim($_POST['activity_level']);
    $calorie_limit = intval($_POST['calorie_limit']);

    if (!empty($name) && !empty($email) && !empty($diet_preference) && !empty($category) && $age > 0 && !empty($activity_level) && $calorie_limit > 0) {
        $update_query = $conn->prepare("UPDATE users SET name = ?, email = ?, diet_preference = ?, category = ?, age = ?, activity_level = ?, daily_calorie_limit = ? WHERE email = ?");
        $update_query->bind_param("ssssisis", $name, $email, $diet_preference, $category, $age, $activity_level, $calorie_limit, $user_email);

        if ($update_query->execute()) {
            $_SESSION['user'] = $email; // Update session if email changes
            $_SESSION['success_message'] = "Profile updated successfully!";
            header("Location: profile.php");
            exit();
        } else {
            $error_message = "Error updating profile!";
        }
    } else {
        $error_message = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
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

        form {
            text-align: left;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-weight: bold;
            display: block;
            color: #155724;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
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

        .error-message {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <h1>Edit Profile</h1>
        <a href="logout.php" class="logout-btn"><i class="fa fa-sign-out"></i> Logout</a>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>User Panel</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="food_log.php"><i class="fas fa-utensils"></i> Log Food</a></li>
            <li><a href="view_food_log.php"><i class="fas fa-list"></i> View Food Log</a></li>
            <li><a href="history.php"><i class="fas fa-history"></i> Food Log History</a></li>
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
            <h2>Edit Profile</h2>

            <?php if (isset($error_message)): ?>
                <p class="error-message"><?= $error_message; ?></p>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address:</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="diet_preference">Diet Preference:</label>
                    <select id="diet_preference" name="diet_preference" required>
                        <option value="vegetarian" <?= $user['diet_preference'] == 'vegetarian' ? 'selected' : ''; ?>>Vegetarian</option>
                        <option value="vegan" <?= $user['diet_preference'] == 'vegan' ? 'selected' : ''; ?>>Vegan</option>
                        <option value="keto" <?= $user['diet_preference'] == 'keto' ? 'selected' : ''; ?>>Keto</option>
                        <option value="non_vegetarian" <?= $user['diet_preference'] == 'non_vegetarian' ? 'selected' : ''; ?>>Non-Vegetarian</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="category">Category:</label>
                    <select id="category" name="category" required>
                        <option value="general" <?= $user['category'] == 'general' ? 'selected' : ''; ?>>General</option>
                        <option value="athlete" <?= $user['category'] == 'athlete' ? 'selected' : ''; ?>>Athlete</option>
                        <option value="weight_loss" <?= $user['category'] == 'weight_loss' ? 'selected' : ''; ?>>Weight Loss</option>
                        <option value="weight_gain" <?= $user['category'] == 'weight_gain' ? 'selected' : ''; ?>>Weight Gain</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="age">Age:</label>
                    <input type="number" id="age" name="age" value="<?= htmlspecialchars($user['age']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="activity_level">Activity Level:</label>
                    <select id="activity_level" name="activity_level" required>
                        <option value="sedentary" <?= $user['activity_level'] == 'sedentary' ? 'selected' : ''; ?>>Sedentary</option>
                        <option value="moderate" <?= $user['activity_level'] == 'moderate' ? 'selected' : ''; ?>>Moderate</option>
                        <option value="active" <?= $user['activity_level'] == 'active' ? 'selected' : ''; ?>>Active</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="calorie_limit">Daily Calorie Limit:</label>
                    <input type="number" id="calorie_limit" name="calorie_limit" value="<?= htmlspecialchars($user['daily_calorie_limit']); ?>" required>
                </div>

                <button type="submit" class="btn"><i class="fa fa-save"></i> Save Changes</button>
            </form>

            <a href="profile.php" class="btn"><i class="fa fa-arrow-left"></i> Cancel</a>
        </div>
    </div>

</body>
</html>
