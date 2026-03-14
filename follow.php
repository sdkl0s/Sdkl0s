<?php
require 'db.php';

if(!isset($_SESSION['user'])) exit;

$target_id=$_POST['user_id'];
$follower_id=$_SESSION['user']['id'];

$stmt=$pdo->prepare("SELECT id FROM follows WHERE follower_id=? AND following_id=?");
$stmt->execute([$follower_id,$target_id]);

$follow=$stmt->fetch();

if($follow){

$pdo->prepare("DELETE FROM follows WHERE id=?")->execute([$follow['id']]);
echo "unfollowed";

}else{

$pdo->prepare("INSERT INTO follows(follower_id,following_id) VALUES(?,?)")
->execute([$follower_id,$target_id]);
echo "followed";

}