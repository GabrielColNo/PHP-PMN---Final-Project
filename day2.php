<?php

declare(strict_types=1);

$contacts = [
    [
        'nom' => 'Martin',
        'prénom' => 'Lucie',
        'tel' => '06 12 34 56 78',
        'email' => 'lucie.martin@example.com',
        'ville' => 'Paris',
    ],
    [
        'nom' => 'Dupont',
        'prénom' => 'Karim',
        'tel' => '06 22 11 33 44',
        'email' => 'karim.dupont@example.com',
        'ville' => 'Lyon',
    ],
    [
        'nom' => 'Bernard',
        'prénom' => 'Emma',
        'tel' => '06 44 55 66 77',
        'email' => 'emma.bernard@example.com',
        'ville' => 'Paris',
    ],
    [
        'nom' => 'Moreau',
        'prénom' => 'Nina',
        'tel' => '07 10 20 30 40',
        'email' => 'nina.moreau@example.com',
        'ville' => 'Marseille',
    ],
    [
        'nom' => 'Leroy',
        'prénom' => 'Thomas',
        'tel' => '07 55 44 33 22',
        'email' => 'thomas.leroy@example.com',
        'ville' => 'Lyon',
    ],
    [
        'nom' => 'Petit',
        'prénom' => 'Sofia',
        'tel' => '06 99 88 77 66',
        'email' => 'sofia.petit@example.com',
        'ville' => 'Toulouse',
    ],
];

$search = isset($_GET['search']) ? trim((string) $_GET['search']) : '';
$searchLower = mb_strtolower($search, 'UTF-8');

$filteredContacts = array_values(array_filter(
    $contacts,
    static function (array $contact) use ($searchLower): bool {
        if ($searchLower === '') {
            return true;
        }

        foreach (['nom', 'prénom', 'tel', 'email', 'ville'] as $field) {
            $value = mb_strtolower((string) $contact[$field], 'UTF-8');

            if (mb_strpos($value, $searchLower, 0, 'UTF-8') !== false) {
                return true;
            }
        }

        return false;
    }
));

$totalContacts = count($contacts);
$cityCounts = [];

foreach ($contacts as $contact) {
    $city = $contact['ville'];

    if (!isset($cityCounts[$city])) {
        $cityCounts[$city] = 0;
    }

    $cityCounts[$city]++;
}

arsort($cityCounts);

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP3 - Contacts</title>
    <style>
        body {
            margin: 0;
            font-family: Tahoma, Verdana, sans-serif;
            background: linear-gradient(150deg, #f3f7fa 0%, #dbe8f2 100%);
            min-height: 100vh;
            color: #1e2a35;
        }

        .page {
            width: min(1200px, 94vw);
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
            margin-bottom: 1.2rem;
            padding: 1rem 1.2rem;
            background: rgba(255, 255, 255, 0.68);
            border: 1px solid #d7e1e9;
            border-radius: 16px;
            box-shadow: 0 14px 30px rgba(31, 60, 87, 0.10);
            backdrop-filter: blur(6px);
        }

        .hero h1 {
            margin: 0 0 0.4rem;
            font-size: 1.5rem;
        }

        .hero p {
            margin: 0;
            color: #4c5d6b;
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
            padding: 1.1rem;
            box-shadow: 0 14px 30px rgba(31, 60, 87, 0.12);
        }

        .card h2 {
            margin: 0 0 0.9rem;
            font-size: 1.15rem;
        }

        .kpi-grid {
            display: grid;
            gap: 0.75rem;
        }

        .kpi-box {
            border-radius: 10px;
            border: 1px solid #d7e1e9;
            background: #f7fafc;
            padding: 0.8rem;
        }

        .kpi-box strong {
            display: block;
            color: #0f7a59;
            font-size: 1.2rem;
            margin-top: 0.25rem;
        }

        form {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }

        input,
        button {
            border-radius: 8px;
            border: 1px solid #bccad6;
            padding: 0.6rem 0.7rem;
            font-size: 1rem;
            box-sizing: border-box;
        }

        input {
            flex: 1 1 260px;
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

        .results-note {
            margin: 0.2rem 0 0.8rem;
            color: #4c5d6b;
            font-size: 0.95rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
            border: 1px solid #d7e1e9;
        }

        th,
        td {
            text-align: left;
            padding: 0.6rem;
            border-bottom: 1px solid #e4edf4;
        }

        th {
            background: #f6fbff;
            color: #385268;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .empty {
            margin-top: 0.8rem;
            padding: 0.75rem;
            border-radius: 8px;
            background: #fff0ef;
            color: #7d2f2a;
            border: 1px solid #f1c8c4;
            font-weight: 700;
        }

        .city-list {
            margin: 0;
            padding-left: 1rem;
            display: grid;
            gap: 0.3rem;
        }

        @media (max-width: 860px) {
            .grid {
                grid-template-columns: 1fr;
            }

            table,
            thead,
            tbody,
            tr,
            th,
            td {
                display: block;
            }

            thead {
                display: none;
            }

            tr {
                padding: 0.45rem;
                border-bottom: 1px solid #e4edf4;
            }

            td {
                border: 0;
                padding: 0.25rem 0.45rem;
            }

            td::before {
                content: attr(data-label) ': ';
                font-weight: 700;
                color: #385268;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <nav class="top-nav" aria-label="Main navigation">
            <a href="day1.php">TP2</a>
            <a class="active" href="day2.php">TP3</a>
            <a href="tp4.php">TP4</a>
            <a href="tp5-login/index.php">TP5</a>
            <a href="tp6-galerie/index.php">TP6</a>
            <a href="tp7-blog/index.php">TP7</a>
            <a href="tp8-auth/index.php">TP8</a>
            <a href="tp9-panier/boutique.php">TP9</a>
            <a href="bonus.php">Bonus</a>
            <a href="final.php">Final</a>
        </nav>

        <section class="hero">
            <h1>TP3 - Contacts</h1>
            <p>Search contacts and review quick city distribution statistics.</p>
        </section>

        <section class="grid">
            <article class="card">
                <h2>Contacts</h2>

                <form method="get" action="">
                    <input
                        id="search"
                        name="search"
                        type="text"
                        value="<?= escape_html($search); ?>"
                        placeholder="Search nom, prénom, tel, email, ville"
                    >
                    <button type="submit">Search</button>
                </form>

                <p class="results-note">
                    <?= count($filteredContacts); ?> result(s)
                    <?= $search !== '' ? 'for "' . escape_html($search) . '"' : 'with no search filter'; ?>.
                </p>

                <?php if (empty($filteredContacts)): ?>
                    <p class="empty">No contact matches your search.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Tel</th>
                                <th>Email</th>
                                <th>Ville</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($filteredContacts as $contact): ?>
                                <tr>
                                    <td data-label="Nom"><?= escape_html($contact['nom']); ?></td>
                                    <td data-label="Prénom"><?= escape_html($contact['prénom']); ?></td>
                                    <td data-label="Tel"><?= escape_html($contact['tel']); ?></td>
                                    <td data-label="Email"><?= escape_html($contact['email']); ?></td>
                                    <td data-label="Ville"><?= escape_html($contact['ville']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </article>

            <article class="card">
                <h2>KPI Statistics</h2>

                <div class="kpi-grid">
                    <div class="kpi-box">
                        Total Contacts
                        <strong><?= $totalContacts; ?></strong>
                    </div>

                    <div class="kpi-box">
                        Contacts by City (%)
                        <ul class="city-list">
                            <?php foreach ($cityCounts as $city => $count): ?>
                                <?php $percentage = $totalContacts > 0 ? ($count / $totalContacts) * 100 : 0; ?>
                                <li>
                                    <?= escape_html($city); ?>: <?= $count; ?>
                                    (<?= number_format($percentage, 1); ?>%)
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
