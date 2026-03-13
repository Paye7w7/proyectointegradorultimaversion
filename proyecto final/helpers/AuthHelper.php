<?php
class AuthHelper {
    
    public function __construct() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function checkAuth() {
        if (!isset($_SESSION['id_usuario'])) {
            header('Location: /auth/login.php');
            exit();
        }
        return true;
    }

    public function hasRole($roles) {
        if (!isset($_SESSION['id_rol'])) {
            return false;
        }
        
        if (is_array($roles)) {
            return in_array($_SESSION['id_rol'], $roles);
        }
        
        return $_SESSION['id_rol'] == $roles;
    }

    public function getUserRole() {
        return $_SESSION['id_rol'] ?? null;
    }

    public function getUserHotel() {
        return $_SESSION['id_hotel'] ?? null;
    }

    public function getUserId() {
        return $_SESSION['id_usuario'] ?? null;
    }

    public function getUserName() {
        return $_SESSION['nombre'] ?? null;
    }
}
?>