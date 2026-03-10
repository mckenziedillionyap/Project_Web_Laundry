<?php
include 'function2.php';

$id = intval($_GET['id']);

mysqli_query(db(), "DELETE FROM pesanan WHERE id=$id");

header("Location: index.php");
exit;
?>