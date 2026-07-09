<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['modifier']) && isset($_POST['quantites']) && is_array($_POST['quantites'])) {
    foreach ($_POST['quantites'] as $id => $quantity) {
        $id = (string) $id;
        $quantity = (int) $quantity;

        if (!isset($_SESSION['panier'][$id])) {
            continue;
        }

        if ($quantity > 0) {
            $_SESSION['panier'][$id]['quantite'] = min($quantity, 10);
        } else {
            unset($_SESSION['panier'][$id]);
        }
    }

    header('Location: panier.php');
    exit;
}

if (isset($_GET['supprimer'])) {
    $id = (string) $_GET['supprimer'];
    unset($_SESSION['panier'][$id]);
    header('Location: panier.php');
    exit;
}

$total = 0.0;
$articleCount = 0;
foreach ($_SESSION['panier'] as $item) {
    $quantity = (int) ($item['quantite'] ?? 0);
    $price = (float) ($item['prix'] ?? 0);
    $articleCount += $quantity;
    $total += $price * $quantity;
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP9 - Panier</title>
    <link rel="stylesheet" href="../tp-theme.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 0.9rem;
            border-bottom: 1px solid #d7e1e9;
            text-align: left;
        }

        th {
            background: #f3f7fa;
        }

        .actions {
            display: flex;
            gap: 0.7rem;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .qty-input {
            max-width: 90px;
        }

        .summary {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .summary strong {
            font-size: 1.2rem;
        }
    </style>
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
            <a href="../tp8-auth/index.php">TP8</a>
            <strong>TP9</strong>
            <a href="../bonus.php">Bonus</a>
            <a href="../final.php">Final</a>
        </nav>

        <section class="hero">
            <h1>Mon panier</h1>
            <p><?php echo $articleCount; ?> article(s) en session.</p>
        </section>

        <section class="stack">
            <article class="card">
                <div class="link-row">
                    <a href="boutique.php">Continuer mes achats</a>
                    <a href="vider.php" onclick="return confirm('Vider tout le panier ?')">Vider le panier</a>
                </div>
            </article>

            <?php if ($_SESSION['panier'] === []): ?>
                <article class="card">
                    <p class="notice">Votre panier est vide. Retournez sur la boutique pour ajouter des produits.</p>
                </article>
            <?php else: ?>
                <article class="card">
                    <form method="post">
                        <table>
                            <thead>
                                <tr>
                                    <th>Article</th>
                                    <th>Prix unitaire</th>
                                    <th>Quantite</th>
                                    <th>Sous-total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_SESSION['panier'] as $id => $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars((string) $item['nom'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo number_format((float) $item['prix'], 2, ',', ' '); ?> EUR</td>
                                        <td>
                                            <input class="qty-input" type="number" min="0" max="10" name="quantites[<?php echo htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8'); ?>]" value="<?php echo (int) $item['quantite']; ?>">
                                        </td>
                                        <td><?php echo number_format((float) $item['prix'] * (int) $item['quantite'], 2, ',', ' '); ?> EUR</td>
                                        <td><a href="?supprimer=<?php echo urlencode((string) $id); ?>" onclick="return confirm('Supprimer cet article ?')">Supprimer</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                        <div class="actions">
                            <button type="submit" name="modifier">Mettre a jour les quantites</button>
                            <div class="summary">
                                <strong>Total : <?php echo number_format($total, 2, ',', ' '); ?> EUR</strong>
                            </div>
                        </div>
                    </form>
                </article>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>