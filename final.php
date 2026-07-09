<?php

declare(strict_types=1);

session_start();

const FINAL_MAX_FILE_SIZE = 2 * 1024 * 1024;

function escape_html(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function set_flash(string $type, string $message): void
{
    $_SESSION['final_flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function pop_flash(): ?array
{
    if (!isset($_SESSION['final_flash']) || !is_array($_SESSION['final_flash'])) {
        return null;
    }

    $flash = $_SESSION['final_flash'];
    unset($_SESSION['final_flash']);

    return $flash;
}

function get_upload_directory(): string
{
    $directory = __DIR__ . '/uploads/final';

    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    return $directory;
}

function maybe_resize_image(string $filePath, string $mime): void
{
    if (!function_exists('imagecreatetruecolor')) {
        return;
    }

    $sourceImage = null;

    if ($mime === 'image/jpeg' && function_exists('imagecreatefromjpeg')) {
        $sourceImage = @imagecreatefromjpeg($filePath);
    } elseif ($mime === 'image/png' && function_exists('imagecreatefrompng')) {
        $sourceImage = @imagecreatefrompng($filePath);
    } elseif ($mime === 'image/gif' && function_exists('imagecreatefromgif')) {
        $sourceImage = @imagecreatefromgif($filePath);
    } elseif ($mime === 'image/webp' && function_exists('imagecreatefromwebp')) {
        $sourceImage = @imagecreatefromwebp($filePath);
    }

    if ($sourceImage === false || $sourceImage === null) {
        return;
    }

    $width = imagesx($sourceImage);
    $height = imagesy($sourceImage);
    $maxDimension = 400;

    if ($width <= $maxDimension && $height <= $maxDimension) {
        imagedestroy($sourceImage);
        return;
    }

    $ratio = min($maxDimension / $width, $maxDimension / $height);
    $newWidth = (int) max(1, floor($width * $ratio));
    $newHeight = (int) max(1, floor($height * $ratio));

    $resized = imagecreatetruecolor($newWidth, $newHeight);

    if ($mime === 'image/png' || $mime === 'image/gif' || $mime === 'image/webp') {
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
    }

    imagecopyresampled($resized, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    if ($mime === 'image/jpeg') {
        imagejpeg($resized, $filePath, 85);
    } elseif ($mime === 'image/png') {
        imagepng($resized, $filePath, 6);
    } elseif ($mime === 'image/gif') {
        imagegif($resized, $filePath);
    } elseif ($mime === 'image/webp' && function_exists('imagewebp')) {
        imagewebp($resized, $filePath, 80);
    }

    imagedestroy($resized);
    imagedestroy($sourceImage);
}

function process_photo_upload(?array $file): array
{
    if ($file === null || !isset($file['error']) || (int) $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => null, 'error' => null];
    }

    if ((int) $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'filename' => null, 'error' => 'Upload error.'];
    }

    if ((int) $file['size'] > FINAL_MAX_FILE_SIZE) {
        return ['success' => false, 'filename' => null, 'error' => 'Image too large (max 2MB).'];
    }

    $tmpName = (string) $file['tmp_name'];
    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = (string) finfo_file($fileInfo, $tmpName);
    finfo_close($fileInfo);

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['success' => false, 'filename' => null, 'error' => 'Invalid image type.'];
    }

    $extension = $allowedMimes[$mime];
    $filename = uniqid('contact_', true) . '.' . $extension;
    $targetPath = get_upload_directory() . '/' . $filename;

    if (!move_uploaded_file($tmpName, $targetPath)) {
        return ['success' => false, 'filename' => null, 'error' => 'Unable to save uploaded image.'];
    }

    maybe_resize_image($targetPath, $mime);

    return ['success' => true, 'filename' => $filename, 'error' => null];
}

if (!isset($_SESSION['final_users']) || !is_array($_SESSION['final_users'])) {
    $_SESSION['final_users'] = [
        1 => [
            'id' => 1,
            'nom' => 'Admin',
            'email' => 'admin@final.local',
            'mot_de_passe' => password_hash('admin123', PASSWORD_DEFAULT),
            'date_creation' => date('Y-m-d H:i:s'),
        ],
    ];
    $_SESSION['final_user_next_id'] = 2;
}

if (!isset($_SESSION['final_contacts']) || !is_array($_SESSION['final_contacts'])) {
    $_SESSION['final_contacts'] = [
        1 => [
            'id' => 1,
            'user_id' => 1,
            'nom' => 'Martin',
            'prenom' => 'Lucie',
            'telephone' => '06 12 34 56 78',
            'email' => 'lucie.martin@example.com',
            'adresse' => '10 Rue des Fleurs, Paris',
            'photo' => '',
            'date_creation' => date('Y-m-d H:i:s'),
        ],
        2 => [
            'id' => 2,
            'user_id' => 1,
            'nom' => 'Dupont',
            'prenom' => 'Karim',
            'telephone' => '06 22 11 33 44',
            'email' => 'karim.dupont@example.com',
            'adresse' => '22 Avenue Centrale, Lyon',
            'photo' => '',
            'date_creation' => date('Y-m-d H:i:s'),
        ],
    ];
    $_SESSION['final_contact_next_id'] = 3;
}

$_SESSION['final_user_next_id'] = (int) ($_SESSION['final_user_next_id'] ?? 2);
$_SESSION['final_contact_next_id'] = (int) ($_SESSION['final_contact_next_id'] ?? 1);

$users = &$_SESSION['final_users'];
$contacts = &$_SESSION['final_contacts'];
$currentUserId = isset($_SESSION['final_auth_user_id']) ? (int) $_SESSION['final_auth_user_id'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'register') {
        $nom = trim((string) ($_POST['nom'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

        if ($nom === '' || $email === '' || $motDePasse === '') {
            set_flash('error', 'All registration fields are required.');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash('error', 'Invalid email format.');
        } else {
            $emailExists = false;

            foreach ($users as $user) {
                if (strtolower((string) $user['email']) === $email) {
                    $emailExists = true;
                    break;
                }
            }

            if ($emailExists) {
                set_flash('error', 'Email already used.');
            } else {
                $newId = $_SESSION['final_user_next_id']++;
                $users[$newId] = [
                    'id' => $newId,
                    'nom' => $nom,
                    'email' => $email,
                    'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
                    'date_creation' => date('Y-m-d H:i:s'),
                ];
                set_flash('success', 'Registration successful. You can now log in.');
            }
        }

        header('Location: final.php');
        exit;
    }

    if ($action === 'login') {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $motDePasse = (string) ($_POST['mot_de_passe'] ?? '');

        $loggedUserId = null;

        foreach ($users as $user) {
            if (strtolower((string) $user['email']) === $email && password_verify($motDePasse, (string) $user['mot_de_passe'])) {
                $loggedUserId = (int) $user['id'];
                break;
            }
        }

        if ($loggedUserId === null) {
            set_flash('error', 'Invalid email or password.');
        } else {
            $_SESSION['final_auth_user_id'] = $loggedUserId;
            set_flash('success', 'Login successful.');
        }

        header('Location: final.php');
        exit;
    }

    if ($action === 'logout') {
        unset($_SESSION['final_auth_user_id']);
        set_flash('success', 'Logged out.');
        header('Location: final.php');
        exit;
    }

    if ($currentUserId !== null && $action === 'save_contact') {
        $contactId = (int) ($_POST['contact_id'] ?? 0);
        $nom = trim((string) ($_POST['nom'] ?? ''));
        $prenom = trim((string) ($_POST['prenom'] ?? ''));
        $telephone = trim((string) ($_POST['telephone'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $adresse = trim((string) ($_POST['adresse'] ?? ''));

        if ($nom === '' || $prenom === '') {
            set_flash('error', 'Nom and prenom are required.');
            header('Location: final.php' . ($contactId > 0 ? '?edit=' . $contactId : ''));
            exit;
        }

        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            set_flash('error', 'Invalid contact email format.');
            header('Location: final.php' . ($contactId > 0 ? '?edit=' . $contactId : ''));
            exit;
        }

        $uploadResult = process_photo_upload(isset($_FILES['photo']) ? (array) $_FILES['photo'] : null);

        if ($uploadResult['success'] !== true) {
            set_flash('error', (string) $uploadResult['error']);
            header('Location: final.php' . ($contactId > 0 ? '?edit=' . $contactId : ''));
            exit;
        }

        if ($contactId > 0 && isset($contacts[$contactId]) && (int) $contacts[$contactId]['user_id'] === $currentUserId) {
            $existingPhoto = (string) $contacts[$contactId]['photo'];
            $newPhoto = $uploadResult['filename'] !== null ? (string) $uploadResult['filename'] : $existingPhoto;

            $contacts[$contactId] = [
                'id' => $contactId,
                'user_id' => $currentUserId,
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => $telephone,
                'email' => $email,
                'adresse' => $adresse,
                'photo' => $newPhoto,
                'date_creation' => (string) $contacts[$contactId]['date_creation'],
            ];
            set_flash('success', 'Contact updated.');
        } else {
            $newId = $_SESSION['final_contact_next_id']++;
            $contacts[$newId] = [
                'id' => $newId,
                'user_id' => $currentUserId,
                'nom' => $nom,
                'prenom' => $prenom,
                'telephone' => $telephone,
                'email' => $email,
                'adresse' => $adresse,
                'photo' => $uploadResult['filename'] !== null ? (string) $uploadResult['filename'] : '',
                'date_creation' => date('Y-m-d H:i:s'),
            ];
            set_flash('success', 'Contact created.');
        }

        header('Location: final.php');
        exit;
    }

    if ($currentUserId !== null && $action === 'delete_contact') {
        $contactId = (int) ($_POST['contact_id'] ?? 0);

        if ($contactId > 0 && isset($contacts[$contactId]) && (int) $contacts[$contactId]['user_id'] === $currentUserId) {
            unset($contacts[$contactId]);
            set_flash('success', 'Contact deleted.');
        }

        header('Location: final.php');
        exit;
    }
}

$currentUser = null;

if ($currentUserId !== null && isset($users[$currentUserId])) {
    $currentUser = $users[$currentUserId];
}

$search = trim((string) ($_GET['search'] ?? ''));
$searchLower = strtolower($search);
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$flash = pop_flash();

$userContacts = [];

if ($currentUser !== null) {
    foreach ($contacts as $contact) {
        if ((int) $contact['user_id'] === (int) $currentUser['id']) {
            $userContacts[] = $contact;
        }
    }
}

usort(
    $userContacts,
    static function (array $left, array $right): int {
        $leftName = strtolower((string) $left['nom'] . ' ' . (string) $left['prenom']);
        $rightName = strtolower((string) $right['nom'] . ' ' . (string) $right['prenom']);
        return strcmp($leftName, $rightName);
    }
);

$filteredContacts = array_values(array_filter(
    $userContacts,
    static function (array $contact) use ($searchLower): bool {
        if ($searchLower === '') {
            return true;
        }

        $fullName = strtolower((string) $contact['nom'] . ' ' . (string) $contact['prenom']);
        return strpos($fullName, $searchLower) !== false;
    }
));

$editingContact = null;

if ($editId > 0) {
    foreach ($userContacts as $contact) {
        if ((int) $contact['id'] === $editId) {
            $editingContact = $contact;
            break;
        }
    }
}

$formNom = $editingContact !== null ? (string) $editingContact['nom'] : '';
$formPrenom = $editingContact !== null ? (string) $editingContact['prenom'] : '';
$formTelephone = $editingContact !== null ? (string) $editingContact['telephone'] : '';
$formEmail = $editingContact !== null ? (string) $editingContact['email'] : '';
$formAdresse = $editingContact !== null ? (string) $editingContact['adresse'] : '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Final - Contact Management Project</title>
    <link rel="stylesheet" href="tp-theme.css">
    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .full {
            grid-column: 1 / -1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #d7e1e9;
            border-radius: 10px;
            overflow: hidden;
        }

        th,
        td {
            text-align: left;
            padding: 0.6rem;
            border-bottom: 1px solid #e4edf4;
            vertical-align: top;
        }

        th {
            background: #f6fbff;
            color: #385268;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .photo {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #d7e1e9;
        }

        .actions {
            display: flex;
            gap: 0.4rem;
            flex-wrap: wrap;
        }

        .actions form {
            display: inline;
            margin: 0;
        }

        .actions button,
        .actions a {
            width: auto;
            text-decoration: none;
            display: inline-block;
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
            <a href="bonus.php">Bonus</a>
            <strong>Final</strong>
        </nav>

        <section class="hero">
            <h1>Final Project - Contact Management (Mock Data)</h1>
            <p>Authentication, contacts CRUD, photo upload and search with no database.</p>
        </section>

        <?php if ($flash !== null): ?>
            <p class="notice <?= escape_html((string) $flash['type']); ?>"><?= escape_html((string) $flash['message']); ?></p>
        <?php endif; ?>

        <?php if ($currentUser === null): ?>
            <section class="grid">
                <article class="card">
                    <h2>Login</h2>
                    <p class="notice">Demo account: admin@final.local / admin123</p>
                    <form method="post" action="">
                        <input type="hidden" name="action" value="login">
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="password" name="mot_de_passe" placeholder="Password" required>
                        <button type="submit">Login</button>
                    </form>
                </article>

                <article class="card">
                    <h2>Register</h2>
                    <form method="post" action="">
                        <input type="hidden" name="action" value="register">
                        <input type="text" name="nom" placeholder="Nom" required>
                        <input type="email" name="email" placeholder="Email" required>
                        <input type="password" name="mot_de_passe" placeholder="Password" required>
                        <button type="submit">Create account</button>
                    </form>
                </article>
            </section>
        <?php else: ?>
            <section class="grid">
                <article class="card full">
                    <h2>Welcome <?= escape_html((string) $currentUser['nom']); ?></h2>
                    <div class="link-row">
                        <span class="notice">Logged in as <?= escape_html((string) $currentUser['email']); ?></span>
                        <form method="post" action="" style="display:inline;">
                            <input type="hidden" name="action" value="logout">
                            <button type="submit">Logout</button>
                        </form>
                    </div>
                </article>

                <article class="card">
                    <h2><?= $editingContact !== null ? 'Edit Contact' : 'Add Contact'; ?></h2>
                    <form method="post" action="" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="save_contact">
                        <input type="hidden" name="contact_id" value="<?= $editingContact !== null ? (int) $editingContact['id'] : 0; ?>">

                        <input type="text" name="nom" placeholder="Nom" value="<?= escape_html($formNom); ?>" required>
                        <input type="text" name="prenom" placeholder="Prenom" value="<?= escape_html($formPrenom); ?>" required>
                        <input type="text" name="telephone" placeholder="Telephone" value="<?= escape_html($formTelephone); ?>">
                        <input type="email" name="email" placeholder="Email" value="<?= escape_html($formEmail); ?>">
                        <textarea name="adresse" placeholder="Adresse"><?= escape_html($formAdresse); ?></textarea>
                        <input type="file" name="photo" accept="image/jpeg,image/png,image/gif,image/webp">

                        <button type="submit"><?= $editingContact !== null ? 'Update contact' : 'Create contact'; ?></button>
                        <?php if ($editingContact !== null): ?>
                            <a href="final.php">Cancel edit</a>
                        <?php endif; ?>
                    </form>
                </article>

                <article class="card">
                    <h2>Search</h2>
                    <form method="get" action="">
                        <input type="text" name="search" placeholder="Search by nom or prenom" value="<?= escape_html($search); ?>">
                        <button type="submit">Search</button>
                    </form>
                    <p class="notice"><?= count($filteredContacts); ?> result(s).</p>
                </article>

                <article class="card full">
                    <h2>Contacts List</h2>
                    <?php if (empty($filteredContacts)): ?>
                        <p class="notice">No contacts found.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Photo</th>
                                    <th>Nom</th>
                                    <th>Prenom</th>
                                    <th>Telephone</th>
                                    <th>Email</th>
                                    <th>Adresse</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($filteredContacts as $contact): ?>
                                    <tr>
                                        <td>
                                            <?php if ((string) $contact['photo'] !== ''): ?>
                                                <img class="photo" src="<?= escape_html('uploads/final/' . (string) $contact['photo']); ?>" alt="Contact photo">
                                            <?php else: ?>
                                                <span class="notice">No photo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= escape_html((string) $contact['nom']); ?></td>
                                        <td><?= escape_html((string) $contact['prenom']); ?></td>
                                        <td><?= escape_html((string) $contact['telephone']); ?></td>
                                        <td><?= escape_html((string) $contact['email']); ?></td>
                                        <td><?= escape_html((string) $contact['adresse']); ?></td>
                                        <td>
                                            <div class="actions">
                                                <a href="final.php?edit=<?= (int) $contact['id']; ?>">Edit</a>
                                                <form method="post" action="" onsubmit="return confirm('Delete this contact?');">
                                                    <input type="hidden" name="action" value="delete_contact">
                                                    <input type="hidden" name="contact_id" value="<?= (int) $contact['id']; ?>">
                                                    <button type="submit">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </article>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
