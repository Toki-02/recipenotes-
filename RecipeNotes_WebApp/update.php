<?php
include "db.php";

$id = $_POST['id'];
$title = $_POST['title'];
$ingredients = $_POST['ingredients'];
$process = $_POST['process'];

$stmt = $conn->prepare("UPDATE recipes SET title=?, ingredients=?, process=? WHERE id=?");
$stmt->bind_param("sssi", $_title, $ingredients, $process, $id);
$stmt->execute();

header("Location: index.php");
exit();
?>
