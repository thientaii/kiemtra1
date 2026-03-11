<?php
session_start();

if(isset($_POST['register'])){
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

if($password == $confirm){
$_SESSION['user'] = $email;
header("Location: dashboard.php");
exit();
}else{
$error = "Mật khẩu không khớp";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Đăng Ký</title>

<style>

body{
font-family:Arial;
background:#f2f2f2;
text-align:center;
}

form{
background:white;
width:300px;
margin:50px auto;
padding:20px;
border-radius:5px;
}

input{
width:100%;
padding:8px;
margin:5px 0;
}

button{
padding:10px;
background:#4CAF50;
color:white;
border:none;
width:100%;
}

a{
text-decoration:none;
color:blue;
}

.error{
color:red;
}

</style>

</head>

<body>

<h2>Đăng Ký</h2>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="post">

<label>Họ tên</label><br>
<input type="text" name="name" required>

<label>Email</label><br>
<input type="email" name="email" required>

<label>Mật khẩu</label><br>
<input type="password" name="password" required>

<label>Xác nhận mật khẩu</label><br>
<input type="password" name="confirm_password" required>

<br><br>

<button type="submit" name="register">Đăng Ký</button>

</form>

<br>

<a href="login.php">Đăng Nhập</a> |
<a href="reset-password.php">Reset Mật Khẩu</a>

</body>
</html> 