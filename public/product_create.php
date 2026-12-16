<?php

require_once __DIR__ . '/../helpers.php';

$user = requireAuth();

$errors = [];
$productTitle = '';
$description = '';
$price = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    $productTitle = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');

    if (textLength($productTitle) < 3 || textLength($productTitle) > 255) {
        $errors[] = 'Название должно быть от 3 до 255 символов.';
    }

    if ($description === '') {
        $errors[] = 'Описание не может быть пустым.';
    }

    if (!is_numeric($price) || (float) $price < 0) {
        $errors[] = 'Цена должна быть неотрицательным числом.';
    }

    $image = null;

    if (!$errors) {
        try {
            $image = saveProductImage($_FILES['image'] ?? []);
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {
        $stmt = db()->prepare(
            'INSERT INTO products (user_id, title, description, price,
                                   image, is_published, created_at)
             VALUES (:user_id, :title, :description, :price,
                     :image, 0, NOW())'
        );
        $stmt->execute([
            ':user_id' => $user['id'],
            ':title' => $productTitle,
            ':description' => $description,
            ':price' => $price,
            ':image' => $image,
        ]);

        flash('Товар добавлен.');
        redirect('/index.php');
    }
}

$title = 'Новый товар';
require __DIR__ . '/../templates/header.php';
?>
<h1>Новый товар</h1>

<?php foreach ($errors as $error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endforeach; ?>

<form class="card form" action="/product_create.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label for="title">Название</label>
    <input id="title" type="text" name="title" value="<?= e($productTitle) ?>" minlength="3" maxlength="255" required>

    <label for="description">Описание</label>
    <textarea id="description" name="description" rows="4" required><?= e($description) ?></textarea>

    <label for="price">Цена, ₽</label>
    <input id="price" type="number" name="price" value="<?= e($price) ?>" min="0" step="0.01" required>

    <label for="image">Фото (JPEG, PNG, GIF или WebP, до 2 МБ)</label>
    <input id="image" type="file" name="image" accept="image/*">

    <button class="button" type="submit">Добавить</button>
</form>
<?php require __DIR__ . '/../templates/footer.php';
