<?php
require_once __DIR__ . '/../security/adminGuard.php';
require_admin_api();

if (isset($_POST['brandID'])) {
	require '../connINI.php';

	$brandID = (int) $_POST['brandID'];
	if ($brandID > 0 && $brandID < 100000) {
		try {
			$getModel = $conn->prepare('SELECT model, modelID FROM carmodel WHERE brandID = :id');
			$getModel->bindValue(':id', $brandID, PDO::PARAM_INT);
			$getModel->execute();
			$model = $getModel->fetchAll();
			if ($getModel->rowCount() > 0) {
				echo json_encode($model);
			}
		} catch (PDOException $ex) {
			http_response_code(500);
			echo json_encode('Database error');
		}
	}
}