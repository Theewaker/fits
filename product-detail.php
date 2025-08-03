<?php
include 'includes/db.php';
include 'includes/header.php';

$id = $_GET['id'];
$query = "SELECT * FROM products WHERE id=$id";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
  <title><?php echo $product['name']; ?> - FitGear</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main>
    <h1><?php echo $product['name']; ?></h1>
    <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">
    <p><?php echo $product['description']; ?></p>
    <h3>₹<?php echo $product['price']; ?></h3>
    <form action="cart.php" method="POST">
      <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
      <button type="submit">Add to Cart</button>
    </form>
  </main>
</body>
</html>