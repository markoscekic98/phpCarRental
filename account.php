<?php
session_start();

if (!isset($_SESSION['userLoggedIN'])) {
	header('Location: login.php');
	exit;
}

require_once __DIR__ . '/include/meta.php';

$userId = (int) $_SESSION['userLoggedIN']->userID;
$loginTime = $_SESSION['userLogInTimestamp'] ?? null;
$pageTitle = 'Your account — Kola';
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/include/head.php'; ?>
<body>
<section class="hero kola-page is-fullheight">
    <?php include 'include/header.php'; ?>
    <main class="hero-body kola-page-main">
        <div class="container">
            <div class="box kola-glass-panel" style="max-width: 480px; margin: 0 auto;">
                <h1 class="title" style="color: var(--kola-ink);">Welcome back</h1>
                <p class="subtitle is-6" style="color: var(--kola-ink-soft);">You are signed in to Kola car rental.</p>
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
                    <a class="button" href="products.php">Browse vehicles</a>
                    <a class="button is-dark" href="logout.php">Log out</a>
                </div>
            </div>
        </div>
    </main>
    <?php include 'include/footer-icons.php'; ?>
</section>
<?php include __DIR__ . '/include/scripts-common.php'; ?>
<script type="text/javascript" src="js/script.js"></script>
</body>
</html>