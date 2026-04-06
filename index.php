<?php

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/classes/vehicle.php";

$database = new Database();

$vehicles = vehicle::getAll($database->conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicle Listings</title>
    
    <link rel="stylesheet" href="indexstyle.css">
</head>
<body>

<h1>Vehicle Listings</h1>
<a href="add.php">add vehicle</a>
<?php if (count($vehicles) > 0): ?>
    <table>
        <tr>
            <th>Title</th>
            <th>Brand</th>
            <th>Model</th>
            <th>Price ($)</th>
            <th>Year</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($vehicles as $v): ?>
            <tr>
                <td>
                    <?php echo $v->getTitle(); ?>
                </td>
                <td>
                    <?php echo $v->getBrand(); ?>
                </td>
                <td>
                    <?php echo $v->getModel(); ?>
                </td>
                <td>
                    <?php echo number_format($v->getPrice(), 2); ?>
                </td>
                <td>
                    <?php echo $v->getYear(); ?>
                </td>
                <td>
                    <a href="edit.php?id=<?php echo $v->getId(); ?>">edit</a>
                    <a href="actions/delete_vehicle.php?id=<?php echo $v->getId(); ?>" onclick="return confirm('Are you sure you want to delete this vehicle?');">delete</a>
                </td>

            </tr>
        <?php endforeach; ?>
<?php endif ;?>
</body>
</html>