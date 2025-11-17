<?php
require_once '../config/database.php';

class Usuario {
    private $db;
    public $nombre, $correo, $contraseña, $rol;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    // Registrar nuevo usuario
    public function registrar() {
        $sql = "INSERT INTO usuarios (nombre, correo, contraseña, rol) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $hash = password_hash($this->contraseña, PASSWORD_DEFAULT);
        return $stmt->execute([$this->nombre, $this->correo, $hash, $this->rol]);
    }

    // Login
    public function login($correo, $pass) {
        $sql = "SELECT * FROM usuarios WHERE correo = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$correo]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user && password_verify($pass, $user['contraseña'])) {
            return $user;
        }
        return false;
    }

    // Verificar si el correo ya existe
    public function correoExiste($correo) {
        $sql = "SELECT id FROM usuarios WHERE correo = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$correo]);
        return $stmt->fetch() !== false;
    }

    // Verificar si el nombre ya existe
    public function nombreExiste($nombre) {
        $sql = "SELECT id FROM usuarios WHERE nombre = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$nombre]);
        return $stmt->fetch() !== false;
    }
}
?>