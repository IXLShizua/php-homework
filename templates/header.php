<?php

require_once __DIR__ . '/../helpers.php';

$user = currentUser();
$flashMessage = flash();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Товары') ?> | <?= e(config()['site_name']) ?></title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="header">
    <div class="header__inner">
        <a class="logo" href="/index.php"><?= e(config()['site_name']) ?></a>
        <nav class="menu">
            <a class="menu__link" href="/index.php">Главная</a>
            <?php if ($user): ?>
                <a class="menu__link" href="/product_create.php">Добавить товар</a>
                <span class="menu__user">Привет, <?= e($user['username']) ?>!</span>
                <a class="menu__link" href="/logout.php">Выйти</a>
            <?php else: ?>
                <a class="menu__link" href="/login.php">Вход</a>
                <a class="menu__link" href="/register.php">Регистрация</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main">
    <?php if ($flashMessage): ?>
        <div class="flash"><?= e($flashMessage) ?></div>
    <?php endif; ?>
