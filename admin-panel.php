<?php
include '../includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Products</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        img { width: 60px; height: auto; }
        a.btn { padding: 5px 10px; border: 1px solid #444; background: #eee; margin: 0 5px; text-decoration: none; }
    </style>
</head>
<body>
    <h2>Product List</h2>
    <a href="add-product.php" class="btn">+ Add New Product</a>

    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Price</th><th>Image</th><th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>₹" . number_format($row['price'], 2) . "</td>
                        <td><img src='../uploads/" . htmlspecialchars($row['image']) . "'></td>
                        <td>
                            <a class='btn' href='edit-product.php?id={$row['id']}'>Edit</a>
                            <a class='btn' href='delete-product.php?id={$row['id']}' onclick=\"return confirm('Delete this product?');\">Delete</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No products found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
