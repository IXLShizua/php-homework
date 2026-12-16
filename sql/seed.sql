USE php_homework;

INSERT INTO users (username, email, password_hash, created_at) VALUES
    ('Алиса', 'alice@example.com', '$2y$12$AB3CYRvenOZ8OO8CB9xGF.BvEuzVKa0.y1iDpT6TKxdBfMKOn7f/.', NOW() - INTERVAL 10 DAY),
    ('Боб', 'bob@example.com', '$2y$12$0yFWQ7qwyBIbcs/RPYL.xO5tFnRwWyB4srrsT79IILuyrGNL8PGdm', NOW() - INTERVAL 9 DAY),
    ('Чарли', 'charlie@example.com', '$2y$12$sQiOlAKmpCchwhMhrqNLjOx4Mo2ItNVK5yzufWFmPpTJF6ElRyX2G', NOW() - INTERVAL 8 DAY);

INSERT INTO products (user_id, title, description, price, image, is_published, created_at) VALUES
    (1, 'Ноутбук', 'Рабочий ноутбук, 16 ГБ памяти, состояние хорошее.', 45000.00, NULL, 1, NOW() - INTERVAL 5 DAY),
    (1, 'Наушники', 'Беспроводные наушники, почти новые.', 3500.00, NULL, 0, NOW() - INTERVAL 4 DAY),
    (2, 'Книга по PHP', 'Учебник по PHP и MySQL, без пометок.', 900.00, NULL, 1, NOW() - INTERVAL 3 DAY),
    (2, 'Клавиатура', 'Механическая клавиатура, переключатели красные.', 2500.00, NULL, 0, NOW() - INTERVAL 2 DAY),
    (3, 'Кофе', 'Свежая наполовину упаковка, подойдёт для кофемашины.', 450.00, NULL, 1, NOW() - INTERVAL 1 DAY);
