<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include("../admin/includes/db.php");

$user_email = $_SESSION['user'];

// Check if POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $food_id = intval($_POST['food_id']);
    $quantity = floatval($_POST['quantity']);

    if ($food_id <= 0 || $quantity <= 0) {
        die("Error: Invalid input. Please select a food item and enter a valid quantity.");
    }

    // Get Food Calories
    $stmt = $conn->prepare("SELECT calories_per_100g FROM food_items WHERE id = ?");
    $stmt->bind_param("i", $food_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        die("Error: Food item not found.");
    }

    $food = $result->fetch_assoc();
    $calories_per_100g = $food['calories_per_100g'];

    // Calculate Total Calories
    $total_calories = ($calories_per_100g / 100) * $quantity;

    // Insert Food Log
    $insert_stmt = $conn->prepare("INSERT INTO user_food_log (user_email, food_id, quantity, total_calories, log_date) VALUES (?, ?, ?, ?, NOW())");
    $insert_stmt->bind_param("siid", $user_email, $food_id, $quantity, $total_calories);

    if ($insert_stmt->execute()) {
        header("Location: view_food_log.php?success=1");
        exit();
    } else {
        die("Error inserting food log: " . $conn->error);
    }
}
?>
