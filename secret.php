<?php

declare(strict_types=1);

session_start();

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = (string) ($_POST['password'] ?? '');

    if ($password === 'php2026') {
        $_SESSION['secret_access_granted'] = true;
        $message = 'Access granted.';
    } else {
        $_SESSION['secret_access_granted'] = false;
        $error = 'Wrong password.';
    }
}

$hasAccess = !empty($_SESSION['secret_access_granted']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Secret Exercise Page</title>
    <style>
        body {
            margin: 0;
            font-family: Tahoma, Verdana, sans-serif;
            background: linear-gradient(150deg, #f3f7fa 0%, #dbe8f2 100%);
            min-height: 100vh;
            color: #1e2a35;
        }

        .page {
            width: min(760px, 94vw);
            margin: 0 auto;
            padding: 1.5rem 0 2rem;
        }

        .card {
            background: #ffffff;
            border: 1px solid #d7e1e9;
            border-radius: 14px;
            padding: 1rem;
            box-shadow: 0 14px 30px rgba(31, 60, 87, 0.12);
        }

        .result {
            margin-top: 0.65rem;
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
        button {
            width: 100%;
            box-sizing: border-box;
            border-radius: 8px;
            border: 1px solid #bccad6;
            padding: 0.58rem 0.68rem;
            font-size: 0.98rem;
            font-family: inherit;
        }

        button {
            border: 0;
            background: #0f7a59;
            color: #ffffff;
            cursor: pointer;
            font-weight: 700;
        }

        a {
            color: #0f7a59;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>
    <main class="page">
        <article class="card">
            <h1>Exercise 3.4 - Secret Page</h1>
            <p>Enter password to access protected content.</p>

            <form method="post" action="">
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Unlock</button>
            </form>

            <?php if ($error !== ''): ?>
                <p class="result error"><?= escape_html($error); ?></p>
            <?php elseif ($message !== ''): ?>
                <p class="result success"><?= escape_html($message); ?></p>
            <?php endif; ?>

            <?php if ($hasAccess): ?>
                <div class="result success">
                    Secret content: You unlocked the protected section successfully.
                </div>
            <?php endif; ?>

            <p class="result"><a href="bonus.php">Back to Bonus page</a></p>
        </article>
    </main>
</body>
</html>
