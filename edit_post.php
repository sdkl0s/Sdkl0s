<?php
session_start();
require 'db.php';

$post_id = $_GET['id'] ?? 0;

// Создаём папку для постов, если нет
if(!is_dir('uploads/posts')){
    mkdir('uploads/posts', 0777, true);
}

// Получаем пост
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id=?");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if(!$post || $post['user_id'] != $_SESSION['user']['id']){
    die('Пост не найден или доступ запрещён');
}

$error = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image_name = $post['image'];

    if(empty($title) || empty($content)){
        $error = 'Заполните все поля';
    } else {
        if(isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
            $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif'];
            if(!in_array($ext,$allowed)){
                $error = 'Недопустимый формат картинки';
            } else {
                $new_image = time().'_'.basename($_FILES['image']['name']);
                $target = 'uploads/posts/'.$new_image;
                if(move_uploaded_file($_FILES['image']['tmp_name'],$target)){
                    if(!empty($post['image']) && file_exists('uploads/posts/'.$post['image'])){
                        unlink('uploads/posts/'.$post['image']);
                    }
                    $image_name = $new_image;
                } else {
                    $error = 'Ошибка загрузки картинки';
                }
            }
        }

        if(!$error){
            $stmt = $pdo->prepare("UPDATE posts SET title=?, content=?, image=? WHERE id=?");
            $stmt->execute([$title,$content,$image_name,$post_id]);
            header('Location: profile.php?id='.$_SESSION['user']['id']);
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Редактировать пост</title>
<link rel="stylesheet" href="style.css">
<?php include 'header.php'; ?>
</head>
<body>
<div class="container">
    <div class="auth-box">
<h1>Редактировать пост</h1>
<?php if($error) echo "<p class='error'>$error</p>"; ?>
<form action="" method="post" enctype="multipart/form-data">
    <label>Заголовок</label>
    <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
    <label>Содержание</label>
    <textarea name="content" required><?= htmlspecialchars($post['content']) ?></textarea>
    <?php if($post['image'] && file_exists('uploads/posts/'.$post['image'])): ?>
        <p>Текущая картинка:</p>
        <img src="uploads/posts/<?= $post['image'] ?>" width="200">
    <?php endif; ?>
    <label>Сменить картинку (необязательно)</label>
    <input type="file" name="image" accept="image/*">
    <button type="submit">Сохранить</button>
</form>
</div>
    </div>
</body>
</html>