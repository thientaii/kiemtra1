<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Trang Chủ</title>

<style>

body{
font-family:Arial;
margin:0;
background:#f2f2f2;
}

header{
background:#333;
color:white;
padding:15px;
display:flex;
justify-content:space-between;
align-items:center;
}

nav a{
color:white;
margin-left:15px;
text-decoration:none;
}

.container{
text-align:center;
margin-top:100px;
}

.btn{
display:inline-block;
padding:10px 20px;
margin:10px;
background:#4CAF50;
color:white;
text-decoration:none;
border-radius:5px;
}

.btn:hover{
background:#45a049;
}

footer{
background:#333;
color:white;
text-align:center;
padding:10px;
position:fixed;
bottom:0;
width:100%;
}

</style>

</head>

<body>

<header>

<div>
<b>Logo</b>
</div>

<nav>

<a href="index.php">Trang Chủ</a>
<a href="contact.php">Liên Hệ</a>

<?php if(isset($_SESSION['user'])){ ?>

<a href="dashboard.php">Dashboard</a>
<a href="logout.php">Đăng Xuất</a>

<?php } else { ?>

<a href="login.php">Đăng Nhập</a>

<?php } ?>

</nav>

</header>

<div class="container">

<h2>Chào Mừng Đến Với Trang Web</h2>

<p>Website quản lý sản phẩm đơn giản bằng PHP.</p>

<?php if(!isset($_SESSION['user'])){ ?>

<a href="register.php" class="btn">Đăng Ký</a>
<a href="login.php" class="btn">Đăng Nhập</a>

<?php } else { ?>

<a href="dashboard.php" class="btn">Vào Dashboard</a>

<?php } ?>

</div>

<footer>

<p>© 2026 Website của bạn</p>

</footer>

</body>
</html>