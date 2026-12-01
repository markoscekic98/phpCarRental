<?php
function CSRFTokenIni()
{
	$csrfToken = bin2hex(random_bytes(32));
//	$filterCSRF_Token = htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8');
	if (!isset($_SESSION['csrf_token'])) {
		$_SESSION['csrf_token'] = $csrfToken;
		return $csrfToken;
	} else {
		return $_SESSION['csrf_token'];
	}
}