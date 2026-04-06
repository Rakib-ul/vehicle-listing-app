<?php 

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/classes/vehicle.php";
$db = new Database();

$vehicle = vehicle::getById($db->conn, $_GET['id']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicle Listings</title>
    
    <link rel="stylesheet" href="editstyle.css">
</head>
<body>

<h1>Edit Vehicle</h1>

<div class="form-container">


    <form action="actions/edit_vehicle.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $vehicle->getId(); ?>">
        <input type="text" name="title" placeholder="Vehicle Title" value="<?php echo $vehicle->getTitle(); ?>" required><br>
        
        <input type="text" name="brand" placeholder="Brand" value="<?php echo $vehicle->getBrand(); ?>" required><br>
        
        <input type="text" name="model" placeholder="Model" value="<?php echo $vehicle->getModel(); ?>" required><br>
        
        <input type="number" name="price" placeholder="Price" value="<?php echo $vehicle->getPrice(); ?>" required><br>
        
        <input type="number" name="year" placeholder="Year" value="<?php echo $vehicle->getYear(); ?>" required><br>

        <button type="submit">Update Vehicle</button>
    </form>


</body>
</html>