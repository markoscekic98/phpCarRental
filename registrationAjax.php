<?php
session_start();
require_once __DIR__ . '/include/input.php';
require_once __DIR__ . '/security/password.php';

$regErrors = array();
ob_start();
if (isset($_POST['usernameAjax'], $_POST['dobAjax'], $_POST['emAjax'], $_POST['passAjax'], $_POST['csrfTokenLogin'])) {
	$username = input_string($_POST['usernameAjax']);
	$userEmail = input_string($_POST['emAjax']);
	$userPassword = input_string($_POST['passAjax']);
	$userDateOfBirth = input_string($_POST['dobAjax']);
	$dobTemp = DateTime::createFromFormat('Y-m-d', $userDateOfBirth);
	if (!$dobTemp) {
		array_push($regErrors, 'Date of birth must be in YYYY-MM-DD format.');
		$dob = '';
	} else {
		$dob = $dobTemp->format('Y-m-d');
	}
	$csrfFromClient = input_string($_POST['csrfTokenLogin']);
	define('usernameRegEx', '/^[a-z0-9]{4,13}$/');
	define('emailRegEx', '/^[a-z0-9]+@[a-z]{2,8}\.[a-z]{2,3}$/');
	define('passwordRegEx', '/^[a-z0-9]{5,20}$/');

	if (!preg_match(usernameRegEx, $username)) {
		array_push($regErrors, 'Username is not valid. valid username must include alpanumeric word 4 - 13 in length.');
	}
	if (!preg_match(emailRegEx, $userEmail)) {
		array_push($regErrors, 'Email is not valid, valid email must include 10 letters and numbers only with @gmail.com for example.');
	}
	if (!preg_match(passwordRegEx, $userPassword)) {
		array_push($regErrors, 'Password must containt letters & numbers only, minimal password lenght is 5, maximum is 20.');
	}
	$userPasswordHash = hash_user_password($userPassword);

	if ($dob !== '' && (time() < strtotime('+18 years', strtotime($dob)))) {
		array_push($regErrors, 'User must be at least 18.');
		if (time() < strtotime('+150 years', strtotime($dob))) {
			array_push($regErrors, 'Take it easy Captain America');
		}
	}
	if (!isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrfFromClient)) {
		array_push($regErrors, 'Prevented cross site cookie forgery attack');
	}
	if (count($regErrors) !== 0) {
		if (count($regErrors) === 1) {
			echo json_encode($regErrors[0]);
		} else {
			echo json_encode(implode(', ', $regErrors));
		}
		exit;
	}

	require 'connINI.php';

	try {
		$checkExistingEmail = $conn->prepare('SELECT email FROM user WHERE email = :email LIMIT 1');
		$checkExistingEmail->bindParam(':email', $userEmail);
		$checkExistingEmail->execute();
		if ($checkExistingEmail->rowCount() > 0) {
			echo json_encode('Given email address is already used');
			exit;
		}

		$checkExistingUsername = $conn->prepare('SELECT username FROM user WHERE username = :username LIMIT 1');
		$checkExistingUsername->bindParam(':username', $username);
		$checkExistingUsername->execute();
		if ($checkExistingUsername->rowCount() > 0) {
			echo json_encode('Given username is already used');
			exit;
		}

		$insertNewUser = $conn->prepare('INSERT INTO user (username, email, password, DOB) VALUES (:username, :email, :password, :dob)');
		$insertNewUser->bindParam(':username', $username);
		$insertNewUser->bindParam(':email', $userEmail);
		$insertNewUser->bindParam(':password', $userPasswordHash);
		$insertNewUser->bindParam(':dob', $dob);
		$insertNewUser->execute();

		echo json_encode('Your registration was successful');
	} catch (PDOException $ex) {
		error_log('Registration failed: ' . $ex->getMessage());
		echo json_encode('Database error');
	}
}