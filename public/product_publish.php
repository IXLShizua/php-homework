<?php

require_once __DIR__ . '/../helpers.php';

$user = requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/index.php');
}

checkCsrf();

$id = (int) ($_POST['id'] ?? 0);

$stmt = db()->prepare(
    'SELECT id, user_id, is_published FROM products WHERE id = :id'
);
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    flash('Товар не найден.');
} elseif ((int) $product['user_id'] !== (int) $user['id']) {
    flash('Можно публиковать только свои товары.');
} else {
    $update = db()->prepare(
        'UPDATE products SET is_published = 1 - is_published, updated_at = NOW()
         WHERE id = :id AND user_id = :user_id'
    );
    $update->execute([':id' => $id, ':user_id' => $user['id']]);
    flash('Статус публикации изменён.');
}

redirect('/index.php');
