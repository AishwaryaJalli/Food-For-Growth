<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include("../admin/includes/db.php");

$user_email = $_SESSION['user'];

// Fetch User Data
$user_query = "SELECT diet_preference FROM users WHERE email = ?";
$user_stmt = $conn->prepare($user_query);
$user_stmt->bind_param("s", $user_email);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$user_data = $user_result->fetch_assoc();

if (!$user_data) {
    die("Error fetching user data.");
}

$diet_preference = $user_data['diet_preference'];

// Get Food Based on Diet Preference
if ($diet_preference == 'Vegetarian') {
    $food_query = "SELECT * FROM food_items WHERE food_type IN ('veg', 'fruits', 'dry_fruits')";
} else {
    $food_query = "SELECT * FROM food_items";
}

$food_result = $conn->query($food_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Your Food</title>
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
            max-width: 500px;
            width: 100%;
        }

        h2 {
            color: #28A745;
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
            text-align: left;
        }

        select, input, button {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            background: #28A745;
            color: white;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background: #218838;
        }

        .calorie-result {
            margin-top: 10px;
            font-size: 18px;
            color: #dc3545;
        }

        .btn {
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

    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <h1>Log Your Food</h1>
        <a href="logout.php" class="logout-btn"><i class="fa fa-sign-out"></i> Logout</a>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        
    <ul>
            <li><a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li class="active"><a href="food_log.php"><i class="fas fa-utensils"></i> Log Food</a></li>
            <li><a href="view_food_log.php"><i class="fas fa-list"></i> View Food Log</a></li>
            <li><a href="history.php"><i class="fas fa-history"></i> Food Log History</a></li>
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
            <h2>Log Your Food Intake</h2>
            <form action="save_food_log.php" method="POST" onsubmit="return confirm('Are you sure you want to log this food?');">
                <label for="food_item">Select Food:</label>
                <select id="food_item" name="food_id" required onchange="calculateCalories()">
                    <option value="">-- Select Food --</option>
                    <?php while ($row = $food_result->fetch_assoc()) { ?>
                        <option value="<?= $row['id'] ?>" data-calories="<?= $row['calories_per_100g'] ?>">
                            <?= htmlspecialchars($row['name']) ?> (<?= ucfirst(htmlspecialchars($row['food_type'])) ?>)
                        </option>
                    <?php } ?>
                </select>

                <label for="quantity">Enter Quantity (g):</label>
                <input type="number" id="quantity" name="quantity" min="1" required oninput="calculateCalories()">

                <p class="calorie-result" id="calorie_result">Total Calories: 0 kcal</p>

                <button type="submit"><i class="fas fa-save"></i> Log Food</button>
                <a href="dashboard.php" class="btn"><i class="fa fa-arrow-left"></i> Back to Dashboard</a>
            </form>
        </div>
    </div>

    <script>
        function calculateCalories() {
            var food = document.getElementById("food_item");
            var selectedOption = food.options[food.selectedIndex];
            var caloriesPer100g = parseFloat(selectedOption.getAttribute("data-calories"));
            var quantity = parseFloat(document.getElementById("quantity").value);

            if (!isNaN(quantity) && quantity > 0) {
                var totalCalories = (caloriesPer100g / 100) * quantity;
                document.getElementById("calorie_result").innerText = "Total Calories: " + totalCalories.toFixed(2) + " kcal";
            } else {
                document.getElementById("calorie_result").innerText = "Enter a valid quantity.";
            }
        }
    </script>

</body>
</html>
