<?php
include '../includes/db.php';

$id = $_GET['id'];
$conn->query("DELETE FROM products WHERE id = $id");

header("Location: admin-panel.php");
exit();
?>
