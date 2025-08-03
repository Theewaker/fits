<?php
include '../includes/db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $description = $_POST["description"];
    $price = $_POST["price"];

    if (!empty($_FILES["image"]["name"])) {
        $image = basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], "../uploads/" . $image);
        $conn->query("UPDATE products SET name='$name', description='$description', price='$price', image='$image' WHERE id=$id");
    } else {
        $conn->query("UPDATE products SET name='$name', description='$description', price='$price' WHERE id=$id");
    }

    header("Location: admin-panel.php");
    exit();
}
?>

<form method="POST" enctype="multipart/form-data">
    <h2>Edit Product</h2>
    Name: <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required><br><br>
    Description:<br><textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea><br><br>
    Price: <input type="number" name="price" step="0.01" value="<?= $product['price'] ?>" required><br><br>
    Current Image: <img src="../uploads/<?= $product['image'] ?>" width="100"><br><br>
    Change Image: <input type="file" name="image"><br><br>
    <input type="submit" value="Update Product">
</form>
