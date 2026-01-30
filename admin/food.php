<?php
session_start();
include("db.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $calories = $_POST['calories'];

    $sql = "INSERT INTO food_items (name, category, calories) VALUES ('$name', '$category', '$calories')";
    $conn->query($sql);
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM food_items WHERE id=$id");
    header("Location: food.php");
}

$result = $conn->query("SELECT * FROM food_items");
?>
<?php include("includes/navbar.php"); ?>
<div class="container">
    <h2>Manage Food Items</h2>
    <form method="post">
        <input type="text" name="name" placeholder="Food Name" required>
        <select name="category">
            <option value="Vegetable">Vegetable</option>
            <option value="Fruit">Fruit</option>
            <option value="Dry Fruit">Dry Fruit</option>
            <option value="Others">Others</option>
        </select>
        <input type="number" name="calories" placeholder="Calories" required>
        <button type="submit">Add Food</button>
    </form>
    <h3>Food List</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Calories</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['category'] ?></td>
            <td><?= $row['calories'] ?></td>
            <td><a href="food.php?delete=<?= $row['id'] ?>">Delete</a></td>
        </tr>
        <?php } ?>
    </table>
</div>
