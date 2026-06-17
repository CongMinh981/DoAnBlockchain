<?php
session_start();
include("../config/database.php");

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="p-10">

<h1 class="text-2xl mb-6">Quản lý sản phẩm</h1>

<table class="w-full bg-white shadow rounded">

<tr class="bg-gray-200">
<th>ID</th>
<th>Mã</th>
<th>Tên</th>
<th>Loại</th>
<th>Hành động</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr class="text-center border-t">
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['product_code']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['category']; ?></td>

<td>
<a href="edit_product.php?id=<?php echo $row['id']; ?>" class="text-blue-500">Sửa</a> |
<a href="delete_product.php?id=<?php echo $row['id']; ?>" class="text-red-500">Xoá</a>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>