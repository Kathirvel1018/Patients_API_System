<?php

class Database
{
    private $host     = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "hospital_db";
    // Removed port — WAMP/XAMPP default MySQL runs on 3306
    // If your MySQL runs on a custom port, uncomment and set below:
    // private $port = 3306;

    public $conn;

    public function connect()
    {
        $this->conn = mysqli_connect(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if (!$this->conn) {
            // Return JSON error instead of die() so response stays consistent
            http_response_code(500);
            echo json_encode([
                "status"  => false,
                "message" => "DB Connection Failed: " . mysqli_connect_error(),
                "data"    => []
            ]);
            exit();
        }

        return $this->conn;
    }
}
?>