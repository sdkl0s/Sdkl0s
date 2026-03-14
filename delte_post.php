<?php
require 'db.php';

if(!isset($_SESSION['user'])) exit;

$id=$_GET['id'];

$stmt=$pdo->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$id]);

$post=$stmt->fetch();

if($post['user_id']==$_SESSION['user']['id']){

$pdo->prepare("DELETE FROM posts WHERE id=?")->execute([$id]);

}

header("Location: profile.php?id=".$_SESSION['user']['id']);