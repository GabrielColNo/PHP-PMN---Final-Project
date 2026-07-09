<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['titre'] ?? ''));
    $content = trim((string) ($_POST['contenu'] ?? ''));

    if ($title !== '' && $content !== '') {
        $stmt = $pdo->prepare('INSERT INTO articles (titre, contenu) VALUES (:titre, :contenu)');
        $stmt->execute(['titre' => $title, 'contenu' => $content]);
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP7 - New Article</title>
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
            <h1>New Article</h1>
            <p>Create a new blog entry.</p>
        </section>

        <section class="stack">
            <article class="card">
                <form method="post">
                    <input type="text" name="titre" placeholder="Title" required>
                    <textarea name="contenu" placeholder="Content" rows="10" required></textarea>
                    <button type="submit">Publish</button>
                    <a href="index.php">Cancel</a>
                </form>
            </article>
        </section>
    </main>
</body>
</html>
