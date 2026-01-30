<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="manage_food.php">Manage Food</a></li>
        <li><a href="view_intake.php">User Intake</a></li>
        <li><a href="send_warning.php">Send Warnings</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>
