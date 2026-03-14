<?php
require 'db.php';
$error='';

if($_SERVER['REQUEST_METHOD']=='POST'){
$name=$_POST['name'] ?? '';
$email=$_POST['email'] ?? '';
$password=$_POST['password'] ?? '';

if($name && $email && $password){
$hash=password_hash($password,PASSWORD_DEFAULT);
$stmt=$pdo->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
$stmt->execute([$name,$email,$hash]);

header("Location: login.php");
exit;
}else{
$error="Заполните все поля";
}
}
?>

<?php include 'header.php'; ?>

<div class="container">
<div class="auth-box">

<h2>Регистрация</h2>

<?php if($error) echo "<p class='error'>$error</p>"; ?>

<form method="post">
<input name="name" placeholder="Имя" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Пароль" required>
<button type="submit">Создать аккаунт</button>
</form>

<p class="auth-link">
Уже есть аккаунт? <a href="login.php">Войти</a>
</p>

</div>
</div>
