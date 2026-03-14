<?php
require 'db.php';

if(!isset($_SESSION['user'])) die("Войдите");

$error='';

if($_SERVER['REQUEST_METHOD']=='POST'){

$title=$_POST['title'];
$content=$_POST['content'];

$image='';

if(!empty($_FILES['image']['name'])){

$image=time().$_FILES['image']['name'];

move_uploaded_file($_FILES['image']['tmp_name'],"uploads/posts/".$image);

}

$stmt=$pdo->prepare("INSERT INTO posts(user_id,title,content,image)
VALUES(?,?,?,?)");

$stmt->execute([$_SESSION['user']['id'],$title,$content,$image]);

header("Location: profile.php?id=".$_SESSION['user']['id']);

}
?>

<link rel="stylesheet" href="style.css">

<div class="container">

<h2>Создать пост</h2>

<form method="post" enctype="multipart/form-data">

<input name="title" placeholder="Заголовок"><br><br>

<textarea name="content" placeholder="Текст"></textarea><br><br>

<input type="file" name="image"><br><br>

<button>Опубликовать</button>

</form>

</div>