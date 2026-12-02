<?php
require_once __DIR__ . '/../security/adminGuard.php';
require_admin_api();

try {
	require '../connINI.php';
	$addCar = $conn->query('select * from carbrand;')->fetchAll();
	if (count($addCar) > 0) {
		$htmlGetBrands = '';
		foreach ($addCar as $brend) {
			$htmlGetBrands .= "<option name='{$brend->brandID}' value='{$brend->brandID}'  data='{$brend->brandID}'>" . htmlspecialchars($brend->brand, ENT_QUOTES, 'UTF-8') . ' </option>';
		}
		echo $htmlGetBrands;
	}
} catch (PDOException $ex) {
	//
}