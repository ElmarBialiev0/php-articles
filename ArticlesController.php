<?php
class ArticlesController {
    private $db;

    public function __construct() {
        $this->db = new PDO('sqlite:' . __DIR__ . '/articles.db');
    }

    private function layout(string $content, string $title = 'Мой блог'): string {
        return '<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . $title . '</title>
    <link rel="stylesheet" href="/articles/style.css">
</head>
<body>
<header>
    <a href="/articles/">Все статьи</a>
</header>
<main>' . $content . '</main>
<footer></footer>
</body>
</html>';
    }

    public function index() {
        $articles = $this->db->query("SELECT * FROM articles")->fetchAll(PDO::FETCH_ASSOC);

        $content = '<h2>Все статьи</h2><div class="article-list">';
        foreach ($articles as $article) {
            $content .= '
            <a href="/articles/show/' . $article['id'] . '" class="article-card">
                <span class="article-title">' . htmlspecialchars($article['title']) . '</span>
            </a>';
        }
        $content .= '</div>';

        echo $this->layout($content, 'Все статьи');
    }

    public function show(string $id) {
        // Запрос на получение статьи
        $stmt = $this->db->prepare("SELECT * FROM articles WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$article) {
            http_response_code(404);
            echo $this->layout('<p>Статья не найдена</p>', '404');
            return;
        }

        // Запрос на получение автора
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $article['user_id']]);
        $author = $stmt->fetch(PDO::FETCH_ASSOC);

        $content = '
        <div class="article-box">
            <h2>' . htmlspecialchars($article['title']) . '</h2>
            <p class="article-author">Автор: <strong>' . htmlspecialchars($author['nickname']) . '</strong></p>
            <p class="article-content">' . htmlspecialchars($article['content']) . '</p>
            <a href="/articles/" class="form-btn">← Назад</a>
        </div>';

        echo $this->layout($content, htmlspecialchars($article['title']));
    }
}
?>
