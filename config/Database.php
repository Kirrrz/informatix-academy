<?php

class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    
    private $db_name = "Informatix-Academy";
    
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db_name);

            if ($this->conn->connect_error) {
                die("Koneksi Gagal: " . $this->conn->connect_error);
            }
        } catch(Exception $e) {
            echo "Error Database: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>