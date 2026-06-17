<?php
session_start();
include("../config/database.php");

// kiểm tra đăng nhập + quyền admin
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    echo "Bạn không có quyền truy cập!";
    exit;
}

$message = "";

// xử lý thêm sản phẩm
if (isset($_POST['add'])) {

    $code = $_POST['product_code'] ?? '';
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $manufacturer = $_POST['manufacturer'] ?? '';
    $date = $_POST['manufacture_date'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($code && $name) {

        $stmt = $conn->prepare("
            INSERT INTO products 
            (product_code, name, category, manufacturer, manufacture_date, status)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("ssssss", $code, $name, $category, $manufacturer, $date, $status);

        if ($stmt->execute()) {
            $message = "✅ Thêm sản phẩm thành công!";
        } else {
            $message = "❌ Lỗi: " . $stmt->error;
        }

        $stmt->close();

    } else {
        $message = "❌ Vui lòng nhập đầy đủ thông tin!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm sản phẩm</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="../assets/css/tailwind.css">

</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- SIDEBAR -->
    <div class="w-64 bg-gray-900 text-white min-h-screen p-6">
        <h2 class="text-2xl font-bold mb-6">ADMIN</h2>

        <a href="dashboard.php" class="block py-2 hover:text-blue-400">🏠 Dashboard</a>
        <a href="add_product.php" class="block py-2 text-blue-400">➕ Thêm sản phẩm</a>
        <a href="../index.php" class="block py-2 hover:text-blue-400">🌐 Trang chủ</a>
        <a href="../logout.php" class="block py-2 text-red-400">🚪 Đăng xuất</a>
    </div>

    <!-- MAIN -->
    <div class="flex-1 p-10">

        <h1 class="text-2xl font-bold mb-6">➕ Thêm sản phẩm</h1>

        <?php if ($message): ?>
            <div class="mb-4 p-3 bg-white shadow rounded text-sm">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="bg-white p-6 rounded-xl shadow max-w-xl">

            <form method="POST" class="space-y-4">

                <input name="product_code"
                placeholder="Mã sản phẩm"
                class="w-full border p-3 rounded">

                <input name="name"
                placeholder="Tên sản phẩm"
                class="w-full border p-3 rounded">

                <input name="category"
                placeholder="Loại (Laptop, Phone...)"
                class="w-full border p-3 rounded">

                <input name="manufacturer"
                placeholder="Hãng sản xuất"
                class="w-full border p-3 rounded">

                <input type="date"
                name="manufacture_date"
                class="w-full border p-3 rounded">

                <input name="status"
                placeholder="Trạng thái"
                class="w-full border p-3 rounded">

                <button name="add"
                class="w-full bg-blue-600 text-white py-3 rounded hover:bg-blue-700">

                Thêm sản phẩm

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>