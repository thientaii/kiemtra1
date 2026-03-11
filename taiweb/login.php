<?php
session_start();

if(isset($_SESSION['user'])){
header("Location: dashboard.php");
exit();
}

if(isset($_POST['login'])){
$email = $_POST['email'];
$password = $_POST['password'];

if($email=="admin@gmail.com" && $password=="123"){
$_SESSION['user']=$email;
header("Location: dashboard.php");
exit();
}else{
$error="Sai email hoặc mật khẩu";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Đăng Nhập</title>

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

<h2>Đăng Nhập</h2>

<?php if(isset($error)){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="post">

<label>Email</label><br>
<input type="email" name="email" required>

<label>Mật khẩu</label><br>
<input type="password" name="password" required>

<br><br>

<button type="submit" name="login">Đăng Nhập</button>

</form>

<br>

<a href="register.php">Đăng Ký</a> |
<a href="reset-password.php">Reset Mật Khẩu</a>

</body>
</html>