<?php

declare(strict_types=1);

require_once __DIR__ . '/calculator.php';

$allowedOperations = ['+', '-', '*', '/'];
$weekdayOptions = get_weekday_options();

$calculatorLeftInput = '';
$calculatorRightInput = '';
$calculatorOperationInput = '+';
$calculatorResult = null;
$calculatorError = '';

$ageInput = '';
$ageMessage = '';
$ageError = '';

$tableNumberInput = '';
$tableLimitInput = '12';
$tableRows = [];
$tableError = '';

$weekdayInput = 'monday';
$weekdayMessage = '';
$weekdayError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? (string) $_POST['action'] : '';

    if ($action === 'calculator') {
        $calculatorLeftInput = isset($_POST['left']) ? (string) $_POST['left'] : '';
        $calculatorRightInput = isset($_POST['right']) ? (string) $_POST['right'] : '';
        $calculatorOperationInput = isset($_POST['operation']) ? (string) $_POST['operation'] : '+';

        if (!in_array($calculatorOperationInput, $allowedOperations, true)) {
            $calculatorError = 'Please choose a valid operation.';
        } else {
            $leftNumber = parse_input_number($calculatorLeftInput);
            $rightNumber = parse_input_number($calculatorRightInput);

            if ($leftNumber === null || $rightNumber === null) {
                $calculatorError = 'Please enter valid numeric values in both fields.';
            } else {
                try {
                    $calculatorResult = calculate_numbers($leftNumber, $rightNumber, $calculatorOperationInput);
                } catch (InvalidArgumentException $exception) {
                    $calculatorError = $exception->getMessage();
                }
            }
        }
    } elseif ($action === 'age') {
        $ageInput = isset($_POST['age']) ? (string) $_POST['age'] : '';
        $ageValue = parse_input_integer($ageInput);

        if ($ageValue === null) {
            $ageError = 'Please enter a valid whole number for age.';
        } else {
            try {
                $ageMessage = verify_age_value($ageValue);
            } catch (InvalidArgumentException $exception) {
                $ageError = $exception->getMessage();
            }
        }
    } elseif ($action === 'table') {
        $tableNumberInput = isset($_POST['table_number']) ? (string) $_POST['table_number'] : '';
        $tableLimitInput = isset($_POST['table_limit']) ? (string) $_POST['table_limit'] : '12';

        $tableNumber = parse_input_integer($tableNumberInput);
        $tableLimit = parse_input_integer($tableLimitInput);

        if ($tableNumber === null) {
            $tableError = 'Please enter a valid whole number for the table.';
        } elseif ($tableLimit === null) {
            $tableError = 'Please enter a valid limit for the table.';
        } else {
            try {
                $tableRows = build_multiplication_table($tableNumber, $tableLimit);
            } catch (InvalidArgumentException $exception) {
                $tableError = $exception->getMessage();
            }
        }
    } elseif ($action === 'calendar') {
        $weekdayInput = isset($_POST['weekday']) ? (string) $_POST['weekday'] : 'monday';
        $normalizedWeekday = normalize_weekday($weekdayInput);

        if ($normalizedWeekday === null) {
            $weekdayError = 'Please select a valid weekday.';
            $weekdayInput = 'monday';
        } else {
            $weekdayInput = $normalizedWeekday;
            $weekdayMessage = 'Selected weekday: ' . $weekdayOptions[$weekdayInput] . '.';
        }
    }
}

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
    <title>TP2 - PHP Mini Tools</title>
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

        .card.full {
            grid-column: 1 / -1;
        }

        .card h2 {
            margin: 0 0 0.9rem;
            font-size: 1.15rem;
        }

        form {
            display: grid;
            gap: 0.75rem;
        }

        label {
            font-size: 0.9rem;
            font-weight: 700;
        }

        input,
        select,
        button {
            width: 100%;
            box-sizing: border-box;
            border-radius: 8px;
            border: 1px solid #bccad6;
            padding: 0.6rem 0.7rem;
            font-size: 1rem;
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

        .output {
            margin-top: 1rem;
            padding: 0.75rem;
            border-radius: 8px;
            font-weight: 700;
        }

        .success {
            background: #eaf8f1;
            color: #0b5c42;
            border: 1px solid #b9e5d2;
        }

        .error {
            background: #fff0ef;
            color: #7d2f2a;
            border: 1px solid #f1c8c4;
        }

        .table-results {
            margin-top: 1rem;
            display: grid;
            gap: 0.5rem;
        }

        .table-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.55rem 0.7rem;
            border-radius: 8px;
            background: #f7fafc;
            border: 1px solid #e4edf4;
        }

        .weekday-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .weekday-pill {
            padding: 0.5rem 0.75rem;
            border-radius: 999px;
            border: 1px solid #c7d7e4;
            background: #f6fbff;
            color: #385268;
            font-weight: 700;
        }

        .weekday-pill.active {
            background: #0f7a59;
            color: #ffffff;
            border-color: #0f7a59;
        }

        .mini-note {
            margin-top: 0.75rem;
            color: #4c5d6b;
            font-size: 0.95rem;
        }

        @media (max-width: 860px) {
            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <nav class="top-nav" aria-label="Main navigation">
            <a class="active" href="day1.php">TP2</a>
            <a href="day2.php">TP3</a>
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
            <h1>TP2 - Simple PHP Tools</h1>
            <p>Calculator, age verification, multiplication table, and weekday calendar in one page.</p>
        </section>

        <section class="grid">
            <article class="card full">
                <h2>Calculator</h2>

                <form method="post" action="">
                    <input type="hidden" name="action" value="calculator">

                    <div>
                        <label for="left">First Number</label>
                        <input id="left" name="left" type="text" inputmode="decimal" value="<?= escape_html($calculatorLeftInput); ?>" required>
                    </div>

                    <div>
                        <label for="operation">Operation</label>
                        <select id="operation" name="operation">
                            <?php foreach ($allowedOperations as $operator): ?>
                                <option value="<?= escape_html($operator); ?>" <?= $calculatorOperationInput === $operator ? 'selected' : ''; ?>>
                                    <?= escape_html($operator); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="right">Second Number</label>
                        <input id="right" name="right" type="text" inputmode="decimal" value="<?= escape_html($calculatorRightInput); ?>" required>
                    </div>

                    <button type="submit">Calculate</button>
                </form>

                <?php if ($calculatorResult !== null): ?>
                    <p class="output success">Result: <?= escape_html((string) $calculatorResult); ?></p>
                <?php elseif ($calculatorError !== ''): ?>
                    <p class="output error"><?= escape_html($calculatorError); ?></p>
                <?php endif; ?>
            </article>

            <article class="card">
                <h2>Age Verification</h2>

                <form method="post" action="">
                    <input type="hidden" name="action" value="age">

                    <div>
                        <label for="age">Enter Age</label>
                        <input id="age" name="age" type="text" inputmode="numeric" value="<?= escape_html($ageInput); ?>" required>
                    </div>

                    <button type="submit">Verify Age</button>
                </form>

                <?php if ($ageMessage !== ''): ?>
                    <p class="output success"><?= escape_html($ageMessage); ?></p>
                <?php elseif ($ageError !== ''): ?>
                    <p class="output error"><?= escape_html($ageError); ?></p>
                <?php endif; ?>
            </article>

            <article class="card">
                <h2>Multiplication Table</h2>

                <form method="post" action="">
                    <input type="hidden" name="action" value="table">

                    <div>
                        <label for="table_number">Table Number</label>
                        <input id="table_number" name="table_number" type="text" inputmode="numeric" value="<?= escape_html($tableNumberInput); ?>" required>
                    </div>

                    <div>
                        <label for="table_limit">Limit</label>
                        <input id="table_limit" name="table_limit" type="text" inputmode="numeric" value="<?= escape_html($tableLimitInput); ?>" required>
                    </div>

                    <button type="submit">Build Table</button>
                </form>

                <?php if ($tableError !== ''): ?>
                    <p class="output error"><?= escape_html($tableError); ?></p>
                <?php elseif (!empty($tableRows)): ?>
                    <div class="table-results">
                        <?php foreach ($tableRows as $row): ?>
                            <div class="table-row">
                                <span><?= escape_html($row['expression']); ?></span>
                                <span><?= escape_html($row['result']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>

            <article class="card full">
                <h2>Weekday Calendar</h2>

                <form method="post" action="">
                    <input type="hidden" name="action" value="calendar">

                    <div>
                        <label for="weekday">Switch Day</label>
                        <select id="weekday" name="weekday">
                            <?php foreach ($weekdayOptions as $value => $label): ?>
                                <option value="<?= escape_html($value); ?>" <?= $weekdayInput === $value ? 'selected' : ''; ?>>
                                    <?= escape_html($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit">Show Day</button>
                </form>

                <?php if ($weekdayMessage !== ''): ?>
                    <p class="output success"><?= escape_html($weekdayMessage); ?></p>
                <?php elseif ($weekdayError !== ''): ?>
                    <p class="output error"><?= escape_html($weekdayError); ?></p>
                <?php endif; ?>

                <p class="mini-note">Weekday list only: Monday, Tuesday, Wednesday, Thursday, Friday, Saturday, Sunday.</p>

                <div class="weekday-list">
                    <?php foreach ($weekdayOptions as $value => $label): ?>
                        <span class="weekday-pill <?= $weekdayInput === $value ? 'active' : ''; ?>"><?= escape_html($label); ?></span>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>
    </main>
</body>
</html>
