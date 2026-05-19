<?php
require 'db.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php"); exit();
}

$user_id = $_SESSION['user_id'];

// Handle Reservations
if (isset($_POST['reserve'])) {
    $guests = intval($_POST['num_guests']);
    $date = $_POST['reservation_date'];
    $time = $_POST['reservation_time'];
    $conn->query("INSERT INTO reservations (user_id, num_guests, reservation_date, reservation_time) VALUES ($user_id, $guests, '$date', '$time')");
}

// Handle Cancelation
if (isset($_GET['cancel_res'])) {
    $res_id = intval($_GET['cancel_res']);
    $conn->query("UPDATE reservations SET status='cancelled' WHERE id=$res_id AND user_id=$user_id");
}

// Handle Simple Orders
if (isset($_POST['place_order']) && !empty($_POST['items'])) {
    $total = 0;
    foreach ($_POST['items'] as $item_id => $qty) {
        if ($qty > 0) {
            $item_res = $conn->query("SELECT price FROM menu_items WHERE id=$item_id");
            $item = $item_res->fetch_assoc();
            $total += $item['price'] * $qty;
        }
    }
    if ($total > 0) {
        $conn->query("INSERT INTO orders (user_id, total_price) VALUES ($user_id, $total)");
        $msg = "Order placed successfully! Total: $" . number_format($total, 2);
    }
}

$menu = $conn->query("SELECT menu_items.*, categories.name as cat_name FROM menu_items JOIN categories ON menu_items.category_id = categories.id");
$my_res = $conn->query("SELECT * FROM reservations WHERE user_id=$user_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Customer Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <span>Welcome, <?php echo $_SESSION['username']; ?></span>
    <a href="logout.php">Logout</a>
</header>
<div class="container">
    <h2>Book a Table</h2>
    <form method="POST" action="">
        <input type="number" name="num_guests" placeholder="Number of Guests" min="1" required>
        <input type="date" name="reservation_date" required>
        <input type="time" name="reservation_time" required>
        <button type="submit" name="reserve">Reserve</button>
    </form>

    <h2>Your Reservations</h2>
    <table>
        <tr><th>Date</th><th>Time</th><th>Guests</th><th>Status</th><th>Action</th></tr>
        <?php while($row = $my_res->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['reservation_date']; ?></td>
            <td><?php echo $row['reservation_time']; ?></td>
            <td><?php echo $row['num_guests']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <?php if($row['status'] != 'cancelled') { ?>
                    <a href="dashboard.php?cancel_res=<?php echo $row['id']; ?>">Cancel</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>

    <h2>Menu & Order Online</h2>
    <?php if(isset($msg)) echo "<p style='color:green;'>$msg</p>"; ?>
    <form method="POST" action="">
        <table>
            <tr><th>Category</th><th>Item</th><th>Price</th><th>Quantity</th></tr>
            <?php while($item = $menu->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $item['cat_name']; ?></td>
                <td><?php echo $item['name']; ?></td>
                <td>$<?php echo $item['price']; ?></td>
                <td><input type="number" name="items[<?php echo $item['id']; ?>]" value="0" min="0" style="width:60px;"></td>
            </tr>
            <?php } ?>
        </table>
        <br><button type="submit" name="place_order">Place Order</button>
    </form>
</div>
</body>
</html>