<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP5 - Profile</title>
    <link rel="stylesheet" href="../tp-theme.css">
</head>
<body>
    <main class="page">
        <nav class="top-nav" aria-label="Main navigation">
            <a href="../day1.php">TP2</a>
            <a href="../day2.php">TP3</a>
            <a href="../tp4.php">TP4</a>
            <strong>TP5</strong>
            <a href="../tp6-galerie/index.php">TP6</a>
            <a href="../tp7-blog/index.php">TP7</a>
            <a href="../tp8-auth/index.php">TP8</a>
            <a href="../tp9-panier/boutique.php">TP9</a>
            <a href="../bonus.php">Bonus</a>
            <a href="../final.php">Final</a>
        </nav>

        <section class="hero">
            <h1>Welcome, <?php echo htmlspecialchars((string) $_SESSION['user']['name'], ENT_QUOTES, 'UTF-8'); ?>!</h1>
            <p>Your session is active.</p>
        </section>

        <section class="stack">
            <article class="card">
                <p class="notice">Email: <?php echo htmlspecialchars((string) $_SESSION['user']['email'], ENT_QUOTES, 'UTF-8'); ?></p>
                <div class="link-row">
                    <a href="logout.php">Logout</a>
                    <a href="index.php">Back to TP5 Home</a>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
