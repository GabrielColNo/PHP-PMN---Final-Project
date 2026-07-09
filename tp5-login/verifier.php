<?php

declare(strict_types=1);

session_start();

$users = [
    'admin@email.com' => ['name' => 'Admin', 'password' => '123456'],
    'jean@email.com' => ['name' => 'Jean Dupont', 'password' => 'secret'],
];

$email = (string) ($_POST['email'] ?? '');
$password = (string) ($_POST['motdepasse'] ?? '');

if (isset($users[$email]) && $users[$email]['password'] === $password) {
    $_SESSION['user'] = [
        'email' => $email,
        'name' => $users[$email]['name'],
    ];
    header('Location: profil.php');
    exit;
}

header('Location: login.php?erreur=1');
exit;
