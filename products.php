<?php

session_start();
include 'security/antiCSRF.php';
require_once __DIR__ . '/include/meta.php';
$checkboxShaVal = bin2hex(random_bytes(16));
if (!isset($_SESSION['adminLogin'])) {
	$_SESSION['adminLogin'] = $checkboxShaVal;
}
?>
<!DOCTYPE html>
<html lang="en">
<?php $pageTitle = 'Vehicles — Kola'; $csrfMeta = true; include __DIR__ . '/include/head.php'; ?>
<body>
<section class="hero kola-page is-fullheight">
	<?php include 'include/header.php'; ?>

    <div class="kola-toolbar">
        <div class="buttons">
            <button type="button" class="button is-outlined"><span class="material-symbols-outlined">sort</span> Sort</button>
            <button type="button" class="button is-dark" id="cheaper">Cheaper</button>
            <button type="button" class="button is-dark" id="pricier">Pricier</button>


<!--        <ul>-->
<!--            <li class="is-big">-->
<!--                <select class="has-dropdown button  is-dark" id="clickSelectColor">-->
<!---->
<!--                </select>-->
<!--            </li>-->
<!---->
<!--        </ul>-->
<!--        <ul>-->


            <button type="button" class="button" id="refine">Refine search</button>
        </div>
<!--        </ul>-->


    </div>
    <div id="divTabela">


        <div class="field refineField ">
            <p class="subtitle is-6">Choose vehicle color</p>
            <div class="control has-icons-left">
                <div class="select  is-primary">
                    <select id="selectColor" name="refineColor"></select>
                </div>
                <div class="icon is-small is-left">
                    <i class="fas fa-palette"></i>
                </div>
            </div>
        </div>

        <div class="field refineField">
            <p class="subtitle is-6">Select production year</p>
            <div class="control has-icons-left">

                <div class="select is-primary">

                    <select id="selectYear" name="refineProductionYear"></select>
                </div>
                <div class="icon is-small is-left">
                    <i class="fas fa-calendar"></i>
                </div>
            </div>
        </div>

        <div class="field refineField">
            <p class="subtitle is-6">Select body type</p>
            <div class="control has-icons-left">
                <div class="select is-primary">
                    <select id="selectBodyType" name="refineBodyType"></select>
                </div>
                <div class="icon is-small is-left">
                    <i class="fas fa-car"></i>
                </div>
            </div>
        </div>
    </div>
    <!-- <div id='wrapper'> -->
    <main class="basic-grid" id="keyboardHtml"></main>
    <?php include 'include/footer-icons.php'; ?>
</section>


<script src="https://cdn.jsdelivr.net/npm/sweetalert"></script>
<?php include __DIR__ . '/include/scripts-common.php'; ?>
<script type="text/javascript" src="js/script.js"></script>
<script type="text/javascript" src="js/image-utils.js"></script>
<script type="text/javascript" src="js/scriptProduct.js"></script>

</body>

</html>