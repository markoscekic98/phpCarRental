<?php

session_start();
include 'security/antiCSRF.php';
require_once __DIR__ . '/include/meta.php';
$checkboxShaVal = bin2hex(random_bytes(16));
if (!isset($_SESSION['adminLogin'])) {
	$_SESSION['adminLogin'] = $checkboxShaVal;
}
$pageTitle = 'Login — Kola';
$csrfMeta = true;
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/include/head.php'; ?>
<body>
<section class="hero kola-page is-fullheight">
	<?php include 'include/header.php'; ?>

    <main class="kola-page-main center" style="padding: 2rem 1rem;">
        <div class="abcd kola-glass-panel has-text-centered">
            <h2 class="title">Login</h2>
            <p class="content is-small">Sign in to rent from the Kola fleet.</p>
            <form method="post" id="loginForm" class="has-text-left" style="margin-top: 1rem;">
                <div class="field">
                    <label class="label has-text-white" for="uname">Username</label>
                    <div class="control has-icons-left">
                        <input class="input is-medium" id="uname" name="username" type="text" placeholder="Username" value="" autocomplete="username">
                        <span class="icon is-small is-left"><i class="fas fa-user"></i></span>
                    </div>
                    <p class="help ContactError" id="usernameError"></p>
                </div>
                <div class="field">
                    <label class="label has-text-white" for="pass">Password</label>
                    <div class="control has-icons-left">
                        <input class="input is-medium" id="pass" name="password" type="password" placeholder="Password" value="" autocomplete="current-password">
                        <span class="icon is-small is-left"><i class="fas fa-lock"></i></span>
                    </div>
                    <p class="help ContactError" id="passError"></p>
                </div>
                <div class="field">
                    <label class="has-text-white">
                        <input type="checkbox" class="checkbox" name="adminLogin" id="adminLogin" value="<?= htmlspecialchars($_SESSION['adminLogin'], ENT_QUOTES, 'UTF-8') ?>">
                        Admin login
                    </label>
                </div>
                <div class="field center-column">
                    <input type="submit" class="button" name="submitInfo" id="submitInfo" value="Sign in">
                </div>
            </form>
        </div>
    </main>

    <?php include 'include/footer-icons.php'; ?>
</section>
<script src="https://cdn.jsdelivr.net/npm/sweetalert"></script>
<?php include __DIR__ . '/include/scripts-common.php'; ?>
<script type="text/javascript" src="js/scriptLogin.js"></script>
<script type="text/javascript" src="js/script.js"></script>
</body>
</html>