<?php
require_once __DIR__ . '/../security/adminGuard.php';
require_admin_api();
require '../connINI.php';
try {
	$getFeatureColor = $conn->query('select distinct(color) from car;')->fetchAll();
	$getFeatureBodyType = $conn->query('select distinct(bodyType) from car;')->fetchAll();
	$getFeatureFuel = $conn->query('select distinct(fuel) from car;')->fetchAll();
	if (count($getFeatureColor) > 0 && count($getFeatureBodyType) > 0 && count($getFeatureFuel)) {
		$arrFeatures = [$getFeatureColor, $getFeatureBodyType, $getFeatureFuel];
		echo json_encode($arrFeatures);
	}
} catch (PDOException $ex) {
	http_response_code(500);
	echo json_encode('Database error');
}