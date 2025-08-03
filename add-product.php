<?php
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $image = "";

    if (isset($_FILES["image"]["name"])) {
        $image = basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], "../uploads/" . $image);
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $description, $price, $image);
    $stmt->execute();

    header("Location: admin-panel.php");
    exit();
}
?>

<form method="POST" enctype="multipart/form-data">
    <h2>Add Product</h2>
    Name: <input type="text" name="name" required><br><br>
    Description:<br><textarea name="description" required></textarea><br><br>
    Price: <input type="number" name="price" step="0.01" required><br><br>
    Image: <input type="file" name="image" required><br><br>
    <input type="submit" value="Add Product">
</form>
