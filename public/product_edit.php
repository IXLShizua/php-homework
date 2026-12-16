<?php

require_once __DIR__ . '/../helpers.php';

$user = requireAuth();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = db()->prepare('SELECT * FROM products WHERE id = :id');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    flash('Товар не найден.');
    redirect('/index.php');
}

if ((int) $product['user_id'] !== (int) $user['id']) {
    flash('Можно редактировать только свои товары.');
    redirect('/index.php');
}

$errors = [];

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

    $image = $product['image'];

    if (!$errors) {
        try {
            $newImage = saveProductImage($_FILES['image'] ?? []);
            if ($newImage !== null) {
                deleteProductImage($product['image']);
                $image = $newImage;
            }
        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }

    if (!$errors) {
        $update = db()->prepare(
            'UPDATE products
             SET title = :title, description = :description, price = :price,
                 image = :image, updated_at = NOW()
             WHERE id = :id AND user_id = :user_id'
        );
        $update->execute([
            ':title' => $productTitle,
            ':description' => $description,
            ':price' => $price,
            ':image' => $image,
            ':id' => $id,
            ':user_id' => $user['id'],
        ]);

        flash('Товар изменён.');
        redirect('/index.php');
    }

    $product['title'] = $productTitle;
    $product['description'] = $description;
    $product['price'] = $price;
}

$title = 'Редактирование товара';
require __DIR__ . '/../templates/header.php';
?>
<h1>Редактирование товара</h1>

<?php foreach ($errors as $error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endforeach; ?>

<form class="card form" action="/product_edit.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">

    <label for="title">Название</label>
    <input id="title" type="text" name="title" value="<?= e($product['title']) ?>"
           minlength="3" maxlength="255" required>

    <label for="description">Описание</label>
    <textarea id="description" name="description" rows="4" required><?= e($product['description']) ?></textarea>

    <label for="price">Цена, ₽</label>
    <input id="price" type="number" name="price" value="<?= e($product['price']) ?>"
           min="0" step="0.01" required>

    <?php if ($product['image']): ?>
        <p>Текущее фото:</p>
        <img class="product__image" src="/uploads/<?= e($product['image']) ?>" alt="Фото товара">
    <?php endif; ?>

    <label for="image">Новое фото (необязательно)</label>
    <input id="image" type="file" name="image" accept="image/*">

    <button class="button" type="submit">Сохранить</button>
    <a class="button button--secondary" href="/index.php">Отмена</a>
</form>
<?php require __DIR__ . '/../templates/footer.php';
