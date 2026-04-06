<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vehicle</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h2>Add Vehicle</h2>

    <form action="actions/add_vehicle.php" method="POST">
        <input type="text" name="title" placeholder="Vehicle Title" required>
        
        <input type="text" name="brand" placeholder="Brand" required>
        
        <input type="text" name="model" placeholder="Model" required>
        
        <input type="number" name="price" placeholder="Price" required>
        
        <input type="number" name="year" placeholder="Year" required>

        <button type="submit">Add Vehicle</button>
    </form>
</div>

</body>
</html>