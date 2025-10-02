<?php
class User {
    private $conn;

    public function __construct() {
        $this->conn = new Database();
    }
    public function login($data) {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$data['email']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($data['senha'], $user['senha'])) {
            return true;
        }
        // Caso contrário, retorna false
        return false;
    }
}