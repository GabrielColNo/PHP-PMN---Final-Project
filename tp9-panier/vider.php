<?php

declare(strict_types=1);

session_start();
$_SESSION['panier'] = [];

header('Location: boutique.php');
exit;