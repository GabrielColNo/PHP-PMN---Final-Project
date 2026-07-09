<?php

declare(strict_types=1);

session_start();

$file = __DIR__ . '/users.json';
$errors = [];
$success = false;
$name = '';
$email = '';

$users = [];
if (file_exists($file)) {
    $decoded = json_decode((string) file_get_contents($file), true);
    if (is_array($decoded)) {
        $users = $decoded;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['nom'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['motdepasse'] ?? '');
    $confirmation = (string) ($_POST['confirmation'] ?? '');

    if ($name === '') {
        $errors[] = 'Le nom est obligatoire.';
    }

    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Un email valide est obligatoire.';
    }

    if (mb_strlen($password) < 8) {
        $errors[] = 'Le mot de passe doit contenir au moins 8 caracteres.';
    }

    if ($password !== $confirmation) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    }

    foreach ($users as $user) {
        if (isset($user['email']) && mb_strtolower((string) $user['email']) === mb_strtolower($email)) {
            $errors[] = 'Cet email est deja utilise.';
            break;
        }
    }

    if ($errors === []) {
        $nextId = 1;
        foreach ($users as $user) {
            if (isset($user['id']) && (int) $user['id'] >= $nextId) {
                $nextId = (int) $user['id'] + 1;
            }
        }

        $users[] = [
            'id' => $nextId,
            'nom' => $name,
            'email' => $email,
            'mot_de_passe' => password_hash($password, PASSWORD_DEFAULT),
            'date_inscription' => date('Y-m-d H:i:s'),
        ];

        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        $success = true;
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP8 - Inscription</title>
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
            <h1>Creer un compte</h1>
            <p>Validation complete, hashage du mot de passe et stockage dans users.json.</p>
        </section>

        <section class="stack">
            <article class="card">
                <?php if ($success): ?>
                    <div class="notice success">
                        <p>Compte cree avec succes.</p>
                        <p>Bienvenue <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>.</p>
                        <p><a href="login.php">Aller a la connexion</a></p>
                    </div>
                <?php else: ?>
                    <?php if ($errors !== []): ?>
                        <div class="notice error">
                            <strong>Erreurs detectees :</strong>
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" novalidate>
                        <label for="nom">Nom complet</label>
                        <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Jean Dupont" required>

                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" placeholder="jean@email.com" required>

                        <label for="motdepasse">Mot de passe (8 caracteres minimum)</label>
                        <input type="password" id="motdepasse" name="motdepasse" placeholder="********" required>

                        <label for="confirmation">Confirmation du mot de passe</label>
                        <input type="password" id="confirmation" name="confirmation" placeholder="********" required>

                        <button type="submit">Creer mon compte</button>
                    </form>
                <?php endif; ?>
            </article>

            <article class="card">
                <p class="notice">Vous avez deja un compte ? <a href="login.php">Connectez-vous ici</a>.</p>
            </article>
        </section>
    </main>
</body>
</html>