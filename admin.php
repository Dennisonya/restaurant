<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php"); exit();
}

// Add Menu Item
if (isset($_POST['add_item'])) {
    $cat_id = intval($_POST['category_id']);
    $name = $conn->real_escape_string($_POST['name']);
    $desc = $conn->real_escape_string($_POST['description']);
    $price = floatval($_POST['price']);
    $conn->query("INSERT INTO menu_items (category_id, name, description, price) VALUES ($cat_id, '$name', '$desc', $price)");
}

// Delete Menu Item
if (isset($_GET['del_item'])) {
    $id = intval($_GET['del_item']);
    $conn->query("DELETE FROM menu_items WHERE id=$id");
}

$categories = $conn->query("SELECT * FROM categories");
$reservations = $conn->query("SELECT reservations.*, users.username FROM reservations JOIN users ON reservations.user_id = users.id");
$menu = $conn->query("SELECT menu_items.*, categories.name as cat_name FROM menu_items JOIN categories ON menu_items.category_id = categories.id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <span>Admin Central Dashboard</span>
    <a href="logout.php">Logout</a>
</header>
<div class="container">
    <h2>Manage Reservations</h2>
    <table>
        <tr><th>User</th><th>Date</th><th>Time</th><th>Guests</th><th>Status</th></tr>
        <?php while($res = $reservations->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $res['username']; ?></td>
            <td><?php echo $res['reservation_date']; ?></td>
            <td><?php echo $res['reservation_time']; ?></td>
            <td><?php echo $res['num_guests']; ?></td>
            <td><?php echo $res['status']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h2>Add New Menu Item</h2>
    <form method="POST" action="">
        <select name="category_id" required>
            <?php while($cat = $categories->fetch_assoc()) { ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
            <?php } ?>
        </select>
        <input type="text" name="name" placeholder="Item Name" required>
        <textarea name="description" placeholder="Description"></textarea>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <button type="submit" name="add_item">Add Item</button>
    </form>

    <h2>Current Menu Items</h2>
    keys:
    <table>
        <tr><th>Category</th><th>Item</th><th>Price</th><th>Action</th></tr>
        <?php while($item = $menu->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $item['cat_name']; ?></td>
            <td><?php echo $item['name']; ?></td>
            <td>$<?php echo $item['price']; ?></td>
            <td><a href="admin.php?del_item=<?php echo $item['id']; ?>" onclick="return confirm('Delete item?')">Delete</a></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>