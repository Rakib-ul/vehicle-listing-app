<?php 

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../classes/vehicle.php";


$db = new Database();
$vehicle = new vehicle(
    null,
    $_POST['title'],
    $_POST['brand'],
    $_POST['model'],
    $_POST['price'],
    $_POST['year']
);

$vehicle -> save($db -> conn);

header("Location: ../index.php");
?>