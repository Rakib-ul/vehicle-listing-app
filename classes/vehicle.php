<?php

class vehicle
{
    private $id;
    private $title;
    private $brand;
    private $model;
    private $price;
    private $year;
    public function __construct($id,$title, $brand, $model, $price, $year)
    {
        $this->id = $id;
        $this->title = $title;
        $this->brand = $brand;
        $this->model = $model;
        $this->price = $price;
        $this->year = $year;

    }
    public function getId()
    {
        return $this->id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getBrand()
    {
        return $this->brand;
    }

    public function getModel()
    {
        return $this->model;
    }

    public function getPrice()
    {
        return $this->price;
    }

    public function getYear()
    {
        return $this->year;
    }

    public function save($conn)
    {
        $sql = "INSERT INTO vehicles (title, brand, model, price, year) VALUES (
            ' " . $this->getTitle() . " ',
            ' " . $this->getBrand() . " ',
            ' " . $this->getModel() . " ',
            " . $this->getPrice() . ",
            " . $this->getYear() . "
        )";

        if (mysqli_query($conn, $sql)) {
            echo "New vehicle added successfully";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    }

    public static function getAll($conn)
    {
        $sql = "SELECT * FROM vehicles";
        $result = mysqli_query($conn, $sql);
        $vehicles = [];
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $vehicles[] = new vehicle(
                    $row['id'],
                    $row['title'],
                    $row['brand'],
                    $row['model'],
                    $row['price'],
                    $row['year']
                );
            }
            
        }

        return $vehicles;
    }

    public static function getById($conn, $id){
        $sql = "SELECT * FROM vehicles where id = $id";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            return new vehicle(
                $row['id'],
                $row['title'],
                $row['brand'],
                $row['model'],
                $row['price'],
                $row['year']
            );
        }
    }

    public static function update($conn, $vehicle){
        $sql = "UPDATE vehicles SET 
            title = ' " . $vehicle->getTitle() . " ',
            brand = ' " . $vehicle->getBrand() . " ',
            model = ' " . $vehicle->getModel() . " ',
            price = " . $vehicle->getPrice() . ",
            year = " . $vehicle->getYear() . "
            WHERE id = " . $vehicle->getId();

        if (mysqli_query($conn, $sql)) {
            echo "Vehicle updated successfully";
            header("Location: ../index.php");
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }

    }

    public static function delete($conn, $id){
        $sql = "DELETE FROM vehicles WHERE id = " . $id;

        if (mysqli_query($conn, $sql)) {
            echo "Vehicle deleted successfully";
            header("Location: ../index.php");
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }

    }



}



?>