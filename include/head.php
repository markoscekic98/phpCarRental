<?php
if (!defined('SITE_DESCRIPTION')) {
	require_once __DIR__ . '/meta.php';
}
$pageTitle = $pageTitle ?? 'Kola leading car rental';
$csrfMeta = $csrfMeta ?? false;
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= htmlspecialchars(SITE_DESCRIPTION, ENT_QUOTES, 'UTF-8') ?>" />
    <?php if ($csrfMeta && function_exists('CSRFTokenIni')): ?>
    <meta name="csrf-token" content="<?= CSRFTokenIni() ?>" />
    <?php endif; ?>
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="shortcut icon" href="<?= htmlspecialchars(SITE_FAVICON, ENT_QUOTES, 'UTF-8') ?>" type="image/png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />
    <link rel="stylesheet" href="css/kola-material.css" />
    <link rel="stylesheet" href="css/helpers.css" />
</head>