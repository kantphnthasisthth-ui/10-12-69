<?php
include("config.php");

$id = $_GET['id'] ?? 0;
$stmt = $conn->prepare("DELETE FROM promotion WHERE id = ?");
$stmt->execute([$id]);

header("Location: add_promo_page.php");
exit();
?>
