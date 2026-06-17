<?php include("template/header.php"); ?>
<?php include("config/database.php"); ?>

<?php

$code = isset($_GET['code']) ? trim($_GET['code']) : "";

$product = null;
$history = [];

if($code){

$sql = "SELECT * FROM products WHERE product_code='$code'";
$result = mysqli_query($conn,$sql);

$product = mysqli_fetch_assoc($result);

if($product){

$sql_history = "SELECT * FROM product_history 
WHERE product_code='$code'
ORDER BY event_time ASC";

$result_history = mysqli_query($conn,$sql_history);

while($row = mysqli_fetch_assoc($result_history)){
$history[] = $row;
}

}

}

?>

<div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-lg">

<h2 class="text-2xl font-bold text-gray-800 mb-6">
Chi tiết sản phẩm
</h2>

<?php if(!$code): ?>

<p class="text-red-500">Bạn chưa nhập mã sản phẩm.</p>

<?php elseif(!$product): ?>

<p class="text-red-500">Không tìm thấy sản phẩm.</p>

<?php else: ?>

<table class="w-full text-left border mb-6">

<tr>
<th class="p-3 border bg-gray-50">Mã sản phẩm</th>
<td class="p-3 border"><?=htmlspecialchars($product['product_code'])?></td>
</tr>

<tr>
<th class="p-3 border bg-gray-50">Tên sản phẩm</th>
<td class="p-3 border"><?=htmlspecialchars($product['name'])?></td>
</tr>

<tr>
<th class="p-3 border bg-gray-50">Loại</th>
<td class="p-3 border"><?=htmlspecialchars($product['category'])?></td>
</tr>

<tr>
<th class="p-3 border bg-gray-50">Nhà sản xuất</th>
<td class="p-3 border"><?=htmlspecialchars($product['manufacturer'])?></td>
</tr>

<tr>
<th class="p-3 border bg-gray-50">Ngày sản xuất</th>
<td class="p-3 border"><?=htmlspecialchars($product['manufacture_date'])?></td>
</tr>

<tr>
<th class="p-3 border bg-gray-50">Tình trạng</th>
<td class="p-3 border text-green-600 font-semibold">
<?=htmlspecialchars($product['status'])?>
</td>
</tr>

<tr>
<th class="p-3 border bg-gray-50">Blockchain Hash</th>
<td class="p-3 border text-blue-600 text-sm break-all">
<?=htmlspecialchars($product['blockchain_hash'])?>
</td>
</tr>

</table>

<h3 class="text-xl font-semibold text-gray-800 mb-3">
Lịch sử vận chuyển
</h3>

<ul class="space-y-2">

<?php foreach($history as $h): ?>

<li class="bg-gray-50 p-3 rounded-lg border">

<strong><?=htmlspecialchars($h['event_time'])?></strong> — 
<?=htmlspecialchars($h['event'])?> 
<span class="text-gray-500">(<?=htmlspecialchars($h['location'])?>)</span>

</li>

<?php endforeach; ?>

</ul>

<?php endif; ?>

</div>

<?php include("template/footer.php"); ?>