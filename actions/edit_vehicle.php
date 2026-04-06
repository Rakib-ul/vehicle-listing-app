<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../classes/vehicle.php";

$db = new Database();
$vehicle = new vehicle(
    $_POST['id'],
    $_POST['title'],
    $_POST['brand'],
    $_POST['model'],
    $_POST['price'],
    $_POST['year']
);
$vehicle -> update($db -> conn, $vehicle);


?>