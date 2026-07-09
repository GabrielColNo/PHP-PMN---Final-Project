<?php

declare(strict_types=1);

session_start();

if (isset($_SESSION['user'])) {
    header('Location: profil.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP5 - Login</title>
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
            <h1>Login</h1>
            <p>Use one of the demo users to sign in.</p>
        </section>

        <section class="stack">
            <article class="card">
                <?php if (isset($_GET['erreur'])): ?>
                    <p class="notice error">Invalid credentials.</p>
                <?php endif; ?>
                <form method="post" action="verifier.php">
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="motdepasse" placeholder="Password" required>
                    <button type="submit">Sign in</button>
                </form>
            </article>
        </section>
    </main>
</body>
</html>
