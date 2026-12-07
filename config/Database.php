<?php

class Database
{
    private $host;
    private $user;
    private $pass;
    private $db_name;
    private $port;

    public $conn;

    public function __construct()
    {
        // Konfigurasi default XAMPP
        $this->host = getenv('DB_HOST') ?: 'localhost';
        $this->user = getenv('DB_USER') ?: 'root';
        $this->pass = getenv('DB_PASSWORD') ?: '';
        $this->db_name = getenv('DB_NAME') ?: 'Informatix-Academy';
        $this->port = (int) (getenv('DB_PORT') ?: 3306);
    }

    public function getConnection()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli(
                $this->host,
                $this->user,
                $this->pass,
                $this->db_name,
                $this->port
            );

            $this->conn->set_charset('utf8mb4');

            return $this->conn;

        } catch (mysqli_sql_exception $e) {
            error_log("Database connection error: " . $e->getMessage());

            throw new RuntimeException(
                "Koneksi database gagal. Periksa konfigurasi database.",
                0,
                $e
            );
        }
    }
}