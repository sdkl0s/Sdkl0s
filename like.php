<?php
require 'db.php';

if(!isset($_SESSION['user'])) exit;

$post_id=$_POST['post_id'];
$user_id=$_SESSION['user']['id'];

$stmt=$pdo->prepare("SELECT id FROM likes WHERE post_id=? AND user_id=?");
$stmt->execute([$post_id,$user_id]);

$like=$stmt->fetch();

if($like){

$pdo->prepare("DELETE FROM likes WHERE id=?")->execute([$like['id']]);

}else{

$pdo->prepare("INSERT INTO likes(user_id,post_id) VALUES(?,?)")
->execute([$user_id,$post_id]);

}

header("Location: index.php");