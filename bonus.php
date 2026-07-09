<?php

declare(strict_types=1);

session_start();

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function parse_float_value(string $value): ?float
{
    $trimmed = trim($value);

    if ($trimmed === '') {
        return null;
    }

    $normalized = str_replace(',', '.', $trimmed);
    $parsed = filter_var($normalized, FILTER_VALIDATE_FLOAT);

    return $parsed === false ? null : (float) $parsed;
}

function count_vowels(string $text): int
{
    $lower = strtolower($text);
    $vowels = ['a', 'e', 'i', 'o', 'u', 'y'];
    $count = 0;

    for ($i = 0; $i < strlen($lower); $i++) {
        if (in_array($lower[$i], $vowels, true)) {
            $count++;
        }
    }

    return $count;
}

function multiplication_table(int $number, int $max): array
{
    $rows = [];

    for ($i = 1; $i <= $max; $i++) {
        $rows[] = $number . ' x ' . $i . ' = ' . ($number * $i);
    }

    return $rows;
}

function average_of_array(array $values): float
{
    if (count($values) === 0) {
        return 0.0;
    }

    $sum = 0.0;

    foreach ($values as $value) {
        $sum += (float) $value;
    }

    return $sum / count($values);
}

function generate_password(int $length = 12): string
{
    $charset = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()-_=+[]{}';
    $maxIndex = strlen($charset) - 1;
    $password = '';

    for ($i = 0; $i < $length; $i++) {
        $password .= $charset[random_int(0, $maxIndex)];
    }

    return $password;
}

function manual_sort_contacts(array $contacts): array
{
    $sorted = $contacts;
    $count = count($sorted);

    for ($i = 0; $i < $count - 1; $i++) {
        for ($j = 0; $j < $count - $i - 1; $j++) {
            if (strcasecmp($sorted[$j]['nom'], $sorted[$j + 1]['nom']) > 0) {
                $temp = $sorted[$j];
                $sorted[$j] = $sorted[$j + 1];
                $sorted[$j + 1] = $temp;
            }
        }
    }

    return $sorted;
}

$dataDir = __DIR__ . '/data';

if (!is_dir($dataDir)) {
    mkdir($dataDir, 0775, true);
}

$visitCounterFile = $dataDir . '/visit_counter.txt';
$guestbookFile = $dataDir . '/guestbook.txt';

if (!file_exists($visitCounterFile)) {
    file_put_contents($visitCounterFile, "0\n", LOCK_EX);
}

if (!file_exists($guestbookFile)) {
    file_put_contents($guestbookFile, '', LOCK_EX);
}

$storedCounter = trim((string) file_get_contents($visitCounterFile));
$visitCount = ctype_digit($storedCounter) ? (int) $storedCounter : 0;
$visitCount++;
file_put_contents($visitCounterFile, (string) $visitCount . "\n", LOCK_EX);

$contactError = '';
$contactSuccess = '';
$contactName = '';
$contactEmail = '';
$contactMessage = '';

$calcError = '';
$calcResult = null;
$calcLeft = '';
$calcRight = '';
$calcOperation = '+';

$guestbookError = '';
$guestbookSuccess = '';
$guestbookName = '';
$guestbookMessage = '';

$generatedPassword = '';

$converterError = '';
$converterEuro = '';
$converterUsd = null;

if (!isset($_SESSION['bonus_wizard'])) {
    $_SESSION['bonus_wizard'] = [
        'step' => 1,
        'first_name' => '',
        'last_name' => '',
        'address' => '',
        'city' => '',
        'completed' => false,
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? (string) $_POST['action'] : '';

    if ($action === 'contact_form') {
        $contactName = trim((string) ($_POST['contact_name'] ?? ''));
        $contactEmail = trim((string) ($_POST['contact_email'] ?? ''));
        $contactMessage = trim((string) ($_POST['contact_message'] ?? ''));

        if ($contactName === '' || $contactEmail === '' || $contactMessage === '') {
            $contactError = 'All contact fields are required.';
        } elseif (!filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) {
            $contactError = 'Please enter a valid email address.';
        } else {
            $contactSuccess = 'Contact form submitted successfully.';
        }
    } elseif ($action === 'interactive_calc') {
        $calcLeft = trim((string) ($_POST['left'] ?? ''));
        $calcRight = trim((string) ($_POST['right'] ?? ''));
        $calcOperation = (string) ($_POST['operation'] ?? '+');

        $left = parse_float_value($calcLeft);
        $right = parse_float_value($calcRight);

        if ($left === null || $right === null) {
            $calcError = 'Please enter valid numeric values.';
        } elseif (!in_array($calcOperation, ['+', '-', '*', '/'], true)) {
            $calcError = 'Please choose a valid operation.';
        } elseif ($calcOperation === '/' && $right == 0.0) {
            $calcError = 'Division by zero is not allowed.';
        } else {
            if ($calcOperation === '+') {
                $calcResult = $left + $right;
            } elseif ($calcOperation === '-') {
                $calcResult = $left - $right;
            } elseif ($calcOperation === '*') {
                $calcResult = $left * $right;
            } else {
                $calcResult = $left / $right;
            }
        }
    } elseif ($action === 'guestbook_form') {
        $guestbookName = trim((string) ($_POST['guestbook_name'] ?? ''));
        $guestbookMessage = trim((string) ($_POST['guestbook_message'] ?? ''));

        if ($guestbookName === '' || $guestbookMessage === '') {
            $guestbookError = 'Name and message are required for the guestbook.';
        } else {
            $entry = [
                'name' => $guestbookName,
                'message' => $guestbookMessage,
                'created_at' => date('Y-m-d H:i:s'),
            ];

            file_put_contents($guestbookFile, json_encode($entry) . "\n", FILE_APPEND | LOCK_EX);
            $guestbookSuccess = 'Guestbook message added.';
            $guestbookName = '';
            $guestbookMessage = '';
        }
    } elseif ($action === 'generate_password') {
        $generatedPassword = generate_password(12);
    } elseif ($action === 'convert_currency') {
        $converterEuro = trim((string) ($_POST['eur_amount'] ?? ''));
        $eur = parse_float_value($converterEuro);

        if ($eur === null || $eur < 0) {
            $converterError = 'Please enter a valid positive euro amount.';
        } else {
            $converterUsd = $eur * 1.08;
        }
    } elseif ($action === 'wizard_next') {
        $wizard = $_SESSION['bonus_wizard'];

        if ($wizard['step'] === 1) {
            $firstName = trim((string) ($_POST['first_name'] ?? ''));
            $lastName = trim((string) ($_POST['last_name'] ?? ''));

            if ($firstName !== '' && $lastName !== '') {
                $wizard['first_name'] = $firstName;
                $wizard['last_name'] = $lastName;
                $wizard['step'] = 2;
            }
        } elseif ($wizard['step'] === 2) {
            $address = trim((string) ($_POST['address'] ?? ''));
            $city = trim((string) ($_POST['city'] ?? ''));

            if ($address !== '' && $city !== '') {
                $wizard['address'] = $address;
                $wizard['city'] = $city;
                $wizard['step'] = 3;
            }
        } elseif ($wizard['step'] === 3) {
            $wizard['completed'] = true;
            $wizard['step'] = 4;
        }

        $_SESSION['bonus_wizard'] = $wizard;
    } elseif ($action === 'wizard_prev') {
        $wizard = $_SESSION['bonus_wizard'];

        if ($wizard['step'] > 1) {
            $wizard['step']--;
        }

        $_SESSION['bonus_wizard'] = $wizard;
    } elseif ($action === 'wizard_reset') {
        $_SESSION['bonus_wizard'] = [
            'step' => 1,
            'first_name' => '',
            'last_name' => '',
            'address' => '',
            'city' => '',
            'completed' => false,
        ];
    }
}

$guestbookEntries = [];
$guestbookLines = file($guestbookFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

if (is_array($guestbookLines)) {
    foreach ($guestbookLines as $line) {
        $decoded = json_decode($line, true);

        if (is_array($decoded) && isset($decoded['name'], $decoded['message'], $decoded['created_at'])) {
            $guestbookEntries[] = $decoded;
        }
    }
}

$wizard = $_SESSION['bonus_wizard'];

$presentation = [
    'first_name' => 'Alex',
    'last_name' => 'Walker',
    'age' => 27,
    'city' => 'Nantes',
];

$a = 25;
$b = 7;

$parityNumber = 13;
$parityLabel = ($parityNumber % 2 === 0) ? 'even' : 'odd';

$x = 15;
$y = 8;
$z = 22;
$largest = $x;

if ($y > $largest) {
    $largest = $y;
}

if ($z > $largest) {
    $largest = $z;
}

$leapYear = 2024;
$isLeapYear = (($leapYear % 4 === 0 && $leapYear % 100 !== 0) || ($leapYear % 400 === 0));

$grade = 14;

if ($grade < 10) {
    $mention = 'Rejected';
} elseif ($grade <= 11) {
    $mention = 'Passable';
} elseif ($grade <= 13) {
    $mention = 'Fairly good';
} elseif ($grade <= 15) {
    $mention = 'Good';
} else {
    $mention = 'Very good';
}

$numbers = [5, 12, 8, 3, 15, 7];
$sumNumbers = 0;

foreach ($numbers as $number) {
    $sumNumbers += $number;
}

$maxValue = $numbers[0];

foreach ($numbers as $number) {
    if ($number > $maxValue) {
        $maxValue = $number;
    }
}

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
$reversedDays = [];

for ($index = count($days) - 1; $index >= 0; $index--) {
    $reversedDays[] = $days[$index];
}

$vowelTest = 'Hello world';
$vowelCount = count_vowels($vowelTest);
$tableRows = multiplication_table(7, 12);
$notes = [12, 15, 8, 18, 10, 14];
$notesAverage = average_of_array($notes);

$articles = [
    ['id' => 1, 'title' => 'PHP Basics', 'content' => 'Variables and conditions overview.', 'created_at' => '2026-01-10'],
    ['id' => 2, 'title' => 'Loops in Practice', 'content' => 'Working with for and foreach loops.', 'created_at' => '2026-01-27'],
    ['id' => 3, 'title' => 'Functions First', 'content' => 'How to write reusable helper functions.', 'created_at' => '2026-02-05'],
    ['id' => 4, 'title' => 'Form Validation', 'content' => 'Validate post data safely and clearly.', 'created_at' => '2026-02-21'],
    ['id' => 5, 'title' => 'Session State', 'content' => 'Track users across multiple steps.', 'created_at' => '2026-03-03'],
    ['id' => 6, 'title' => 'File Storage', 'content' => 'Persist small data in local text files.', 'created_at' => '2026-03-19'],
    ['id' => 7, 'title' => 'PDO Intro', 'content' => 'Connecting to databases with PDO.', 'created_at' => '2026-04-08'],
    ['id' => 8, 'title' => 'Pagination UX', 'content' => 'Split long lists into clean pages.', 'created_at' => '2026-05-11'],
    ['id' => 9, 'title' => 'Archive Strategy', 'content' => 'Group blog posts by month.', 'created_at' => '2026-06-02'],
];

$articleKeyword = trim((string) ($_GET['article_q'] ?? ''));
$articlePage = (int) ($_GET['article_page'] ?? 1);
$articlePerPage = 3;

$filteredArticles = array_values(array_filter(
    $articles,
    static function (array $article) use ($articleKeyword): bool {
        if ($articleKeyword === '') {
            return true;
        }

        return stripos($article['title'], $articleKeyword) !== false
            || stripos($article['content'], $articleKeyword) !== false;
    }
));

$totalArticleCount = count($articles);
$totalFilteredArticles = count($filteredArticles);
$totalArticlePages = max(1, (int) ceil($totalFilteredArticles / $articlePerPage));
$articlePage = max(1, min($articlePage, $totalArticlePages));
$articleOffset = ($articlePage - 1) * $articlePerPage;
$pagedArticles = array_slice($filteredArticles, $articleOffset, $articlePerPage);

$latestArticles = $articles;
usort(
    $latestArticles,
    static function (array $left, array $right): int {
        return strcmp($right['created_at'], $left['created_at']);
    }
);
$latestFive = array_slice($latestArticles, 0, 5);

$archiveBuckets = [];

foreach ($articles as $article) {
    $key = date('F Y', strtotime($article['created_at']));

    if (!isset($archiveBuckets[$key])) {
        $archiveBuckets[$key] = 0;
    }

    $archiveBuckets[$key]++;
}

$bonusContacts = [
    ['nom' => 'Martin', 'prenom' => 'Lucie'],
    ['nom' => 'Dupont', 'prenom' => 'Karim'],
    ['nom' => 'Bernard', 'prenom' => 'Emma'],
    ['nom' => 'Moreau', 'prenom' => 'Nina'],
    ['nom' => 'Leroy', 'prenom' => 'Thomas'],
    ['nom' => 'Petit', 'prenom' => 'Sofia'],
];
$sortedBonusContacts = manual_sort_contacts($bonusContacts);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bonus - Small Exercises</title>
    <style>
        body {
            margin: 0;
            font-family: Tahoma, Verdana, sans-serif;
            background: linear-gradient(150deg, #f3f7fa 0%, #dbe8f2 100%);
            min-height: 100vh;
            color: #1e2a35;
        }

        .page {
            width: min(1300px, 95vw);
            margin: 0 auto;
            padding: 1.5rem 0 2rem;
        }

        .top-nav {
            margin-bottom: 1rem;
            padding: 0.7rem;
            background: rgba(255, 255, 255, 0.72);
            border: 1px solid #d7e1e9;
            border-radius: 14px;
            box-shadow: 0 10px 24px rgba(31, 60, 87, 0.08);
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .top-nav a {
            text-decoration: none;
            font-weight: 700;
            color: #2e4d64;
            border: 1px solid #c7d7e4;
            border-radius: 999px;
            padding: 0.45rem 0.8rem;
            background: #f6fbff;
        }

        .top-nav a.active {
            background: #0f7a59;
            color: #ffffff;
            border-color: #0f7a59;
        }

        .hero {
            margin-bottom: 1rem;
            padding: 1rem 1.2rem;
            background: rgba(255, 255, 255, 0.68);
            border: 1px solid #d7e1e9;
            border-radius: 16px;
            box-shadow: 0 14px 30px rgba(31, 60, 87, 0.10);
        }

        .hero h1 {
            margin: 0 0 0.35rem;
            font-size: 1.5rem;
        }

        .hero p {
            margin: 0;
            color: #4c5d6b;
        }

        .index-links {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.8rem;
        }

        .index-links a {
            text-decoration: none;
            padding: 0.35rem 0.65rem;
            border-radius: 999px;
            border: 1px solid #c7d7e4;
            color: #385268;
            background: #f6fbff;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .group {
            margin-top: 1rem;
        }

        .group h2 {
            margin: 0 0 0.7rem;
            font-size: 1.2rem;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .card {
            background: #ffffff;
            border: 1px solid #d7e1e9;
            border-radius: 14px;
            padding: 1rem;
            box-shadow: 0 14px 30px rgba(31, 60, 87, 0.12);
        }

        .card h3 {
            margin: 0 0 0.65rem;
            font-size: 1.02rem;
        }

        .result {
            margin-top: 0.55rem;
            padding: 0.55rem 0.65rem;
            border: 1px solid #d7e1e9;
            border-radius: 8px;
            background: #f7fafc;
        }

        .error {
            background: #fff0ef;
            border-color: #f1c8c4;
            color: #7d2f2a;
            font-weight: 700;
        }

        .success {
            background: #eaf8f1;
            border-color: #b9e5d2;
            color: #0b5c42;
            font-weight: 700;
        }

        form {
            display: grid;
            gap: 0.6rem;
        }

        input,
        textarea,
        select,
        button {
            width: 100%;
            box-sizing: border-box;
            border-radius: 8px;
            border: 1px solid #bccad6;
            padding: 0.58rem 0.68rem;
            font-size: 0.98rem;
            font-family: inherit;
        }

        textarea {
            min-height: 84px;
            resize: vertical;
        }

        button {
            border: 0;
            background: #0f7a59;
            color: #ffffff;
            cursor: pointer;
            font-weight: 700;
        }

        button:hover {
            background: #0b6348;
        }

        ul,
        ol {
            margin: 0.4rem 0 0;
            padding-left: 1.2rem;
        }

        .muted {
            color: #4c5d6b;
            font-size: 0.92rem;
        }

        .pager {
            margin-top: 0.7rem;
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .pager a {
            text-decoration: none;
            padding: 0.35rem 0.62rem;
            border: 1px solid #c7d7e4;
            border-radius: 999px;
            color: #385268;
            background: #f6fbff;
            font-weight: 700;
            font-size: 0.88rem;
        }

        .full {
            grid-column: 1 / -1;
        }

        @media (max-width: 900px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <nav class="top-nav" aria-label="Main navigation">
            <a href="day1.php">TP2</a>
            <a href="day2.php">TP3</a>
            <a href="tp4.php">TP4</a>
            <a href="tp5-login/index.php">TP5</a>
            <a href="tp6-galerie/index.php">TP6</a>
            <a href="tp7-blog/index.php">TP7</a>
            <a href="tp8-auth/index.php">TP8</a>
            <a href="tp9-panier/boutique.php">TP9</a>
            <a class="active" href="bonus.php">Bonus</a>
            <a href="final.php">Final</a>
        </nav>

        <section class="hero">
            <h1>Bonus - Small Exercises</h1>
            <p>This page contains the small mixed exercises only.</p>
            <div class="index-links">
                <a href="#day1">Set 1</a>
                <a href="#day2">Set 2</a>
                <a href="#day3">Set 3</a>
                <a href="#day4">Set 4</a>
                <a href="#bonus-set">Extra Set</a>
            </div>
        </section>

        <section class="group" id="day1">
            <h2>Small Exercises - Set 1</h2>
            <div class="grid">
                <article class="card">
                    <h3>1.1 Personal Presentation</h3>
                    <p class="result">I am <?= escape_html($presentation['first_name']); ?> <?= escape_html($presentation['last_name']); ?>, I am <?= $presentation['age']; ?> years old and I live in <?= escape_html($presentation['city']); ?>.</p>
                </article>

                <article class="card">
                    <h3>1.2 Simple Calculator</h3>
                    <ul>
                        <li><?= $a; ?> + <?= $b; ?> = <?= $a + $b; ?></li>
                        <li><?= $a; ?> - <?= $b; ?> = <?= $a - $b; ?></li>
                        <li><?= $a; ?> * <?= $b; ?> = <?= $a * $b; ?></li>
                        <li><?= $a; ?> / <?= $b; ?> = <?= number_format($a / $b, 3); ?></li>
                        <li><?= $a; ?> % <?= $b; ?> = <?= $a % $b; ?></li>
                    </ul>
                </article>

                <article class="card">
                    <h3>1.3 Even or Odd</h3>
                    <p class="result">Number <?= $parityNumber; ?> is <?= $parityLabel; ?>.</p>
                </article>

                <article class="card">
                    <h3>1.4 Largest of Three</h3>
                    <p class="result">Values: <?= $x; ?>, <?= $y; ?>, <?= $z; ?>. Largest is <?= $largest; ?>.</p>
                </article>

                <article class="card">
                    <h3>1.5 Leap Year</h3>
                    <p class="result">Year <?= $leapYear; ?> is <?= $isLeapYear ? 'a leap year' : 'not a leap year'; ?>.</p>
                </article>

                <article class="card">
                    <h3>1.6 Grade Mention</h3>
                    <p class="result">Grade <?= $grade; ?>/20 => Mention: <?= escape_html($mention); ?>.</p>
                </article>
            </div>
        </section>

        <section class="group" id="day2">
            <h2>Small Exercises - Set 2</h2>
            <div class="grid">
                <article class="card">
                    <h3>2.1 Sum with foreach</h3>
                    <p class="result">Array: [5, 12, 8, 3, 15, 7] => Sum = <?= $sumNumbers; ?></p>
                </article>

                <article class="card">
                    <h3>2.2 Largest Value without max()</h3>
                    <p class="result">Largest value found manually: <?= $maxValue; ?></p>
                </article>

                <article class="card">
                    <h3>2.3 Reverse Array with for</h3>
                    <p class="result"><?= escape_html(implode(' -> ', $reversedDays)); ?></p>
                </article>

                <article class="card">
                    <h3>2.4 Count Vowels Function</h3>
                    <p class="result">"<?= escape_html($vowelTest); ?>" contains <?= $vowelCount; ?> vowels.</p>
                </article>

                <article class="card">
                    <h3>2.5 Custom Multiplication Table</h3>
                    <ol>
                        <?php foreach ($tableRows as $row): ?>
                            <li><?= escape_html($row); ?></li>
                        <?php endforeach; ?>
                    </ol>
                </article>

                <article class="card">
                    <h3>2.6 Average of Array</h3>
                    <p class="result">Notes: [12, 15, 8, 18, 10, 14] => Average = <?= number_format($notesAverage, 2); ?></p>
                </article>
            </div>
        </section>

        <section class="group" id="day3">
            <h2>Small Exercises - Set 3</h2>
            <div class="grid">
                <article class="card">
                    <h3>3.1 Contact Form (POST + Validation)</h3>
                    <form method="post" action="#day3">
                        <input type="hidden" name="action" value="contact_form">
                        <input type="text" name="contact_name" placeholder="Name" value="<?= escape_html($contactName); ?>">
                        <input type="email" name="contact_email" placeholder="Email" value="<?= escape_html($contactEmail); ?>">
                        <textarea name="contact_message" placeholder="Message"><?= escape_html($contactMessage); ?></textarea>
                        <button type="submit">Submit Contact</button>
                    </form>
                    <?php if ($contactError !== ''): ?>
                        <p class="result error"><?= escape_html($contactError); ?></p>
                    <?php elseif ($contactSuccess !== ''): ?>
                        <p class="result success"><?= escape_html($contactSuccess); ?></p>
                        <div class="result">
                            <strong>Submitted Data:</strong><br>
                            Name: <?= escape_html($contactName); ?><br>
                            Email: <?= escape_html($contactEmail); ?><br>
                            Message: <?= nl2br(escape_html($contactMessage)); ?>
                        </div>
                    <?php endif; ?>
                </article>

                <article class="card">
                    <h3>3.2 Interactive Calculator</h3>
                    <form method="post" action="#day3">
                        <input type="hidden" name="action" value="interactive_calc">
                        <input type="text" name="left" placeholder="First number" value="<?= escape_html($calcLeft); ?>">
                        <select name="operation">
                            <?php foreach (['+', '-', '*', '/'] as $op): ?>
                                <option value="<?= $op; ?>" <?= $calcOperation === $op ? 'selected' : ''; ?>><?= $op; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="text" name="right" placeholder="Second number" value="<?= escape_html($calcRight); ?>">
                        <button type="submit">Compute</button>
                    </form>
                    <?php if ($calcError !== ''): ?>
                        <p class="result error"><?= escape_html($calcError); ?></p>
                    <?php elseif ($calcResult !== null): ?>
                        <p class="result success">Result: <?= escape_html((string) $calcResult); ?></p>
                    <?php endif; ?>
                </article>

                <article class="card">
                    <h3>3.3 Visit Counter (File)</h3>
                    <p class="result success">This page has been visited <?= $visitCount; ?> times.</p>
                    <p class="muted">Stored in data/visit_counter.txt</p>
                </article>

                <article class="card">
                    <h3>3.4 Password Protected Page</h3>
                    <p class="result">Open the dedicated exercise page at <a href="secret.php">secret.php</a> (password: php2026).</p>
                </article>

                <article class="card full">
                    <h3>3.5 Guestbook (File)</h3>
                    <form method="post" action="#day3">
                        <input type="hidden" name="action" value="guestbook_form">
                        <input type="text" name="guestbook_name" placeholder="Your name" value="<?= escape_html($guestbookName); ?>">
                        <textarea name="guestbook_message" placeholder="Your message"><?= escape_html($guestbookMessage); ?></textarea>
                        <button type="submit">Add Message</button>
                    </form>
                    <?php if ($guestbookError !== ''): ?>
                        <p class="result error"><?= escape_html($guestbookError); ?></p>
                    <?php elseif ($guestbookSuccess !== ''): ?>
                        <p class="result success"><?= escape_html($guestbookSuccess); ?></p>
                    <?php endif; ?>
                    <p class="muted">Stored in data/guestbook.txt</p>
                    <?php if (empty($guestbookEntries)): ?>
                        <p class="result">No guestbook entries yet.</p>
                    <?php else: ?>
                        <?php foreach (array_reverse($guestbookEntries) as $entry): ?>
                            <div class="result">
                                <strong><?= escape_html($entry['name']); ?></strong>
                                <span class="muted">(<?= escape_html($entry['created_at']); ?>)</span>
                                <div><?= nl2br(escape_html($entry['message'])); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </article>
            </div>
        </section>

        <section class="group" id="day4">
            <h2>Small Exercises - Set 4</h2>
            <div class="grid">
                <article class="card">
                    <h3>4.1 Count Articles</h3>
                    <p class="result success">There are <?= $totalArticleCount; ?> articles.</p>
                </article>

                <article class="card full">
                    <h3>4.2 Search by Keyword + 4.3 Pagination</h3>
                    <form method="get" action="#day4">
                        <input type="text" name="article_q" placeholder="Search title or content" value="<?= escape_html($articleKeyword); ?>">
                        <input type="hidden" name="article_page" value="1">
                        <button type="submit">Search Articles</button>
                    </form>
                    <p class="result">Showing <?= count($pagedArticles); ?> of <?= $totalFilteredArticles; ?> matching article(s).</p>
                    <?php if (empty($pagedArticles)): ?>
                        <p class="result error">No article matched your query.</p>
                    <?php else: ?>
                        <?php foreach ($pagedArticles as $article): ?>
                            <div class="result">
                                <strong><?= escape_html($article['title']); ?></strong>
                                <div class="muted">Created at <?= escape_html($article['created_at']); ?></div>
                                <div><?= escape_html($article['content']); ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <div class="pager">
                        <?php if ($articlePage > 1): ?>
                            <a href="?article_q=<?= urlencode($articleKeyword); ?>&article_page=<?= $articlePage - 1; ?>#day4">Previous page</a>
                        <?php endif; ?>
                        <span class="result">Page <?= $articlePage; ?> / <?= $totalArticlePages; ?></span>
                        <?php if ($articlePage < $totalArticlePages): ?>
                            <a href="?article_q=<?= urlencode($articleKeyword); ?>&article_page=<?= $articlePage + 1; ?>#day4">Next page</a>
                        <?php endif; ?>
                    </div>
                </article>

                <article class="card">
                    <h3>4.4 Latest 5 Articles</h3>
                    <ol>
                        <?php foreach ($latestFive as $article): ?>
                            <li><?= escape_html($article['title']); ?> (<?= escape_html($article['created_at']); ?>)</li>
                        <?php endforeach; ?>
                    </ol>
                </article>

                <article class="card">
                    <h3>4.5 Archives by Month</h3>
                    <ul>
                        <?php foreach ($archiveBuckets as $month => $count): ?>
                            <li><?= escape_html($month); ?> (<?= $count; ?> article(s))</li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            </div>
        </section>

        <section class="group" id="bonus-set">
            <h2>Extra Small Exercises</h2>
            <div class="grid">
                <article class="card">
                    <h3>Bonus 1 - Password Generator</h3>
                    <form method="post" action="#bonus-set">
                        <input type="hidden" name="action" value="generate_password">
                        <button type="submit">Generate 12-char password</button>
                    </form>
                    <?php if ($generatedPassword !== ''): ?>
                        <p class="result success"><?= escape_html($generatedPassword); ?></p>
                    <?php endif; ?>
                </article>

                <article class="card">
                    <h3>Bonus 2 - Currency Converter (EUR -> USD)</h3>
                    <form method="post" action="#bonus-set">
                        <input type="hidden" name="action" value="convert_currency">
                        <input type="text" name="eur_amount" placeholder="Amount in EUR" value="<?= escape_html($converterEuro); ?>">
                        <button type="submit">Convert</button>
                    </form>
                    <?php if ($converterError !== ''): ?>
                        <p class="result error"><?= escape_html($converterError); ?></p>
                    <?php elseif ($converterUsd !== null): ?>
                        <p class="result success"><?= escape_html((string) $converterEuro); ?> EUR = <?= number_format($converterUsd, 2); ?> USD</p>
                    <?php endif; ?>
                </article>

                <article class="card">
                    <h3>Bonus 3 - Custom Contact Sort (No sort())</h3>
                    <ul>
                        <?php foreach ($sortedBonusContacts as $contact): ?>
                            <li><?= escape_html($contact['nom']); ?>, <?= escape_html($contact['prenom']); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>

                <article class="card">
                    <h3>Bonus 4 - Multi-step Form with Session</h3>
                    <?php if ($wizard['step'] === 1): ?>
                        <form method="post" action="#bonus-set">
                            <input type="hidden" name="action" value="wizard_next">
                            <input type="text" name="first_name" placeholder="First name" value="<?= escape_html((string) $wizard['first_name']); ?>">
                            <input type="text" name="last_name" placeholder="Last name" value="<?= escape_html((string) $wizard['last_name']); ?>">
                            <button type="submit">Next: Address</button>
                        </form>
                    <?php elseif ($wizard['step'] === 2): ?>
                        <form method="post" action="#bonus-set">
                            <input type="hidden" name="action" value="wizard_next">
                            <input type="text" name="address" placeholder="Address" value="<?= escape_html((string) $wizard['address']); ?>">
                            <input type="text" name="city" placeholder="City" value="<?= escape_html((string) $wizard['city']); ?>">
                            <button type="submit">Next: Confirm</button>
                        </form>
                        <form method="post" action="#bonus-set">
                            <input type="hidden" name="action" value="wizard_prev">
                            <button type="submit">Back</button>
                        </form>
                    <?php elseif ($wizard['step'] === 3): ?>
                        <div class="result">
                            <strong>Confirm registration data:</strong><br>
                            First name: <?= escape_html((string) $wizard['first_name']); ?><br>
                            Last name: <?= escape_html((string) $wizard['last_name']); ?><br>
                            Address: <?= escape_html((string) $wizard['address']); ?><br>
                            City: <?= escape_html((string) $wizard['city']); ?>
                        </div>
                        <form method="post" action="#bonus-set">
                            <input type="hidden" name="action" value="wizard_next">
                            <button type="submit">Confirm Registration</button>
                        </form>
                        <form method="post" action="#bonus-set">
                            <input type="hidden" name="action" value="wizard_prev">
                            <button type="submit">Back</button>
                        </form>
                    <?php else: ?>
                        <p class="result success">Registration complete for <?= escape_html((string) $wizard['first_name']); ?> <?= escape_html((string) $wizard['last_name']); ?>.</p>
                        <form method="post" action="#bonus-set">
                            <input type="hidden" name="action" value="wizard_reset">
                            <button type="submit">Start Again</button>
                        </form>
                    <?php endif; ?>
                </article>
            </div>
        </section>
    </main>
</body>
</html>
