<?php
require 'db.php';

if(!isset($_SESSION['user'])) die("Войдите");

$user=$_SESSION['user'];

if($_SERVER['REQUEST_METHOD']=='POST'){

$name=$_POST['name'];

$avatar=$user['avatar'];

if(!empty($_FILES['avatar']['name'])){

$avatar=time().$_FILES['avatar']['name'];

move_uploaded_file($_FILES['avatar']['tmp_name'],"uploads/avatars/".$avatar);

}

$pdo->prepare("UPDATE users SET name=?,avatar=? WHERE id=?")
->execute([$name,$avatar,$user['id']]);

$_SESSION['user']['name']=$name;
$_SESSION['user']['avatar']=$avatar;

header("Location: profile.php?id=".$user['id']);

}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
    <?php include 'header.php'; ?>

<h2>Редактировать профиль</h2>

<form method="post" enctype="multipart/form-data">

<input name="name" value="<?= $user['name'] ?>"><br><br>

<input type="file" name="avatar"><br><br>

<button>Сохранить</button>

</form>

</div>