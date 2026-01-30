<?php
include("admin/includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Check if email exists in the database
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $token = bin2hex(random_bytes(50)); // Generate secure reset token
        $expiry = date("Y-m-d H:i:s", strtotime("+1 hour")); // Token expires in 1 hour

        // Update reset token and expiry in database
        $stmt = $conn->prepare("UPDATE users SET reset_token = ?, token_expiry = ? WHERE email = ?");
        $stmt->bind_param("sss", $token, $expiry, $email);
        $stmt->execute();

        // Send reset link to the user's email
        $reset_link = "http://localhost/food_for_growth/user/reset_password.php?token=$token";
        $subject = "Password Reset Request";
        $message = "Click the link below to reset your password:\n\n$reset_link\n\nThis link is valid for 1 hour.";
        $headers = "From: no-reply@foodforgrowth.com";

        if (mail($email, $subject, $message, $headers)) {
            $success_msg = "✅ Password reset link sent to your email.";
        } else {
            $error_msg = "❌ Failed to send email.";
        }
    } else {
        $error_msg = "❌ No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('assets/2.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .container {
            max-width: 400px;
            margin: 120px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #28A745;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .btn {
            background: #28A745;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn:hover {
            background: #218838;
        }
        .msg {
            margin-top: 10px;
            color: green;
            text-align: center;
        }
        .error {
            margin-top: 10px;
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Forgot Password</h2>
        
        <?php if (isset($success_msg)) { echo "<p class='msg'>$success_msg</p>"; } ?>
        <?php if (isset($error_msg)) { echo "<p class='error'>$error_msg</p>"; } ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Enter your Email:</label>
                <input type="email" name="email" required>
            </div>
            <button type="submit" class="btn">Send Reset Link</button>
        </form>
    </div>
</body>
</html>
