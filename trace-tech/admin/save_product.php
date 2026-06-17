<?php
require_once "../config/database.php";

$code = $_POST['code'];
$name = $_POST['name'];
$category = $_POST['category'];
$manufacturer = $_POST['manufacturer'];

$sql = "INSERT INTO products(product_code,name,category,manufacturer)
VALUES('$code','$name','$category','$manufacturer')";

$conn->query($sql);

header("Location: products.php");
?>