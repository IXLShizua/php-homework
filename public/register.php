<?php

require_once __DIR__ . '/../helpers.php';

if (currentUser() !== null) {
    redirect('/index.php');
}

$errors = [];
$username = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordRepeat = $_POST['password_repeat'] ?? '';

    if (textLength($username) < 3 || textLength($username) > 50) {
        $errors[] = 'Имя должно быть от 3 до 50 символов.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный адрес электронной почты.';
    }

    if (strlen($password) < 6) {
        $errors[] = 'Пароль должен содержать минимум 6 символов.';
    }

    if ($password !== $passwordRepeat) {
        $errors[] = 'Пароли не совпадают.';
    }

    if (!$errors) {
        $stmt = db()->prepare('SELECT id FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);

        if ($stmt->fetch()) {
            $errors[] = 'Пользователь с такой почтой уже зарегистрирован.';
        } else {
            $stmt = db()->prepare(
                'INSERT INTO users (username, email, password_hash, created_at)
                 VALUES (:username, :email, :hash, NOW())'
            );
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);

            flash('Регистрация прошла успешно. Теперь войдите.');
            redirect('/login.php');
        }
    }
}

$title = 'Регистрация';
require __DIR__ . '/../templates/header.php';
?>
<h1>Регистрация</h1>

<?php foreach ($errors as $error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endforeach; ?>

<form class="card form" action="/register.php" method="post">
    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">

    <label for="username">Имя в чате</label>
    <input id="username" type="text" name="username" value="<?= e($username) ?>"
           minlength="3" maxlength="50" required>

    <label for="email">Электронная почта</label>
    <input id="email" type="email" name="email" value="<?= e($email) ?>" required>

    <label for="password">Пароль</label>
    <input id="password" type="password" name="password" minlength="6" required>

    <label for="password_repeat">Повторите пароль</label>
    <input id="password_repeat" type="password" name="password_repeat" minlength="6" required>

    <button class="button" type="submit">Зарегистрироваться</button>
    <p>Уже есть аккаунт? <a href="/login.php">Войти</a></p>
</form>
<?php require __DIR__ . '/../templates/footer.php';
