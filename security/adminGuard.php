<?php

require_once __DIR__ . '/../connINI.php';

/**
 * Require an authenticated admin for JSON admin endpoints.
 */
function require_admin_api(): void
{
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	if (!isset($_SESSION['userLoggedIN'])) {
		http_response_code(403);
		header('Content-Type: application/json');
		echo json_encode('Unauthorized');
		exit;
	}

	global $conn;
	$userId = (int) $_SESSION['userLoggedIN']->userID;
	$check = $conn->prepare('SELECT userID FROM user WHERE userID = :userID AND adminToken IS NOT NULL LIMIT 1');
	$check->bindValue(':userID', $userId, PDO::PARAM_INT);
	$check->execute();
	if ($check->rowCount() !== 1) {
		http_response_code(403);
		header('Content-Type: application/json');
		echo json_encode('Admin access required');
		exit;
	}
}

/**
 * Redirect non-admins away from admin pages.
 */
function require_admin_page(): void
{
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	if (!isset($_SESSION['userLoggedIN'])) {
		header('Location: login.php');
		exit;
	}

	global $conn;
	$userId = (int) $_SESSION['userLoggedIN']->userID;
	$check = $conn->prepare('SELECT userID FROM user WHERE userID = :userID AND adminToken IS NOT NULL LIMIT 1');
	$check->bindValue(':userID', $userId, PDO::PARAM_INT);
	$check->execute();
	if ($check->rowCount() !== 1) {
		header('Location: account.php');
		exit;
	}
}