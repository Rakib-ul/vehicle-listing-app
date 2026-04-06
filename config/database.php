<?php 

class Database {
    private $host = "localhost";
    private $db_name = "vehicle_listings";
    private $username = "root"; 
    private $password = ""; 
    public $conn;

    public function __construct() {
        $this -> conn = mysqli_connect(
            $this -> host,
            $this -> username,
            $this -> password,
            $this -> db_name
        );

        if (!$this -> conn ) {
            die  ("Connection failed: " . mysqli_connect_error());
        }
        
        $sql = "CREATE TABLE IF NOT EXISTS vehicles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL, 
            brand VARCHAR(255) NOT NULL, 
            model VARCHAR(255) NOT NULL,
            price DOUBLE NOT NULL,
            year INT NOT NULL
            )";
        
        if (mysqli_query($this -> conn, $sql)){
        }
        else {
            echo "Error creating table: " . mysqli_error($this -> conn);
        }
        
    }
}




?>