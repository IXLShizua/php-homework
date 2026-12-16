# Домашняя работа

CRUD-приложение «Мини-маркетплейс» (вариант 1).

Номер зачётки 09509521 оканчивается на 1: `1 mod 5 = 1`, значит вариант 1.

## Возможности

- регистрация и вход по email и паролю (сессии);
- добавление товара с фото (JPEG, PNG, GIF или WebP до 2 МБ);
- редактирование и удаление только своих товаров;
- публикация и снятие с публикации;
- авторизованный пользователь видит все товары;
- гость видит только опубликованные товары.

## Структура

```
config.php            настройки
db.php                подключение (PDO)
helpers.php           сессия, CSRF, загрузка изображений
public/
  index.php           список товаров
  product_create.php  создание
  product_edit.php    редактирование
  product_publish.php публикация
  product_delete.php  удаление
  register.php
  login.php
  logout.php
  styles.css
  uploads/            загруженные фото (создаётся автоматически)
templates/
  header.php
  footer.php
sql/
  schema.sql
  seed.sql
```

## Запуск

```bash
mysql -h 127.0.0.1 -P 3307 -u root < sql/schema.sql
mysql -h 127.0.0.1 -P 3307 -u root < sql/seed.sql
php -S 127.0.0.1:8082 -t public
```

В Docker:

```bash
docker compose up --build -d
```

Приложение: `http://127.0.0.1:8082/`.

Тестовые пользователи (пароль `password123`):
`alice@example.com`, `bob@example.com`, `charlie@example.com`.

## Git

Репозиторий: <https://github.com/IXLShizua/php-homework>.
