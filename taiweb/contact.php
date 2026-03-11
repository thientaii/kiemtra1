<!DOCTYPE html>
<html>
<head>
<title>Liên Hệ</title>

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

input, textarea{
width:100%;
padding:8px;
margin:5px 0;
}

button{
padding:10px;
background:#4CAF50;
color:white;
border:none;
}

</style>

</head>

<body>

<h2>Liên Hệ</h2>

<form>

<label>Họ tên</label><br>
<input type="text" name="name" required>

<label>Email</label><br>
<input type="email" name="email" required>

<label>Chủ đề</label><br>
<input type="text" name="subject">

<label>Nội dung</label><br>
<textarea name="message"></textarea>

<br><br>

<button type="submit">Gửi</button>

</form>

<br>

<a href="index.php">Quay lại Trang Chủ</a>

</body>
</html>