<?php
session_start();
include("../admin/includes/db.php");

// Function to get Calorie Limit
function getCalorieLimit($category, $age, $activity_level) {
    $calories = 2000;

    switch ($category) {
        case 'adult_male':
            $calories = ($age <= 30) ? ($activity_level == 'sedentary' ? 2400 : ($activity_level == 'moderately_active' ? 2600 : 3000)) :
                        (($age <= 50) ? ($activity_level == 'sedentary' ? 2200 : ($activity_level == 'moderately_active' ? 2400 : 2800)) :
                                        ($activity_level == 'sedentary' ? 2000 : ($activity_level == 'moderately_active' ? 2200 : 2600)));
            break;

        case 'adult_female':
            $calories = ($age <= 30) ? ($activity_level == 'sedentary' ? 1800 : ($activity_level == 'moderately_active' ? 2000 : 2400)) :
                        (($age <= 50) ? ($activity_level == 'sedentary' ? 1800 : ($activity_level == 'moderately_active' ? 2000 : 2200)) :
                                        ($activity_level == 'sedentary' ? 1600 : ($activity_level == 'moderately_active' ? 1800 : 2000)));
            break;

        default:
            $calories = 2000;
            break;
    }
    return $calories;
}

// Registration Process
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $diet_preference = $_POST['diet_preference'];
    $category = $_POST['category'];
    $age = intval($_POST['age']);
    $activity_level = $_POST['activity_level'];

    // Get Calorie Limit
    $calorie_limit = getCalorieLimit($category, $age, $activity_level);

    // Check if Email Already Exists
    $check_email = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $result = $check_email->get_result();

    if ($result->num_rows > 0) {
        $error = "Email already exists!";
    } else {
        // Insert User Data
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, diet_preference, category, age, activity_level, calorie_limit) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssi", $name, $email, $password, $diet_preference, $category, $age, $activity_level, $calorie_limit);

        if ($stmt->execute()) {
            echo "<script>
                    alert('Registration successful! Your daily calorie limit is $calorie_limit kcal.');
                    window.location.href = '../login.php';
                  </script>";
            exit();
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        /* Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        body {
            background: url('reg1.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }

        /* Navbar */
        .navbar {
            background: rgba(0, 0, 0, 0.8);
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: #f0a500;
            text-decoration: none;
            margin: 0 15px;
            font-size: 18px;
            transition: color 0.3s;
        }
        .navbar a:hover {
            color: #fff;
        }

        /* Registration Container */
        .register-container {
            background: rgba(0, 0, 0, 0.7);
            padding: 20px 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.5);
            width: 350px;
            text-align: center;
            margin: 50px auto;
            animation: slideIn 1s ease-in-out;
        }
        .register-container h2 {
            color: #f0a500;
            margin-bottom: 20px;
        }
        .register-container input, .register-container select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.9);
        }
        .register-container button {
            background: #f0a500;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            transition: background 0.3s;
        }
        .register-container button:hover {
            background: #d48806;
        }
        .error {
            color: red;
            margin-bottom: 10px;
        }
        .register-container p {
            margin-top: 10px;
        }
        .register-container a {
            color: #f0a500;
            text-decoration: none;
        }
        .register-container a:hover {
            text-decoration: underline;
        }

        /* Animation */
        @keyframes slideIn {
            0% {
                opacity: 0;
                transform: translateY(-30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

    <!-- Navigation Bar -->
    <div class="navbar">
        <div class="logo">
            <a href="../index.php"><i class="fa fa-leaf"></i> Food for Growth</a>
        </div>
        <div class="nav-links">
            <a href="../mdashboard.php"><i class="fa fa-home"></i> Home</a>
        </div>
    </div>

    <!-- Registration Form -->
    <div class="register-container">
        <h2><i class="fa fa-user-plus"></i> Register</h2>
        <?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <!-- Category and Age Inputs -->
            <select name="category" required>
                <option value="">Select Your Category</option>
                <option value="adult_male">Adult Males</option>
                <option value="adult_female">Adult Females</option>
                <option value="children_boys">Children (4–13 years) Boys</option>
                <option value="children_girls">Children (4–13 years) Girls</option>
                <option value="teen_boys">Teenagers (14–18 years) Boys</option>
                <option value="teen_girls">Teenagers (14–18 years) Girls</option>
                <option value="elderly_male">Elderly (above 65 years) Males</option>
                <option value="elderly_female">Elderly (above 65 years) Females</option>
            </select>
            <input type="number" name="age" placeholder="Enter Your Age" min="4" max="100" required>

            <select name="activity_level" required>
                <option value="sedentary">Sedentary</option>
                <option value="moderately_active">Moderately Active</option>
                <option value="active">Active</option>
            </select>

            <select name="diet_preference" required>
                <option value="">Select Dietary Preference</option>
                <option value="Vegetarian">Vegetarian</option>
                <option value="Non-Vegetarian">Non-Vegetarian</option>
                <option value="Vegan">Vegan</option>
            </select>
            <button type="submit"><i class="fa fa-paper-plane"></i> Register</button>
        </form>
        <p>Already have an account? <a href="../login.php"><i class="fa fa-sign-in-alt"></i> Login here</a></p>
    </div>

</body>
</html>
