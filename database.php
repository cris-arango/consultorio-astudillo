<?php
class Database {
    private $host = 'localhost';
    private $port = 3307;
    private $db   = 'gestion_usuarios';
    private $user = 'root';
    private $pass = '';
    public $conn;

    public function connect() {
        try {
            $this->conn = new PDO(
                "mysql:host=$this->host;port=$this->port;dbname=$this->db;charset=utf8mb4",
                $this->user, $this->pass,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (Exception $e) {
            die("<h3 style='color:#ff4444;'>Error de conexión: " . $e->getMessage() . "</h3>");
        }
        return $this->conn;
    }
}
?>