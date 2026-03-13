<?php
require_once __DIR__ . '/../config/config.php';

class Database {
    private static $instance = null;
    
    public static function getConnection() {
        if (self::$instance === null) {
            self::$instance = new mysqli(
                Config::DB_HOST, 
                Config::DB_USER, 
                Config::DB_PASS, 
                Config::DB_NAME, 
                Config::DB_PORT
            );
            
            if (self::$instance->connect_error) {
                throw new Exception("Error de conexión: " . self::$instance->connect_error);
            }
            self::$instance->set_charset("utf8mb4");
        }
        return self::$instance;
    }
    
    public static function closeConnection() {
        if (self::$instance !== null) {
            self::$instance->close();
            self::$instance = null;
        }
    }
}