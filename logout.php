<?php
session_start();
include 'includes/db.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Your Orders - FitGear</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <h1>Thank You!</h1>
    <p>Your order has been placed.</p>
    <?php unset($_SESSION['cart']); ?>
    <a href="products.php">Back to Shopping</a>
  </main>
</body>
</html>
