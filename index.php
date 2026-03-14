<?php
require 'db.php';

$search = $_GET['search'] ?? '';

if ($search) {
    $stmt = $pdo->prepare("SELECT id, name FROM users WHERE name LIKE ?");
    $stmt->execute(["%$search%"]);
    $users = $stmt->fetchAll();
} else {
    $users = $pdo->query("SELECT id, name FROM users")->fetchAll();
}

$posts = $pdo->query("
SELECT posts.*, users.name,
(SELECT COUNT(*) FROM likes WHERE post_id = posts.id) AS likes
FROM posts
JOIN users ON users.id = posts.user_id
ORDER BY posts.created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Главная</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<div class="header">
<a href="index.php">Главная</a>

<?php if(isset($_SESSION['user'])): ?>
<a href="create_post.php">Создать пост</a>
<a href="profile.php?id=<?= $_SESSION['user']['id'] ?>">Мой профиль</a>
<a href="logout.php">Выйти</a>
<?php else: ?>
<a href="login.php">Вход</a>
<a href="register.php">Регистрация</a>
<?php endif; ?>
</div>


<h3>Поиск пользователей</h3>

<form method="get">
<input name="search" placeholder="Введите имя пользователя" value="<?= htmlspecialchars($search) ?>">
<button type="submit">Поиск</button>
</form>


<div class="users-list">
<?php foreach($users as $u): ?>
<a class="user-link" href="profile.php?id=<?= $u['id'] ?>">
<?= htmlspecialchars($u['name']) ?>
</a>
<?php endforeach; ?>
</div>


<h2>Лента постов</h2>

<?php foreach($posts as $p): ?>

<div class="card">

<h3><?= htmlspecialchars($p['title']) ?></h3>

<?php if($p['image']): ?>
<img src="uploads/posts/<?= htmlspecialchars($p['image']) ?>" class="post-img">
<?php endif; ?>

<p><?= nl2br(htmlspecialchars($p['content'])) ?></p>

<p>
Автор:
<a href="profile.php?id=<?= $p['user_id'] ?>">
<?= htmlspecialchars($p['name']) ?>
</a>
</p>

<p>❤️ <?= $p['likes'] ?></p>

<?php if(isset($_SESSION['user'])): ?>
<form method="post" action="like.php">
<input type="hidden" name="post_id" value="<?= $p['id'] ?>">
<button type="submit">Лайк</button>
</form>
<?php endif; ?>


<h4>Комментарии</h4>

<?php
$comments = $pdo->prepare("
SELECT comments.*, users.name
FROM comments
JOIN users ON users.id = comments.user_id
WHERE post_id = ?
ORDER BY comments.created_at DESC
");
$comments->execute([$p['id']]);
$comments = $comments->fetchAll();
?>

<?php foreach($comments as $c): ?>
<p>
<b><?= htmlspecialchars($c['name']) ?>:</b>
<?= htmlspecialchars($c['content']) ?>
</p>
<?php endforeach; ?>


<?php if(isset($_SESSION['user'])): ?>
<form method="post" action="comment.php">
<input type="hidden" name="post_id" value="<?= $p['id'] ?>">
<input name="content" placeholder="Комментарий">
<button type="submit">Отправить</button>
</form>
<?php endif; ?>

</div>

<?php endforeach; ?>

</div>

</body>
</html>
