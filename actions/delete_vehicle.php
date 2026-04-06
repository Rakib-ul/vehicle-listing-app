<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../classes/vehicle.php";

$db = new Database();
$id = $_GET['id'];

vehicle::delete($db->conn, $id);


?>