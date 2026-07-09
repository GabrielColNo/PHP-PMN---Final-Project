<?php

declare(strict_types=1);

$folder = 'uploads/';
$images = glob($folder . '*.{jpg,jpeg,png,gif}', GLOB_BRACE);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TP6 - Image Gallery Upload</title>
    <link rel="stylesheet" href="../tp-theme.css">
    <style>
        .gallery { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 12px; }
        .gallery img { width: 200px; height: 200px; object-fit: cover; border-radius: 6px; border: 1px solid #d9d9d9; }
        .item { text-align: center; }
    </style>
</head>
<body>
    <main class="page">
        <nav class="top-nav" aria-label="Main navigation">
            <a href="../day1.php">TP2</a>
            <a href="../day2.php">TP3</a>
            <a href="../tp4.php">TP4</a>
            <a href="../tp5-login/index.php">TP5</a>
            <strong>TP6</strong>
            <a href="../tp7-blog/index.php">TP7</a>
            <a href="../tp8-auth/index.php">TP8</a>
            <a href="../tp9-panier/boutique.php">TP9</a>
            <a href="../bonus.php">Bonus</a>
            <a href="../final.php">Final</a>
        </nav>

        <section class="hero">
            <h1>TP6 - Image Gallery Upload</h1>
            <p>Upload images with validation and display them in a gallery.</p>
        </section>

        <section class="stack">
            <article class="card">
                <?php if (isset($_GET['success'])): ?>
                    <p class="notice success">Image uploaded successfully.</p>
                <?php endif; ?>
                <?php if (isset($_GET['erreur'])): ?>
                    <p class="notice error"><?php echo htmlspecialchars((string) $_GET['erreur'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>

                <form method="post" action="upload.php" enctype="multipart/form-data">
                    <input type="file" name="image" accept="image/*" required>
                    <button type="submit">Upload</button>
                </form>
            </article>

            <article class="card">
                <div class="gallery">
                    <?php if (!empty($images)): ?>
                        <?php foreach ($images as $image): ?>
                            <div class="item">
                                <img src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="Uploaded image">
                                <p><?php echo htmlspecialchars(basename($image), ENT_QUOTES, 'UTF-8'); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="notice">No image in gallery yet.</p>
                    <?php endif; ?>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
