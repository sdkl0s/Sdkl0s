<?php
require 'db.php';
$error='';

if($_SERVER['REQUEST_METHOD']=='POST'){
$email=$_POST['email'] ?? '';
$password=$_POST['password'] ?? '';

$stmt=$pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);
$user=$stmt->fetch();

if($user && password_verify($password,$user['password'])){
$_SESSION['user']=$user;
header("Location: index.php");
exit;
}else{
$error="Неверный логин или пароль";
}
}
?>

<?php include 'header.php'; ?>

<div class="container">
<div class="auth-box">
<h2>Вход</h2>

<?php if($error) echo "<p class='error'>$error</p>"; ?>

<form method="post">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Пароль" required>
<button type="submit">Войти</button>
</form>

<p class="auth-link">
Нет аккаунта? <a href="register.php">Регистрация</a>
</p>

</div>
</div>
