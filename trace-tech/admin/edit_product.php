<?php
include("../config/database.php");

$id = $_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if(isset($_POST['update'])){

    $name = $_POST['name'];
    $category = $_POST['category'];

    $conn->query("UPDATE products 
    SET name='$name', category='$category' 
    WHERE id=$id");

    header("Location: products.php");
}
?>

<form method="POST">

<input name="name" value="<?php echo $product['name']; ?>">
<input name="category" value="<?php echo $product['category']; ?>">

<button name="update">Cập nhật</button>

</form>