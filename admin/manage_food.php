<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Check if database connection is successful
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch Food Items
$result = $conn->query("SELECT * FROM food_items");

// Classify food type based on name
function classifyFoodType($food_name) {
    $food_name = strtolower($food_name);
    $veg_keywords = ['paneer', 'dal', 'vegetable', 'tofu', 'potato', 'mushroom', 'curry'];
    $non_veg_keywords = ['chicken', 'fish', 'meat', 'beef', 'mutton', 'egg'];
    $fruit_keywords = ['apple', 'banana', 'orange', 'mango', 'grape', 'pineapple'];
    $dry_fruit_keywords = ['almond', 'cashew', 'walnut', 'raisins', 'pistachio', 'dates'];

    foreach ($non_veg_keywords as $item) {
        if (strpos($food_name, $item) !== false) {
            return 'Non-Veg';
        }
    }
    foreach ($fruit_keywords as $item) {
        if (strpos($food_name, $item) !== false) {
            return 'Fruits';
        }
    }
    foreach ($dry_fruit_keywords as $item) {
        if (strpos($food_name, $item) !== false) {
            return 'Dry-Fruits';
        }
    }
    return 'Veg';
}

// Get Food Data from API
function getFoodDataFromAPI($food_name) {
    $url = "https://world.openfoodfacts.org/cgi/search.pl?search_terms=" . urlencode($food_name) . "&search_simple=1&json=1";
    $response = @file_get_contents($url);

    if ($response === FALSE) {
        return false;
    }

    $data = json_decode($response, true);

    if (isset($data['products']) && count($data['products']) > 0) {
        $product = $data['products'][0];
        $name = $product['product_name'] ?? 'Unknown';
        $food_type = classifyFoodType($name);

        return [
            'name' => $name,
            'calories' => $product['nutriments']['energy-kcal_100g'] ?? 0,
            'carbs' => $product['nutriments']['carbohydrates_100g'] ?? 0,
            'proteins' => $product['nutriments']['proteins_100g'] ?? 0,
            'fats' => $product['nutriments']['fat_100g'] ?? 0,
            'food_type' => $food_type,
            'nutrition_info' => isset($product['ingredients_text'])
                ? (strlen($product['ingredients_text']) > 100
                    ? substr($product['ingredients_text'], 0, 100) . '...'
                    : $product['ingredients_text'])
                : 'No additional info available.'
        ];
    }
    return false;
}

// Add Food using API
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['fetch_food'])) {
    $food_name = trim($_POST['food_name']);
    $food_data = getFoodDataFromAPI($food_name);

    if ($food_data) {
        $stmt = $conn->prepare("INSERT INTO food_items (name, calories_per_100g, carbs_per_100g, proteins_per_100g, fats_per_100g, food_type, nutrition_info) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "sddddss",
            $food_data['name'],
            $food_data['calories'],
            $food_data['carbs'],
            $food_data['proteins'],
            $food_data['fats'],
            $food_data['food_type'],
            $food_data['nutrition_info']
        );
        if ($stmt->execute()) {
            header("Location: manage_food.php?message=added");
            exit();
        } else {
            $error = "Error adding food item.";
        }
    } else {
        $error = "❌ Food not found or invalid name.";
    }
}

// Manually Add Food
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_food'])) {
    $name = trim($_POST['name']);
    $calories = intval($_POST['calories']);
    $carbs = floatval($_POST['carbs']);
    $proteins = floatval($_POST['proteins']);
    $fats = floatval($_POST['fats']);
    $nutrition_info = trim($_POST['nutrition_info']);
    $food_type = $_POST['food_type'];

    if (!empty($name) && $calories >= 0) {
        $stmt = $conn->prepare("INSERT INTO food_items (name, calories_per_100g, carbs_per_100g, proteins_per_100g, fats_per_100g, food_type, nutrition_info) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param(
            "sddddss",
            $name,
            $calories,
            $carbs,
            $proteins,
            $fats,
            $food_type,
            $nutrition_info
        );
        if ($stmt->execute()) {
            header("Location: manage_food.php?message=added");
            exit();
        } else {
            $error = "Error adding food item.";
        }
    } else {
        $error = "All fields are required.";
    }
}

// Delete Food Item
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM food_items WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage_food.php?message=deleted");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Food</title>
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
        .form-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0px 0px 5px rgba(0,0,0,0.2); width: 50%; margin: 20px auto; text-align: center; }
        .form-container input, .form-container select, .form-container textarea, .form-container button { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        .form-container button { background-color: #83acf1; color: white; cursor: pointer; }
        .form-container button:hover { background-color: #5a8de7; }
        .food-table { width: 100%; background: white; margin-top: 20px; border-radius: 8px; text-align: center; }
        .food-table th, .food-table td { padding: 12px; border-bottom: 1px solid #ddd; }
        .food-table th { background: #83acf1; color: white; }
        .food-table tr:hover { background: #f0f0f0; }
        .edit-btn, .delete-btn { padding: 5px 10px; text-decoration: none; border-radius: 5px; display: block; margin-top: 5px; }
        .delete-btn { background: red; color: white; }
        .edit-btn { background: #4caf50; color: white; }
        .action-btn-container { display: flex; flex-direction: column; align-items: center; }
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
        <h2>Manage Food Items</h2>

        <!-- Add Food Form (API) -->
        <div class="form-container">
            <h3>Fetch Food Info</h3>
            <form method="post">
                <input type="text" name="food_name" placeholder="Enter Food Name" required>
                <button type="submit" name="fetch_food">Fetch & Add Food</button>
            </form>
        </div>

        <!-- Add Food Manually -->
        <div class="form-container">
            <h3>Add Food Manually</h3>
            <form method="post">
                <input type="text" name="name" placeholder="Food Name" required>
                <input type="number" name="calories" placeholder="Calories per 100g" required>
                <input type="number" step="0.1" name="carbs" placeholder="Carbs per 100g" required>
                <input type="number" step="0.1" name="proteins" placeholder="Proteins per 100g" required>
                <input type="number" step="0.1" name="fats" placeholder="Fats per 100g" required>
                <select name="food_type" required>
                    <option value="Veg">Veg</option>
                    <option value="Non-Veg">Non-Veg</option>
                    <option value="Fruits">Fruits</option>
                    <option value="Dry-Fruits">Dry-Fruits</option>
                </select>
                <textarea name="nutrition_info" placeholder="Nutrition Information"></textarea>
                <button type="submit" name="add_food">Add Food Manually</button>
            </form>
        </div>

        <!-- Food List Table -->
        <table class="food-table" border="1">
            <tr><th>ID</th><th>Name</th><th>Calories</th><th>Carbs</th><th>Proteins</th><th>Fats</th><th>Type</th><th>Nutrition Info</th><th>Actions</th></tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= $row['calories_per_100g'] ?> kcal</td>
                    <td><?= $row['carbs_per_100g'] ?> g</td>
                    <td><?= $row['proteins_per_100g'] ?> g</td>
                    <td><?= $row['fats_per_100g'] ?> g</td>
                    <td><?= htmlspecialchars($row['food_type']) ?></td>
                    <td><?= htmlspecialchars($row['nutrition_info']) ?></td>
                    <td class="action-btn-container">
                        <a href="manage_food.php?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure?')">Delete</a>
                        <a href="edit_food.php?id=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <!-- Success Message Pop-up -->
    <?php if (isset($_GET['message']) && $_GET['message'] == 'added') { ?>
        <script>
            alert("✅ Food item added successfully!");
        </script>
    <?php } ?>
</body>
</html>
