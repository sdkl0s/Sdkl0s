<?php
require 'db.php';
$q = $_GET['q'] ?? '';
$stmt = $pdo->prepare("SELECT * FROM users WHERE name LIKE ? LIMIT 50");
$stmt->execute(["%$q%"]);
$users = $stmt->fetchAll();
?>

<link rel="stylesheet" href="style.css">
<?php include 'header.php'; ?>

<div class="container">
<h2>Результаты поиска: <?= htmlspecialchars($q) ?></h2>
<?php foreach($users as $u): ?>
<div class="card user-line">
<img src="uploads/avatars/<?= $u['avatar'] ?: 'default.png' ?>" class="avatar">
<a href="profile.php?id=<?= $u['id'] ?>"><?= htmlspecialchars($u['name']) ?></a>
</div>
<?php endforeach; ?>
</div>