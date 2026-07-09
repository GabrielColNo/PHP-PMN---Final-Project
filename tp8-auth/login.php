<?php

declare(strict_types=1);

session_start();

if (isset($_SESSION['user'])) {
    header('Location: profil.php');
    exit;
}

$file = __DIR__ . '/users.json';
$users = [];
$error = '';
$email = '';

if (file_exists($file)) {
    $decoded = json_decode((string) file_get_contents($file), true);
    if (is_array($decoded)) {
        $users = $decoded;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['motdepasse'] ?? '');

    foreach ($users as $user) {
        $userEmail = (string) ($user['email'] ?? '');
        $userPassword = (string) ($user['mot_de_passe'] ?? '');

        if (mb_strtolower($userEmail) === mb_strtolower($email) && password_verify($password, $userPassword)) {
            $_SESSION['user'] = [
                'id' => (int) ($user['id'] ?? 0),
                'nom' => (string) ($user['nom'] ?? ''),
                'email' => $userEmail,
            ];

            header('Location: profil.php');
            exit;
        }
    }

    $error = 'Email ou mot de passe incorrect.';
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP8 - Connexion</title>
    <link rel="stylesheet" href="../tp-theme.css">
</head>
<body>
    <main class="page">
        <nav class="top-nav" aria-label="Navigation principale">
            <a href="../day1.php">TP2</a>
            <a href="../day2.php">TP3</a>
            <a href="../tp4.php">TP4</a>
            <a href="../tp5-login/index.php">TP5</a>
            <a href="../tp6-galerie/index.php">TP6</a>
            <a href="../tp7-blog/index.php">TP7</a>
            <strong>TP8</strong>
            <a href="../tp9-panier/boutique.php">TP9</a>
            <a href="../bonus.php">Bonus</a>
            <a href="../final.php">Final</a>
        </nav>

        <section class="hero">
            <h1>Connexion</h1>
            <p>Connectez-vous avec un compte enregistre dans users.json.</p>
        </section>

        <section class="stack">
            <article class="card">
                <?php if ($error !== ''): ?>
                    <p class="notice error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>

                <form method="post">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" placeholder="jean@email.com" required>

                    <label for="motdepasse">Mot de passe</label>
                    <input type="password" id="motdepasse" name="motdepasse" placeholder="********" required>

                    <button type="submit">Se connecter</button>
                </form>
            </article>

            <article class="card">
                <p class="notice">Pas encore de compte ? <a href="register.php">Inscrivez-vous ici</a>.</p>
            </article>
        </section>
    </main>
</body>
</html>