<?php
require_once 'config/Database.php';

class LogHelper {
    private $conn;

    public function __construct() {
        $this->conn = obtenerConexion();
    }

    public function register($accion, $tabla, $id_registro = null, $detalle = null) {
        $query = "INSERT INTO logs (id_usuario, accion, tabla_afectada, id_registro_afectado, detalle, ip_usuario, navegador_usuario, fecha) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $id_usuario = $_SESSION['id_usuario'] ?? null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $navegador = $_SERVER['HTTP_USER_AGENT'] ?? null;

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ississs", 
            $id_usuario, 
            $accion, 
            $tabla, 
            $id_registro, 
            $detalle, 
            $ip, 
            $navegador
        );

        return $stmt->execute();
    }

    public function getByRecord($tabla, $id_registro, $limit = 10) {
        $query = "SELECT l.*, u.nombre as usuario_nombre, u.apellido_paterno 
                  FROM logs l
                  LEFT JOIN usuarios u ON l.id_usuario = u.id_usuario
                  WHERE l.tabla_afectada = ? AND l.id_registro_afectado = ?
                  ORDER BY l.fecha DESC
                  LIMIT ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("sii", $tabla, $id_registro, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $logs = [];
        while ($row = $result->fetch_assoc()) {
            $logs[] = $row;
        }
        
        return $logs;
    }
}
?>