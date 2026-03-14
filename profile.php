<?php
session_start();
require 'db.php';

$id = $_GET['id'] ?? 0;

// Данные пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch();

// Посты пользователя
$posts_stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id=? ORDER BY created_at DESC");
$posts_stmt->execute([$id]);
$posts = $posts_stmt->fetchAll();

// Подписчики и подписки
$followers_count = $pdo->prepare("SELECT COUNT(*) FROM follows WHERE following_id=?");
$followers_count->execute([$id]);
$followers_count = $followers_count->fetchColumn();

$following_count = $pdo->prepare("SELECT COUNT(*) FROM follows WHERE follower_id=?");
$following_count->execute([$id]);
$following_count = $following_count->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($user['name']) ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

<div class="profile-header">
    <img src="<?= !empty($user['avatar']) && file_exists('uploads/avatars/'.$user['avatar']) ? 'uploads/avatars/'.$user['avatar'] : 'assets/default_avatar.png' ?>" class="avatar">
    <div class="info-right">
        <h2><?= htmlspecialchars($user['name']) ?></h2>
        <p>Email: <?= htmlspecialchars($user['email']) ?></p>
        <p>Подписчики: <?= $followers_count ?> | Подписки: <?= $following_count ?></p>

        <?php if(isset($_SESSION['user']) && $_SESSION['user']['id'] != $user['id']): ?>
            <?php
            $check = $pdo->prepare("SELECT id FROM follows WHERE follower_id=? AND following_id=?");
            $check->execute([$_SESSION['user']['id'],$user['id']]);
            $is_following = $check->fetch() ? true : false;
            ?>
            <button class="follow-btn" data-user-id="<?= $user['id'] ?>">
                <?= $is_following ? 'Отписаться' : 'Подписаться' ?>
            </button>
        <?php endif; ?>

        <?php if(isset($_SESSION['user']) && $_SESSION['user']['id'] == $user['id']): ?>
            <a href="edit_profile.php" class="btn-edit-profile">Редактировать профиль</a>
        <?php endif; ?>
    </div>
</div>

<h3>Посты пользователя</h3>
<?php foreach($posts as $p): ?>
<div class="card">
    <h4><?= htmlspecialchars($p['title']) ?></h4>
    <p><?= nl2br(htmlspecialchars($p['content'])) ?></p>
    <?php if(!empty($p['image']) && file_exists("uploads/posts/".$p['image'])): ?>
        <img src="uploads/posts/<?= htmlspecialchars($p['image']) ?>" alt="" width="200">
    <?php endif; ?>

    <?php if(isset($_SESSION['user']) && $_SESSION['user']['id']==$p['user_id']): ?>
        <a href="edit_post.php?id=<?= $p['id'] ?>">Редактировать</a>
        <a href="delete_post.php?id=<?= $p['id'] ?>" onclick="return confirm('Удалить пост?')">Удалить</a>
    <?php endif; ?>
    <?php
// Получаем комментарии для поста
$stmt = $pdo->prepare("
    SELECT comments.*, users.name as user_name 
    FROM comments 
    JOIN users ON comments.user_id = users.id 
    WHERE post_id=? 
    ORDER BY created_at DESC
");
$stmt->execute([$p['id']]);
$comments = $stmt->fetchAll();
?>
<div class="comments-section">
    <h4>Комментарии (<?= count($comments) ?>)</h4>
    <div class="comments-list">
        <?php foreach($comments as $c): ?>
            <div class="comment">
                <strong><?= htmlspecialchars($c['user_name']) ?>:</strong>
                <span><?= nl2br(htmlspecialchars($c['content'])) ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if(isset($_SESSION['user'])): ?>
    <form class="comment-form" data-post-id="<?= $p['id'] ?>">
        <textarea name="content" placeholder="Ваш комментарий" required></textarea>
        <button type="submit">Отправить</button>
    </form>
    <?php endif; ?>
</div>
</div>
<?php endforeach; ?>

</div>


<script>
document.querySelectorAll('.follow-btn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        let user_id = btn.dataset.userId;
        fetch('follow.php',{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:'user_id='+user_id
        }).then(res=>res.text())
        .then(res=>{
            btn.textContent = res==='followed' ? 'Отписаться' : 'Подписаться';
        });
    });
});
</script>
</body>
</html>