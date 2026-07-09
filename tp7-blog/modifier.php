<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM articles WHERE id = :id');
$stmt->execute(['id' => $id]);
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    http_response_code(404);
    echo 'Article not found';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['titre'] ?? ''));
    $content = trim((string) ($_POST['contenu'] ?? ''));

    if ($title !== '' && $content !== '') {
        $update = $pdo->prepare('UPDATE articles SET titre = :titre, contenu = :contenu WHERE id = :id');
        $update->execute(['titre' => $title, 'contenu' => $content, 'id' => $id]);
        header('Location: article.php?id=' . $id);
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP7 - Edit Article</title>
    <link rel="stylesheet" href="../tp-theme.css">
</head>
<body>
    <main class="page">
        <nav class="top-nav" aria-label="Main navigation">
            <a href="../day1.php">TP2</a>
            <a href="../day2.php">TP3</a>
            <a href="../tp4.php">TP4</a>
            <a href="../tp5-login/index.php">TP5</a>
            <a href="../tp6-galerie/index.php">TP6</a>
            <strong>TP7</strong>
            <a href="../tp8-auth/index.php">TP8</a>
            <a href="../tp9-panier/boutique.php">TP9</a>
            <a href="../bonus.php">Bonus</a>
            <a href="../final.php">Final</a>
        </nav>

        <section class="hero">
            <h1>Edit Article</h1>
            <p>Update article title and content.</p>
        </section>

        <section class="stack">
            <article class="card">
                <form method="post">
                    <input type="text" name="titre" value="<?php echo htmlspecialchars((string) $article['titre'], ENT_QUOTES, 'UTF-8'); ?>" required>
                    <textarea name="contenu" rows="10" required><?php echo htmlspecialchars((string) $article['contenu'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <button type="submit">Save</button>
                    <a href="index.php">Cancel</a>
                </form>
            </article>
        </section>
    </main>
</body>
</html>
