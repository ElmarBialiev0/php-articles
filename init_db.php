<?php
$db = new PDO('sqlite:' . __DIR__ . '/articles.db');

$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nickname TEXT NOT NULL,
    email TEXT
)");

$db->exec("CREATE TABLE IF NOT EXISTS articles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    content TEXT NOT NULL,
    user_id INTEGER,
    FOREIGN KEY (user_id) REFERENCES users(id)
)");

$db->exec("INSERT INTO users (nickname, email) VALUES
('elmar_dev', 'elmar@mail.ru'),
('anna_writer', 'anna@mail.ru'),
('max_coder', 'max@mail.ru')
");

$db->exec("INSERT INTO articles (title, content, user_id) VALUES
('Первая статья', 'Содержимое первой статьи. Здесь может быть длинный текст.', 1),
('Вторая статья', 'Содержимое второй статьи. Ещё немного текста для примера.', 2),
('Третья статья', 'Содержимое третьей статьи. Интересный материал.', 1),
('Четвёртая статья', 'Содержимое четвёртой статьи. Полезная информация.', 3)
");

echo "База данных создана успешно!";
?>
