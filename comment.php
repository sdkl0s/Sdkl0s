<?php
require 'db.php';

if(!isset($_SESSION['user'])) exit;

$post_id=$_POST['post_id'];
$content=$_POST['content'];

$pdo->prepare("INSERT INTO comments(user_id,post_id,content)
VALUES(?,?,?)")
->execute([$_SESSION['user']['id'],$post_id,$content]);

header("Location: index.php");