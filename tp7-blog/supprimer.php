<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM articles WHERE id = :id');
    $stmt->execute(['id' => $id]);
}

header('Location: index.php');
exit;
