<?php
session_start();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>TraceTech – Truy xuất nguồn gốc công nghệ</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="assets/css/tailwind.css">

</head>

<body class="min-h-screen text-white bg-tech">

<div class="fixed inset-0 bg-overlay -z-10"></div>

<!-- HEADER -->
<header class="flex justify-between items-center px-10 pt-8">

<img src="assets/images/logo/trace-tech-logo.png" class="h-16">

<?php if(isset($_SESSION['user'])): ?>

<div class="flex items-center gap-4">

<span class="text-sm">
Xin chào, <b><?php echo $_SESSION['user']; ?></b>
</span>

<a href="logout.php"
class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-xl text-sm">
Đăng xuất
</a>

</div>

<?php else: ?>

<button onclick="openLogin()"
class="bg-blue-600 hover:bg-blue-700 px-6 py-2 rounded-xl text-sm">
Đăng nhập
</button>

<?php endif; ?>

</header>


<!-- HERO -->
<section class="mt-16 px-4">

<div class="max-w-6xl mx-auto">

<div class="hero-banner">

<div class="absolute inset-0 hero-overlay"></div>

<div class="h-full flex items-center px-10">

<div class="hero-content">

<h1 class="text-3xl font-semibold mb-2">
Truy xuất nguồn gốc
<span class="block text-blue-400">
thiết bị công nghệ
</span>
</h1>

<p class="text-gray-300 mb-6 text-sm">
Xác minh nguồn gốc Laptop, Điện thoại, Tablet
bằng công nghệ Blockchain minh bạch.
</p>

<form action="result.php" method="GET"
class="flex bg-white rounded-lg overflow-hidden">

<input type="text"
name="code"
placeholder="Nhập mã sản phẩm"
class="flex-1 px-4 py-3 text-gray-800 outline-none">

<button class="bg-blue-600 px-5 text-white">
Tra cứu
</button>

</form>

</div>
</div>

</div>

</div>

</section>


<!-- ICONS -->
<section class="mt-16">

<div class="flex justify-center gap-12">

<div class="text-center">
<img src="assets/images/icons/laptop.png" class="h-14 mx-auto mb-2">
<span class="text-gray-300 text-sm">Laptop</span>
</div>

<div class="text-center">
<img src="assets/images/icons/smartphone.png" class="h-14 mx-auto mb-2">
<span class="text-gray-300 text-sm">Điện thoại</span>
</div>

<div class="text-center">
<img src="assets/images/icons/tablet.png" class="h-14 mx-auto mb-2">
<span class="text-gray-300 text-sm">Tablet</span>
</div>

</div>

</section>

<footer class="text-center text-gray-500 text-sm mt-24 pb-6">
© 2026 TraceTech – Blockchain Product Verification
</footer>


<!-- ================= LOGIN MODAL ================= -->

<div id="loginModal"
class="fixed inset-0 hidden items-center justify-center
bg-black/70 backdrop-blur-sm z-50 px-4">

<div class="grid md:grid-cols-2 w-full max-w-4xl bg-white rounded-2xl overflow-hidden shadow-2xl">

<!-- LEFT SIDE -->
<div class="relative bg-blue-900 text-white flex items-center">

<div class="absolute inset-0 opacity-30"
style="background-image:url('assets/images/banner/tech-hero.jpg');
background-size:cover;
background-position:center;"></div>

<div class="relative z-10 p-10">

<h1 class="text-3xl font-bold mb-4">TraceTech</h1>

<p class="text-sm mb-6">
Hệ thống truy xuất nguồn gốc thiết bị công nghệ
ứng dụng Blockchain minh bạch.
</p>

<div class="space-y-2 text-sm">
<div>🔗 Blockchain Verified</div>
<div>📦 10,000+ Products</div>
<div>🔍 Transparent Supply Chain</div>
</div>

<p class="italic mt-6 text-sm">
“Trust through technology”
</p>

</div>
</div>

<!-- RIGHT SIDE -->
<div class="p-10 text-gray-800 flex items-center">

<div class="w-full">

<!-- LOGIN -->
<div id="loginForm">

<h2 class="text-2xl font-bold mb-2">
Đăng nhập hệ thống
</h2>

<p class="text-gray-500 mb-6 text-sm">
Quản lý dữ liệu & xác thực thiết bị
</p>

<!-- 🔴 THÔNG BÁO LỖI -->
<?php if(isset($_GET['error'])): ?>
<p class="text-red-500 text-sm mb-4">
Sai email hoặc mật khẩu!
</p>
<?php endif; ?>

<form action="login.php" method="POST" class="space-y-4">

<input type="email" name="email"
placeholder="Email"
class="login-input" required>

<input type="password" name="password"
placeholder="Mật khẩu"
class="login-input" required>

<button class="login-btn">
Đăng nhập
</button>

</form>

<div class="text-sm text-gray-500 mt-4">
Chưa có tài khoản?
<a onclick="showRegister()" class="text-blue-600 cursor-pointer">
Đăng ký
</a>
</div>

</div>

<!-- REGISTER -->
<div id="registerForm" class="hidden">

<h2 class="text-2xl font-bold mb-2">
Tạo tài khoản
</h2>

<p class="text-gray-500 mb-6 text-sm">
Đăng ký quản trị hệ thống
</p>

<form class="space-y-4">

<input type="text"
placeholder="Họ và tên"
class="login-input">

<input type="email"
placeholder="Email"
class="login-input">

<input type="password"
placeholder="Mật khẩu"
class="login-input">

<button class="login-btn">
Đăng ký
</button>

</form>

<div class="text-sm text-gray-500 mt-4">
Đã có tài khoản?
<a onclick="showLogin()" class="text-blue-600 cursor-pointer">
Đăng nhập
</a>
</div>

</div>

</div>
</div>

</div>

<!-- CLOSE BUTTON -->
<button onclick="closeLogin()"
class="absolute top-8 right-10 text-white text-3xl">
✕
</button>

</div>


<script>

function openLogin(){
let modal = document.getElementById("loginModal");
modal.classList.remove("hidden");
modal.classList.add("flex");
}

function closeLogin(){
let modal = document.getElementById("loginModal");
modal.classList.add("hidden");
modal.classList.remove("flex");
}

function showRegister(){
document.getElementById("loginForm").classList.add("hidden");
document.getElementById("registerForm").classList.remove("hidden");
}

function showLogin(){
document.getElementById("registerForm").classList.add("hidden");
document.getElementById("loginForm").classList.remove("hidden");
}

</script>

</body>
</html>