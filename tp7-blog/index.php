<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
$stmt = $pdo->query('SELECT * FROM articles ORDER BY date_creation DESC');
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP7 - Blog MySQL</title>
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
            <h1>TP7 - Blog MySQL</h1>
            <p>CRUD articles using PDO and MySQL.</p>
        </section>

        <section class="stack">
            <article class="card">
                <div class="link-row">
                    <a href="ajouter.php">New article</a>
                </div>
            </article>

            <?php foreach ($articles as $article): ?>
                <article class="card article">
                    <h2><?php echo htmlspecialchars((string) $article['titre'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p><small><?php echo htmlspecialchars((string) $article['date_creation'], ENT_QUOTES, 'UTF-8'); ?></small></p>
                    <p><?php echo nl2br(htmlspecialchars(substr((string) $article['contenu'], 0, 200), ENT_QUOTES, 'UTF-8')); ?>...</p>
                    <div class="link-row">
                        <a href="article.php?id=<?php echo (int) $article['id']; ?>">Read more</a>
                        <a href="modifier.php?id=<?php echo (int) $article['id']; ?>">Edit</a>
                        <a href="supprimer.php?id=<?php echo (int) $article['id']; ?>" onclick="return confirm('Delete article?')">Delete</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>
