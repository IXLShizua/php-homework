<?php


function config(): array
{
    return require __DIR__ . '/config.php';
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $db = config()['db'];
        $dsn = 'mysql:host=' . $db['host'] . ';port=' . $db['port']
            . ';dbname=' . $db['name'] . ';charset=utf8mb4';

        try {
            $pdo = new PDO($dsn, $db['user'], $db['pass']);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo 'Ошибка подключения к базе данных: ' . $e->getMessage();
            exit(1);
        }
    }

    return $pdo;
}
