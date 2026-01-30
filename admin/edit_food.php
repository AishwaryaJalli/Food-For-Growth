<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Check if food ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: manage_food.php?error=NoFoodID");
    exit();
}

$food_id = intval($_GET['id']);

// Fetch existing food details
$stmt = $conn->prepare("SELECT * FROM food_items WHERE id = ?");
$stmt->bind_param("i", $food_id);
$stmt->execute();
$result = $stmt->get_result();
$food = $result->fetch_assoc();

// If food not found, redirect
if (!$food) {
    header("Location: manage_food.php?error=FoodNotFound");
    exit();
}

// Handle Form Submission for Updating Food
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_food'])) {
    $name = trim($_POST['name']);
    $calories = intval($_POST['calories']);
    $carbs = floatval($_POST['carbs']);
    $proteins = floatval($_POST['proteins']);
    $fats = floatval($_POST['fats']);
    $nutrition_info = trim($_POST['nutrition_info']);

    if (!empty($name) && $calories >= 0) {
        $stmt = $conn->prepare("UPDATE food_items SET name=?, calories_per_100g=?, carbs_per_100g=?, proteins_per_100g=?, fats_per_100g=?, nutrition_info=? WHERE id=?");

        if (!$stmt) {
            die("SQL Error: " . $conn->error);
        }

        $stmt->bind_param("sddddsi", $name, $calories, $carbs, $proteins, $fats, $nutrition_info, $food_id);
        if ($stmt->execute()) {
            echo "<script>
                alert('✅ Food item updated successfully!');
                window.location.href = 'manage_food.php';
            </script>";
            exit();
        } else {
            $error = "❌ Error updating food item.";
        }
    } else {
        $error = "⚠️ All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Food</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { display: flex; height: 100vh; background: url('assets/1.jpg') no-repeat center center fixed; background-size: cover; }

        /* Sidebar */
        .sidebar { width: 250px; background-color: #333; color: white; padding-top: 20px; position: fixed; height: 100%; }
        .sidebar h2 { text-align: center; color: #83acf1; }
        .sidebar ul { list-style: none; padding: 0; }
        .sidebar ul li { padding: 15px; text-align: left; border-bottom: 1px solid #444; }
        .sidebar ul li a { color: white; text-decoration: none; font-size: 18px; display: flex; align-items: center; }
        .sidebar ul li a i { margin-right: 10px; font-size: 20px; }
        .sidebar ul li:hover { background: #575757; transition: 0.3s; }

        /* Main Content */
        .main-content { margin-left: 250px; width: calc(100% - 250px); padding: 20px; }
        .dashboard-header { background-color: white; padding: 15px; box-shadow: 0px 0px 5px rgba(0,0,0,0.2); display: flex; justify-content: space-between; align-items: center; }
        .dashboard-header h2 { color: #333; }
        .logout-btn { background: #ff4d4d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        .logout-btn:hover { background: #cc0000; }

        /* Form */
        .form-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 5px rgba(0,0,0,0.2); width: 50%; margin: 20px auto; text-align: center; }
        .form-container input, .form-container textarea, .form-container button { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        .form-container button { background-color: #83acf1; color: white; cursor: pointer; font-size: 16px; }
        .form-container button:hover { background-color: #5a8de7; }

        /* Error & Success Messages */
        .error, .success { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .error { background-color: #ff4d4d; color: white; }
        .success { background-color: #28a745; color: white; }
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
            <h2>Edit Food Item</h2>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <!-- Edit Food Form -->
        <div class="form-container">
            <h3>Edit Food Details</h3>

            <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

            <form method="post">
                <input type="text" name="name" value="<?= htmlspecialchars($food['name']) ?>" placeholder="Food Name" required>
                <input type="number" name="calories" value="<?= $food['calories_per_100g'] ?>" placeholder="Calories per 100g" required>
                <input type="number" step="0.1" name="carbs" value="<?= $food['carbs_per_100g'] ?>" placeholder="Carbs per 100g" required>
                <input type="number" step="0.1" name="proteins" value="<?= $food['proteins_per_100g'] ?>" placeholder="Proteins per 100g" required>
                <input type="number" step="0.1" name="fats" value="<?= $food['fats_per_100g'] ?>" placeholder="Fats per 100g" required>
                <textarea name="nutrition_info" placeholder="Nutrition Information" required><?= htmlspecialchars($food['nutrition_info']) ?></textarea>
                <button type="submit" name="update_food"><i class="fas fa-save"></i> Update Food</button>
            </form>
        </div>
    </div>

</body>
</html>
