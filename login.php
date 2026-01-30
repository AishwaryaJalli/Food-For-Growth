<?php
session_start();
include("includes/db.php");  // Include database connection

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check Admin Table
    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $adminResult = $stmt->get_result();

    if ($adminResult->num_rows == 0) {
        $error = "Admin email not found!";
    } elseif ($adminResult->num_rows == 1) {
        $admin = $adminResult->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin'] = $admin['email'];
            header("Location: admin/dashboard.php"); // Redirect to admin dashboard
            exit();
        } else {
            $error = "Incorrect admin password!";
        }
    }

    // Check Users Table
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $userResult = $stmt->get_result();

    if ($userResult->num_rows == 1) {
        $user = $userResult->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user['email'];
            header("Location: user/dashboard.php"); // Redirect to user dashboard
            exit();
        } else {
            $error = "Incorrect user password!";
        }
    } elseif (!isset($error)) {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        @keyframes pan {
            100% {
                background-position: 15% 50%;
            }
        }

        body {
            font-family: Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
            display: grid;
            place-items: center;
            margin: 0;
            padding: 0 24px;
            background-image: url("imgg6.jpeg");
            background-repeat: no-repeat;
            background-size: cover;
            animation: pan 6s infinite alternate linear;
        }

        .container {
            width: 380px;
            margin: 7% auto;
            border-radius: 25px;
            background-color: rgba(0, 0, 0, 0.3);
            box-shadow: 0 0 18px rgb(150, 148, 148);
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            color: aliceblue;
            font-size: 31px;
            margin-bottom: 20px;
        }

        .main input,
        .main button {
            width: 300px;
            height: 40px;
            border: none;
            outline: none;
            padding-left: 40px;
            box-sizing: border-box;
            font-size: 15px;
            color: #333;
            margin-bottom: 20px;
            border-radius: 6px;
            box-shadow: 2px 2px 5px #333;
        }

        .main button {
            padding-left: 0;
            background-color: #83acf1;
            font-weight: bold;
            color: white;
            cursor: pointer;
        }

        .main button:hover {
            background-color: #7799d4;
            box-shadow: 2px 2px 5px #555;
        }

        .main input:hover {
            background-color: #ddd;
            box-shadow: 2px 2px 5px #555;
        }

        .main span {
            position: relative;
            display: block;
        }

        .main i {
            position: absolute;
            left: 15px;
            top: 12px;
            color: #333;
            font-size: 16px;
        }

        .error {
            color: red;
            font-weight: bold;
        }

        .signup,
        .forgot-password {
            font-weight: 800;
            color: white;
            margin-top: 10px;
        }

        .signup a,
        .forgot-password a {
            color: #83acf1;
            text-decoration: none;
        }

        .signup a:hover,
        .forgot-password a:hover {
            color: #7799d4;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <h1>Login</h1>
        </div>
        <div class="main">
            <form method="POST" action="login.php">
                <span>
                    <i class="fa fa-user" aria-hidden="true"></i>
                    <input type="email" name="email" placeholder="Enter Email" required>
                </span>

                <span>
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" placeholder="Enter Password" required>
                </span>

                <button type="submit"><i class="fa fa-sign-in"></i> Login</button>

                <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
            </form>

            <div class="forgot-password">
                <a href="forgot_password.php">Forgot Password?</a>
            </div>

            <div class="signup">
                Don't have an account? <a href="user/register.php">Signup Now</a>
            </div>
        </div>
    </div>

</body>

</html>
