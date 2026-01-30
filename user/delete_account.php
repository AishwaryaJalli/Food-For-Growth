<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit();
}

include("../admin/includes/db.php");

$user_email = $_SESSION['user'];

// Delete user account when confirmed
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['confirm_delete'])) {
    $delete_query = $conn->prepare("DELETE FROM users WHERE email = ?");
    $delete_query->bind_param("s", $user_email);

    if ($delete_query->execute()) {
        session_destroy(); // Destroy session after deletion
        echo "<script>
                alert('Your account has been successfully deleted.');
                window.location.href = '../user/register.php';
              </script>";
        exit();
    } else {
        $error_message = "Error deleting account. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 5px rgba(0,0,0,0.2);
            width: 350px;
            text-align: center;
        }
        h2 {
            color: #ff4d4d;
        }
        .warning {
            color: red;
            font-weight: bold;
            margin-bottom: 10px;
        }
        form {
            margin-top: 20px;
        }
        .btn {
            display: block;
            background: #ff4d4d;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            margin-top: 10px;
            text-decoration: none;
            text-align: center;
        }
        .btn:hover {
            background: #cc0000;
        }
        .cancel-btn {
            background: #007BFF;
        }
        .cancel-btn:hover {
            background: #0056b3;
        }
        .error-message {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Delete Account</h2>
    <p class="warning">⚠ Are you sure you want to delete your account? This action cannot be undone!</p>

    <?php if (isset($error_message)): ?>
        <p class="error-message"><?= $error_message; ?></p>
    <?php endif; ?>

    <form method="post">
        <button type="submit" name="confirm_delete" class="btn">❌ Yes, Delete My Account</button>
    </form>
    <a href="profile.php" class="btn cancel-btn">⬅ Cancel</a>
</div>

</body>
</html>
