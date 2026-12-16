<?php

require_once __DIR__ . '/../helpers.php';

if (currentUser() !== null) {
    redirect('/index.php');
}

$error = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare(
        'SELECT id, password_hash FROM users WHERE email = :email'
    );
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        flash('Вы вошли в аккаунт.');
        redirect('/index.php');
    }

    $error = 'Неверная почта или пароль.';
}

$title = 'Вход';
require __DIR__ . '/../templates/header.php';
?>
<h1>Вход</h1>

<?php if ($error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form class="card form" action="/login.php" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label for="email">Электронная почта</label>
    <input id="email" type="email" name="email" value="<?= e($email) ?>" required>

    <label for="password">Пароль</label>
    <input id="password" type="password" name="password" required>

    <button class="button" type="submit">Войти</button>
    <p>Нет аккаунта? <a href="/register.php">Зарегистрироваться</a></p>
</form>
<?php require __DIR__ . '/../templates/footer.php';
