<?php
session_start();

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Danh Sách Sản Phẩm</title>

<style>

body{
font-family:Arial;
text-align:center;
background:#f2f2f2;
}

table{
margin:auto;
border-collapse:collapse;
width:60%;
background:white;
}

th,td{
border:1px solid black;
padding:10px;
}

button{
padding:8px 15px;
background:#4CAF50;
color:white;
border:none;
}

a{
text-decoration:none;
color:black;
}

</style>

</head>

<body>

<h2>Danh Sách Sản Phẩm</h2>

<a href="create.php">
<button>Thêm Sản Phẩm</button>
</a>

<br><br>

<table>

<tr>
<th>ID</th>
<th>Tên</th>
<th>Giá</th>
<th>Hành Động</th>
</tr>

<tr>
<td>1</td>
<td>Áo Thun</td>
<td>200000</td>

<td>
<a href="update.php">Sửa</a> |
<a href="#">Xóa</a>
</td>

</tr>

<tr>
<td>2</td>
<td>Quần Jean</td>
<td>350000</td>

<td>
<a href="update.php">Sửa</a> |
<a href="#">Xóa</a>
</td>

</tr>

</table>

<br><br>

<a href="../dashboard.php">
<button>Quay lại Dashboard</button>
</a>

</body>
</html>