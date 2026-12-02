<?php

session_start();
include 'security/antiCSRF.php';
require_once __DIR__ . '/include/meta.php';
$pageTitle = 'Register — Kola';
$csrfMeta = true;
?>
<!DOCTYPE html>
<html lang="en">
<?php include __DIR__ . '/include/head.php'; ?>
<body>
<section class="hero kola-page is-fullheight">
	<?php include 'include/header.php'; ?>

    <main class="kola-page-main center" style="padding: 2rem 1rem;" id="a">
        <div class="abcd kola-glass-panel has-text-centered">
            <h2 class="title">Create account</h2>
            <p class="content is-small">Register to browse and rent Kola vehicles.</p>
            <form method="post" id="contactForm" class="has-text-left" style="margin-top: 1rem;">
                <div class="field">
                    <label class="label has-text-white" for="uname">Username</label>
                    <div class="control has-icons-left">
                        <input class="input is-medium" id="uname" name="username" type="text" placeholder="Username" value="" autocomplete="username">
                        <span class="icon is-small is-left"><i class="fas fa-user"></i></span>
                    </div>
                    <p class="help ContactError" id="usernameError"></p>
                </div>
                <div class="field">
                    <label class="label has-text-white" for="dob">Date of birth</label>
                    <div class="control has-icons-left">
                        <input class="input is-medium" id="dob" name="dob" type="date" value="">
                        <span class="icon is-small is-left"><i class="fas fa-calendar"></i></span>
                    </div>
                    <p class="help ContactError" id="dobError"></p>
                </div>
                <div class="field">
                    <label class="label has-text-white" for="email">Email</label>
                    <div class="control has-icons-left">
                        <input class="input is-medium" id="email" name="email" type="email" placeholder="you@example.com" value="" autocomplete="email">
                        <span class="icon is-small is-left"><i class="fas fa-envelope"></i></span>
                    </div>
                    <p class="help ContactError" id="emailError"></p>
                </div>
                <div class="field">
                    <label class="label has-text-white" for="pass">Password</label>
                    <div class="control has-icons-left">
                        <input class="input is-medium" id="pass" name="password" type="password" placeholder="Password" value="" autocomplete="new-password">
                        <span class="icon is-small is-left"><i class="fas fa-lock"></i></span>
                    </div>
                    <p class="help ContactError" id="passError"></p>
                </div>
                <div class="field center-column">
                    <input type="submit" class="button" name="submitInfo" id="submitInfo" value="Register">
                </div>
            </form>
        </div>
    </main>

    <?php include 'include/footer-icons.php'; ?>
</section>
<script src="https://cdn.jsdelivr.net/npm/sweetalert"></script>
<?php include __DIR__ . '/include/scripts-common.php'; ?>
<script type="text/javascript" src="js/scriptRegister.js"></script>
<script type="text/javascript" src="js/script.js"></script>
</body>
</html>