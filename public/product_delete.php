<?php

require_once __DIR__ . '/../helpers.php';

$user = requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/index.php');
}

checkCsrf();

$id = (int) ($_POST['id'] ?? 0);

$stmt = db()->prepare('SELECT id, user_id, image FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    flash('Товар не найден.');
} elseif ((int) $product['user_id'] !== (int) $user['id']) {
    flash('Можно удалять только свои товары.');
} else {
    $delete = db()->prepare(
        'DELETE FROM products WHERE id = :id AND user_id = :user_id'
    );
    $delete->execute([':id' => $id, ':user_id' => $user['id']]);
    deleteProductImage($product['image']);
    flash('Товар удалён.');
}

redirect('/index.php');
