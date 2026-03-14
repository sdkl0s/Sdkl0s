<?php
session_start();
require 'db.php';

$post_id = $_GET['id'] ?? 0;

// Получаем пост и автора
$stmt = $pdo->prepare("SELECT posts.*, users.name as author_name, users.avatar as author_avatar FROM posts JOIN users ON posts.user_id=users.id WHERE posts.id=?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();
if(!$post) die('Пост не найден');

// Получаем комментарии
$comments_stmt = $pdo->prepare("SELECT comments.*, users.name as user_name, users.avatar as user_avatar FROM comments JOIN users ON comments.user_id=users.id WHERE post_id=? ORDER BY created_at DESC");
$comments_stmt->execute([$post_id]);
$comments = $comments_stmt->fetchAll();

// Лайки
$likes_stmt = $pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id=?");
$likes_stmt->execute([$post_id]);
$likes_count = $likes_stmt->fetchColumn();

$user_liked = false;
if(isset($_SESSION['user']['id'])){
    $check = $pdo->prepare("SELECT id FROM likes WHERE post_id=? AND user_id=?");
    $check->execute([$post_id,$_SESSION['user']['id']]);
    $user_liked = $check->fetch() ? true : false;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="style.css">
<title><?= htmlspecialchars($post['title']) ?></title>
</head>
<body>
<div class="container">

<article class="full-post">
    <div class="author">
        <?php if($post['author_avatar'] && file_exists('uploads/avatars/'.$post['author_avatar'])): ?>
            <img src="uploads/avatars/<?= $post['author_avatar'] ?>" class="avatar-small">
        <?php endif; ?>
        <strong><?= htmlspecialchars($post['author_name']) ?></strong>
    </div>
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>

    <?php if($post['image'] && file_exists('uploads/posts/'.$post['image'])): ?>
        <img src="uploads/posts/<?= $post['image'] ?>" width="400">
    <?php endif; ?>

    <div>
        <button class="like-btn" data-post-id="<?= $post_id ?>">
            <?= $user_liked ? '❤️' : '🤍' ?> <span><?= $likes_count ?></span>
        </button>
    </div>
</article>

<section class="comments">
    <h2>Комментарии</h2>
    <div id="comments-list">
        <?php foreach($comments as $c): ?>
            <div class="comment">
                <?php if($c['user_avatar'] && file_exists('uploads/avatars/'.$c['user_avatar'])): ?>
                    <img src="uploads/avatars/<?= $c['user_avatar'] ?>" class="avatar-small">
                <?php endif; ?>
                <strong><?= htmlspecialchars($c['user_name']) ?></strong>
                <span><?= date('d.m.Y H:i', strtotime($c['created_at'])) ?></span>
                <p><?= nl2br(htmlspecialchars($c['content'])) ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if(isset($_SESSION['user']['id'])): ?>
        <form id="comment-form">
            <textarea name="content" required placeholder="Ваш комментарий..."></textarea>
            <input type="hidden" name="post_id" value="<?= $post_id ?>">
            <button type="submit">Отправить</button>
        </form>
    <?php endif; ?>
</section>

<script>
document.getElementById('comment-form')?.addEventListener('submit', async e=>{
    e.preventDefault();
    const formData = new FormData(e.target);
    const res = await fetch('add_comment.php',{method:'POST',body:formData});
    const data = await res.json();
    if(data.success){
        let div = document.createElement('div');
        div.className='comment';
        div.innerHTML=`<strong>${data.user_name}</strong><span>${data.date}</span><p>${data.content.replace(/\n/g,'<br>')}</p>`;
        document.getElementById('comments-list').prepend(div);
        e.target.reset();
    } else alert(data.error);
});

// Лайки
document.querySelector('.like-btn')?.addEventListener('click', async e=>{
    const postId = e.target.dataset.postId;
    const res = await fetch('like.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'post_id='+postId});
    const text = await res.text();
    const span = e.target.querySelector('span');
    if(text==='liked'){ e.target.textContent='❤️ '+(parseInt(span.textContent)+1); }
    if(text==='unliked'){ e.target.textContent='🤍 '+(parseInt(span.textContent)-1); }
});
</script>

</div>
</body>
</html>