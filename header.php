<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>SDKL0S+</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="header">
    <div class="logo">SDKL0S+</div>

    <div class="nav">
        <a href="index.php">Лента</a>

        <?php if(isset($_SESSION['user'])): ?>

            <a href="create_post.php">Создать</a>
            <a href="profile.php?id=<?= $_SESSION['user']['id'] ?>">Профиль</a>
            <a href="logout.php">Выйти</a>

        <?php else: ?>

            <a href="login.php">Вход</a>
            <a href="register.php">Регистрация</a>

        <?php endif; ?>

    </div>
</div>