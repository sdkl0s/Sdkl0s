<?php
require 'db.php';
if(!isset($_SESSION['user'])) exit;

$pdo->prepare("INSERT INTO reposts(post_id,user_id) VALUES(?,?)")
->execute([$_POST['post_id'],$_SESSION['user']['id']]);

header("Location:index.php");
?>
