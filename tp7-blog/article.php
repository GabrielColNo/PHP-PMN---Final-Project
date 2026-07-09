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
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars((string) $article['titre'], ENT_QUOTES, 'UTF-8'); ?></title>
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
            <h1><?php echo htmlspecialchars((string) $article['titre'], ENT_QUOTES, 'UTF-8'); ?></h1>
            <p><?php echo htmlspecialchars((string) $article['date_creation'], ENT_QUOTES, 'UTF-8'); ?></p>
        </section>

        <section class="stack">
            <article class="card">
                <p><?php echo nl2br(htmlspecialchars((string) $article['contenu'], ENT_QUOTES, 'UTF-8')); ?></p>
                <div class="link-row">
                    <a href="index.php">Back</a>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
