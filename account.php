<?php
session_start();

if (!isset($_SESSION['userLoggedIN'])) {
	header('Location: login.php');
	exit;
}

$userId = (int) $_SESSION['userLoggedIN']->userID;
$loginTime = $_SESSION['userLogInTimestamp'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php require_once __DIR__ . '/include/meta.php'; ?>
    <meta name="description" content="<?= htmlspecialchars(SITE_DESCRIPTION, ENT_QUOTES, 'UTF-8') ?>">
    <title>Your account — Kola</title>
    <link rel="shortcut icon" href="img/strWheel.png" type="image/x-icon"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.1/css/bulma.min.css">
    <link rel="stylesheet" href="css/helpers.css">
    <link rel="stylesheet" href="css/stylePhp.css">
</head>
<body>
<section class="hero is-fullheight">
    <div class="hero-body">
        <div class="container">
            <div class="box" style="max-width: 480px; margin: 0 auto;">
                <h1 class="title">Welcome back</h1>
                <p class="subtitle is-6">You are signed in to Kola car rental.</p>
                <table class="table is-fullwidth">
                    <tbody>
                    <tr>
                        <th>User ID</th>
                        <td><?= htmlspecialchars((string) $userId, ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <?php if ($loginTime): ?>
                    <tr>
                        <th>Session started</th>
                        <td><?= htmlspecialchars($loginTime, ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
                <div class="buttons">
                    <a class="button is-link" href="products.php">Browse vehicles</a>
                    <a class="button is-light" href="logout.php">Log out</a>
                </div>
            </div>
        </div>
    </div>
</section>
</body>
</html>