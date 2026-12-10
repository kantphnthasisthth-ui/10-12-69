<?php
include("config.php");
$sql = "DELETE FROM user WHERE id='".$_GET['id']."'";
$res = $conn->exec($sql);
header("Location:add_user_admin.php");
?>
