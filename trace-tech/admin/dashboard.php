<?php
session_start();
include("../config/database.php");

if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    echo "Không có quyền!";
    exit;
}

// thống kê
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalHistory = $conn->query("SELECT COUNT(*) as total FROM product_history")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

<!-- SIDEBAR -->
<div class="w-64 bg-gray-900 text-white min-h-screen p-6">
    <h2 class="text-2xl font-bold mb-6">ADMIN</h2>

    <a href="dashboard.php" class="block py-2 text-blue-400">🏠 Dashboard</a>
    <a href="products.php" class="block py-2 hover:text-blue-400">📦 Sản phẩm</a>
    <a href="add_product.php" class="block py-2 hover:text-blue-400">➕ Thêm</a>
    <a href="../logout.php" class="block py-2 text-red-400">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="flex-1 p-8">

<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<!-- CARDS -->
<div class="grid grid-cols-3 gap-6 mb-10">

<div class="bg-white p-6 rounded shadow">
<h3 class="text-xl"><?php echo $totalProducts; ?></h3>
<p>Sản phẩm</p>
</div>

<div class="bg-white p-6 rounded shadow">
<h3 class="text-xl"><?php echo $totalUsers; ?></h3>
<p>Người dùng</p>
</div>

<div class="bg-white p-6 rounded shadow">
<h3 class="text-xl"><?php echo $totalHistory; ?></h3>
<p>Lịch sử</p>
</div>

</div>

<!-- CHART -->
<div class="bg-white p-6 rounded shadow">
<canvas id="chart"></canvas>
</div>

</div>
</div>

<script>
const ctx = document.getElementById('chart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Products', 'Users', 'History'],
        datasets: [{
            label: 'Thống kê hệ thống',
            data: [<?php echo $totalProducts ?>, <?php echo $totalUsers ?>, <?php echo $totalHistory ?>]
        }]
    }
});
</script>

</body>
</html>