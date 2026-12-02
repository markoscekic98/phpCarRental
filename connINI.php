<?php

$configPath = __DIR__ . '/config.local.php';
if (is_file($configPath)) {
	$dbConfig = require $configPath;
} else {
	$dbConfig = [
		'db_host' => getenv('DB_HOST') ?: 'localhost',
		'db_name' => getenv('DB_NAME') ?: 'kola',
		'db_user' => getenv('DB_USER') ?: 'root',
		'db_pass' => getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
	];
}

$pdoDBServer = $dbConfig['db_host'];
$pdoDB = $dbConfig['db_name'];
$pdoUserName = $dbConfig['db_user'];
$pdoPassword = $dbConfig['db_pass'];

try {
	$conn = new PDO(
		"mysql:host=$pdoDBServer;dbname=$pdoDB;charset=utf8mb4",
		$pdoUserName,
		$pdoPassword,
		[
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_EMULATE_PREPARES => false,
		]
	);
} catch (PDOException $connErr) {
	http_response_code(503);
	exit('Error with database');
}