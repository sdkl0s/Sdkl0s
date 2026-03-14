<?php
require 'db.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
die("Нет доступа");
}

if(isset($_GET['block'])){
$pdo->prepare("UPDATE users SET blocked=1 WHERE id=?")->execute([$_GET['block']]);
}

if(isset($_GET['unblock'])){
$pdo->prepare("UPDATE users SET blocked=0 WHERE id=?")->execute([$_GET['unblock']]);
}

$users=$pdo->query("SELECT * FROM users");
?>

<link rel="stylesheet" href="style.css">

<div class="container">

<h2>Админ панель</h2>

<?php foreach($users as $u): ?>

<div class="card">

<?= $u['name'] ?> (<?= $u['email'] ?>)

<?php if($u['role']!='admin'): ?>

<?php if($u['blocked']): ?>
<a href="?unblock=<?= $u['id'] ?>">Разблокировать</a>
<?php else: ?>
<a href="?block=<?= $u['id'] ?>">Заблокировать</a>
<?php endif; ?>

<?php endif; ?>

</div>

<?php endforeach; ?>

</div>
