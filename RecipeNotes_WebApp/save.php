<?php
include "db.php";

$title = $_POST['title'];
$ingredients = $_POST['ingredients'];
$process = $_POST['process'];

$stmt = $conn->prepare("INSERT INTO recipes (title, ingredients, process) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $title, $ingredients, $process);
$stmt->execute();

header("Location: index.php");
exit();
?>
