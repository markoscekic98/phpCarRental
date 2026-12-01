<?php
require_once __DIR__ . '/../security/adminGuard.php';
require_admin_api();

if (isset($_FILES['file'])) {
	$fileGotten = basename($_FILES['file']['name']);
	echo json_encode('success, ' . $fileGotten);
}