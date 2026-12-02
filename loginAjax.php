<?php
session_start();
require_once __DIR__ . '/include/input.php';
require_once __DIR__ . '/security/password.php';

$loginErrors = array();
ob_start();

if (isset($_POST['usernameLogin']) && isset($_POST['passwordLogin']) && isset($_POST['csrfTokenLogin'])) {

	$usernameLogin = input_string($_POST['usernameLogin']);
	$passwordLogin = input_string($_POST['passwordLogin']);
	$csrfFromClient = input_string($_POST['csrfTokenLogin']);
	define('usernameRegEx', '/^[a-z0-9]{4,13}$/');
	define('passwordRegEx', '/^[a-z0-9]{5,20}$/');

	if (!preg_match(usernameRegEx, $usernameLogin)) {
		array_push($loginErrors, 'Username is not valid. For username to be valid must be alphanumerical word, 4 - 13 in length');
	}
	if (!preg_match(passwordRegEx, $passwordLogin)) {
		array_push($loginErrors, 'Password must contain letters & numbers only. Minimal password length is 5, maximum is 20');
	}

	if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrfFromClient)) {
		array_push($loginErrors, 'Prevented cross site cookie forgery attack');
	}

	if (count($loginErrors) === 0) {
		require 'connINI.php';
		try {
			$loginAttempt = $conn->prepare('SELECT userID, password FROM user WHERE username = :userLogin LIMIT 1');
			$loginAttempt->bindParam(':userLogin', $usernameLogin);
			$loginAttempt->execute();

			if ($loginAttempt->rowCount() > 0) {
				$row = $loginAttempt->fetch();
				if (verify_user_password($passwordLogin, $row->password)) {
					upgrade_password_hash_if_legacy($conn, (int) $row->userID, $passwordLogin, $row->password);
					$loginTime = date('Y-m-d H:i:s');
					$_SESSION['userLoggedIN'] = (object) ['userID' => $row->userID];
					$_SESSION['userLogInTimestamp'] = $loginTime;

					$wantsAdmin = isset($_POST['adminTokenLogin'])
						&& isset($_SESSION['adminLogin'])
						&& hash_equals($_SESSION['adminLogin'], input_string($_POST['adminTokenLogin']));

					if ($wantsAdmin) {
						$adminLogin = $conn->prepare('SELECT userID FROM user WHERE username = :userLogin AND adminToken IS NOT NULL LIMIT 1');
						$adminLogin->bindParam(':userLogin', $usernameLogin);
						$adminLogin->execute();
						if ($adminLogin->rowCount() === 1) {
							echo json_encode('admin.php');
							exit;
						}
						echo json_encode('Admin access is not enabled for this account');
					} else {
						echo json_encode('account.php');
					}
				} else {
					echo json_encode('Check password and try again');
				}
			} else {
				echo json_encode('No username found, check username or register if you didnt');
			}
		} catch (PDOException $ex) {
			echo json_encode('Database error');
		}
	}
	if (count($loginErrors) > 0) {
		$stringErrs = implode('||', $loginErrors);
		echo json_encode($stringErrs);
	}
}