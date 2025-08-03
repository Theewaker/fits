<?php
session_start();
include 'includes/db.php';

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $product_id = $_POST['product_id'];
  $_SESSION['cart'][] = $product_id;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Your Cart - FitGear</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <h1>Your Shopping Cart</h1>
    <ul>
      <?php
      foreach ($_SESSION['cart'] as $id) {
        $query = "SELECT * FROM products WHERE id=$id";
        $result = mysqli_query($conn, $query);
        $item = mysqli_fetch_assoc($result);
        echo "<li>{$item['name']} - ₹{$item['price']}</li>";
      }
      ?>
    </ul>
    <a href="orders.php">Place Order</a>
  </main>
</body>
</html>