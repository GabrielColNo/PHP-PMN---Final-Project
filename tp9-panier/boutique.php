<?php

declare(strict_types=1);

session_start();

if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

$products = [
    ['id' => '1', 'nom' => 'Ecran 24 pouces', 'prix' => 149.99, 'image' => 'monitor'],
    ['id' => '2', 'nom' => 'Clavier mecanique', 'prix' => 89.99, 'image' => 'keyboard'],
    ['id' => '3', 'nom' => 'Souris sans fil', 'prix' => 39.99, 'image' => 'mouse'],
    ['id' => '4', 'nom' => 'Casque audio', 'prix' => 79.99, 'image' => 'headphones'],
    ['id' => '5', 'nom' => 'Webcam HD', 'prix' => 59.99, 'image' => 'camera'],
    ['id' => '6', 'nom' => 'Hub USB-C', 'prix' => 34.99, 'image' => 'hub'],
];

$productMap = [];
foreach ($products as $product) {
    $productMap[$product['id']] = $product;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajouter'])) {
    $id = (string) ($_POST['id'] ?? '');

    if (isset($productMap[$id])) {
        $selectedProduct = $productMap[$id];

        if (isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id]['quantite']++;
        } else {
            $_SESSION['panier'][$id] = [
                'nom' => $selectedProduct['nom'],
                'prix' => (float) $selectedProduct['prix'],
                'quantite' => 1,
            ];
        }
    }

    header('Location: boutique.php?ajoute=1');
    exit;
}

$message = isset($_GET['ajoute']) ? 'Article ajoute au panier.' : '';
$articleCount = 0;
foreach ($_SESSION['panier'] as $item) {
    $articleCount += (int) ($item['quantite'] ?? 0);
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP9 - Boutique</title>
    <link rel="stylesheet" href="../tp-theme.css">
    <style>
        .shop-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }

        .cart-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
        }

        .cart-badge {
            min-width: 1.8rem;
            height: 1.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: #cf3f3f;
            color: #ffffff;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
        }

        .product-card {
            display: grid;
            gap: 0.8rem;
        }

        .product-visual {
            height: 140px;
            border-radius: 12px;
            background: linear-gradient(135deg, #ddeaf4 0%, #f7fbfe 100%);
            border: 1px solid #d7e1e9;
            position: relative;
            overflow: hidden;
        }

        .product-visual::before,
        .product-visual::after {
            content: '';
            position: absolute;
            border-radius: 16px;
            background: rgba(15, 122, 89, 0.12);
        }

        .product-visual.monitor::before {
            width: 100px;
            height: 60px;
            left: calc(50% - 50px);
            top: 24px;
            border: 3px solid #3a5569;
            background: #ffffff;
        }

        .product-visual.monitor::after {
            width: 16px;
            height: 30px;
            left: calc(50% - 8px);
            bottom: 16px;
            background: #3a5569;
        }

        .product-visual.keyboard::before {
            width: 120px;
            height: 44px;
            left: calc(50% - 60px);
            top: 48px;
            background: #2e4d64;
        }

        .product-visual.keyboard::after {
            inset: 58px 38px 34px;
            background: repeating-linear-gradient(90deg, #dce8f1 0 10px, #2e4d64 10px 14px);
        }

        .product-visual.mouse::before {
            width: 58px;
            height: 86px;
            left: calc(50% - 29px);
            top: 26px;
            background: #2e4d64;
            border-radius: 40px;
        }

        .product-visual.mouse::after {
            width: 4px;
            height: 20px;
            left: calc(50% - 2px);
            top: 38px;
            background: #dce8f1;
        }

        .product-visual.headphones::before {
            width: 82px;
            height: 82px;
            left: calc(50% - 41px);
            top: 22px;
            border: 8px solid #2e4d64;
            border-bottom: 0;
            background: transparent;
        }

        .product-visual.headphones::after {
            inset: 58px 44px 24px;
            background: transparent;
            box-shadow: -34px 0 0 0 #2e4d64, 34px 0 0 0 #2e4d64;
        }

        .product-visual.camera::before {
            width: 110px;
            height: 54px;
            left: calc(50% - 55px);
            top: 44px;
            background: #2e4d64;
        }

        .product-visual.camera::after {
            width: 34px;
            height: 34px;
            left: calc(50% - 17px);
            top: 54px;
            background: #dce8f1;
            border-radius: 999px;
        }

        .product-visual.hub::before {
            width: 110px;
            height: 28px;
            left: calc(50% - 55px);
            top: 58px;
            background: #2e4d64;
            border-radius: 999px;
        }

        .product-visual.hub::after {
            inset: 64px 42px 58px;
            background: repeating-linear-gradient(90deg, #dce8f1 0 12px, transparent 12px 18px);
        }

        .product-name {
            margin: 0;
        }

        .product-price {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 700;
            color: #0f7a59;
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

        <section class="hero shop-header">
            <div>
                <h1>TP9 - Ma boutique</h1>
                <p>Catalogue mock de 6 produits avec panier en session.</p>
            </div>
            <a class="cart-link" href="panier.php">Panier <span class="cart-badge"><?php echo $articleCount; ?></span></a>
        </section>

        <section class="stack">
            <?php if ($message !== ''): ?>
                <article class="card">
                    <p class="notice success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
                </article>
            <?php endif; ?>

            <article class="card">
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <section class="product-card article">
                            <div class="product-visual <?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>"></div>
                            <div>
                                <h2 class="product-name"><?php echo htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8'); ?></h2>
                                <p class="product-price"><?php echo number_format((float) $product['prix'], 2, ',', ' '); ?> EUR</p>
                            </div>
                            <form method="post">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" name="ajouter">Ajouter au panier</button>
                            </form>
                        </section>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>
    </main>
</body>
</html>