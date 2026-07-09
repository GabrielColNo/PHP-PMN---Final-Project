<?php

declare(strict_types=1);

function calculate_age(string $birthDate): int
{
    $birth = new DateTime($birthDate);
    $today = new DateTime();
    return $birth->diff($today)->y;
}

function validate_email_value(string $email): bool
{
    if ($email === '') {
        return false;
    }

    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function format_price(float $price, string $currency = 'EUR'): string
{
    return number_format($price, 2, '.', ' ') . ' ' . $currency;
}

function generate_slug(string $title): string
{
    $slug = strtolower($title);
    $slug = str_replace([' ', 'e', 'e', 'e', 'a', 'u', 'c'], ['-', 'e', 'e', 'e', 'a', 'u', 'c'], $slug);
    $slug = preg_replace('/[^a-z0-9-]/', '', $slug);
    return (string) $slug;
}

function truncate_text(string $text, int $length = 100): string
{
    if (strlen($text) <= $length) {
        return $text;
    }

    return substr($text, 0, $length) . '...';
}

$emails = ['jean@email.com', 'pasbon@', '', 'marie@email.com'];
$article = 'PHP is a popular server-side scripting language used by millions of developers worldwide for web applications.';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP4 - Utility Functions</title>
    <link rel="stylesheet" href="tp-theme.css">
</head>
<body>
    <main class="page">
        <nav class="top-nav" aria-label="Main navigation">
            <a href="day1.php">TP2</a>
            <a href="day2.php">TP3</a>
            <strong>TP4</strong>
            <a href="tp5-login/index.php">TP5</a>
            <a href="tp6-galerie/index.php">TP6</a>
            <a href="tp7-blog/index.php">TP7</a>
            <a href="tp8-auth/index.php">TP8</a>
            <a href="tp9-panier/boutique.php">TP9</a>
            <a href="bonus.php">Bonus</a>
            <a href="final.php">Final</a>
        </nav>

        <section class="hero">
            <h1>TP4 - Utility Functions</h1>
            <p>Reusable PHP helper function exercises.</p>
        </section>

        <section class="stack">
            <article class="card">
                <h2>Function 1: Calculate Age</h2>
                <p class="notice">1998-05-15 => <?php echo calculate_age('1998-05-15'); ?> years</p>
                <p class="notice">2005-11-20 => <?php echo calculate_age('2005-11-20'); ?> years</p>
            </article>

            <article class="card">
                <h2>Function 2: Validate Email</h2>
                <?php foreach ($emails as $email): ?>
                    <p class="notice"><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?> => <?php echo validate_email_value($email) ? 'Valid' : 'Invalid'; ?></p>
                <?php endforeach; ?>
            </article>

            <article class="card">
                <h2>Function 3: Format Price</h2>
                <p class="notice"><?php echo format_price(1234.5); ?></p>
                <p class="notice"><?php echo format_price(99.99, 'USD'); ?></p>
            </article>

            <article class="card">
                <h2>Function 4: Generate Slug</h2>
                <p class="notice"><?php echo generate_slug('My Super PHP Article!'); ?></p>
                <p class="notice"><?php echo generate_slug('Summer at the beach'); ?></p>
            </article>

            <article class="card">
                <h2>Function 5: Truncate Text</h2>
                <p class="notice"><?php echo htmlspecialchars(truncate_text($article, 50), ENT_QUOTES, 'UTF-8'); ?></p>
            </article>
        </section>
    </main>
</body>
</html>
