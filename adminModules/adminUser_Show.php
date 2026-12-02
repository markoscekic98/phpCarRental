<?php
require_once __DIR__ . '/../security/adminGuard.php';
require_admin_api();
require '../connINI.php';
try {
	$getUsers = $conn->query('SELECT userID, username, email, DOB AS dob
        FROM user WHERE adminToken IS NULL')->fetchAll();
	if (count($getUsers) > 0) {
		echo json_encode($getUsers);
	}
} catch (PDOException $ex) {
	//
}