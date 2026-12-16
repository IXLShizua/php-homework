<?php

require_once __DIR__ . '/db.php';


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function textLength(string $text): int
{
    return function_exists('mb_strlen') ? mb_strlen($text) : strlen($text);
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function currentUser(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT id, username, email FROM users WHERE id = :id');
    $stmt->execute([':id' => $_SESSION['user_id']]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    return $user ?: null;
}

function requireAuth(): array
{
    $user = currentUser();

    if ($user === null) {
        redirect('/login.php');
    }

    return $user;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function checkCsrf(): void
{
    $expected = $_SESSION['csrf'] ?? '';
    $token = $_POST['csrf'] ?? '';

    if (!is_string($expected) || $expected === ''
        || !is_string($token) || !hash_equals($expected, $token)) {
        http_response_code(400);
        echo 'Ошибка: неверный CSRF-токен.';
        exit;
    }
}

function flash(?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }

    $result = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $result;
}

function saveProductImage(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Ошибка загрузки изображения');
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Изображение больше 2 МБ');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Допустимы только JPEG, PNG, GIF и WebP');
    }

    $name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $dir = __DIR__ . '/public/uploads';

    if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
        throw new RuntimeException('Не удалось создать папку для изображений');
    }

    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        throw new RuntimeException('Не удалось сохранить изображение');
    }

    return $name;
}

function deleteProductImage(?string $name): void
{
    if ($name !== null && $name !== '') {
        @unlink(__DIR__ . '/public/uploads/' . $name);
    }
}
