<?php

require_once __DIR__ . '/../helpers.php';

$user = currentUser();

$sql = 'SELECT p.*, u.username
        FROM products p
        JOIN users u ON u.id = p.user_id';

if ($user === null) {
    $sql .= ' WHERE p.is_published = 1';
}

$sql .= ' ORDER BY p.created_at DESC';

$products = db()->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$title = 'Товары';
require __DIR__ . '/../templates/header.php';
?>
<h1>Маленький маркетплейс</h1>

<?php if ($user): ?>
    <p><a class="button" href="/product_create.php">Добавить товар</a></p>
<?php else: ?>
    <p class="card">
        Чтобы добавить товар, <a href="/login.php">войдите</a>
        или <a href="/register.php">зарегистрируйтесь</a>.
    </p>
<?php endif; ?>

<div class="products">
    <?php foreach ($products as $product): ?>
        <?php
        $isOwner = $user !== null
            && (int) $product['user_id'] === (int) $user['id'];
        ?>
        <article class="card product">
            <?php if ($product['image']): ?>
                <img class="product__image"
                     src="/uploads/<?= e($product['image']) ?>"
                     alt="<?= e($product['title']) ?>">
            <?php else: ?>
                <div class="product__image product__image--empty">Нет фото</div>
            <?php endif; ?>

            <div class="product__body">
                <div class="product__head">
                    <h2><?= e($product['title']) ?></h2>
                    <span class="price"><?= number_format((float) $product['price'], 2, ',', ' ') ?> ₽</span>
                </div>

                <p><?= nl2br(e($product['description'])) ?></p>

                <p class="product__meta">
                    Продавец: <?= e($product['username']) ?>, <?= e($product['created_at']) ?>
                    <?php if ((int) $product['is_published'] === 1): ?>
                        <span class="badge badge--published">Опубликован</span>
                    <?php else: ?>
                        <span class="badge badge--draft">Черновик</span>
                    <?php endif; ?>
                </p>

                <?php if ($isOwner): ?>
                    <div class="product__actions">
                        <a class="button button--small"
                           href="/product_edit.php?id=<?= (int) $product['id'] ?>">Редактировать</a>

                        <form action="/product_publish.php" method="post">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                            <button class="button button--small" type="submit">
                                <?= (int) $product['is_published'] === 1 ? 'Снять с публикации' : 'Опубликовать' ?>
                            </button>
                        </form>

                        <form action="/product_delete.php" method="post"
                              onsubmit="return confirm('Удалить товар?');">
                            <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                            <button class="button button--small button--danger" type="submit">Удалить</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/../templates/footer.php';
