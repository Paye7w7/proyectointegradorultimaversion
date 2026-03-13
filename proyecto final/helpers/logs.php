<?php
require_once __DIR__ . '/../config/conexion.php';

/**
 * Registra una acción en la tabla logs
 *
 * @param int|null $id_usuario ID del usuario que realiza la acción (puede ser null si no hay sesión)
 * @param string $tabla_afectada Nombre de la tabla afectada (usuarios, reservas, etc.)
 * @param int|null $id_registro_afectado ID del registro afectado
 * @param string $accion Acción realizada (Insertar, Editar, Eliminar, Login, Logout, etc.)
 * @param string|null $detalle Descripción adicional
 */
function registrarLog($id_usuario, $tabla_afectada, $id_registro_afectado, $accion, $detalle = null) {
    $conexion = obtenerConexion();

    $ip_usuario = $_SERVER['REMOTE_ADDR'] ?? 'Desconocida';
    $navegador_usuario = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconocido';

    $stmt = $conexion->prepare("
        INSERT INTO logs (id_usuario, tabla_afectada, id_registro_afectado, accion, detalle, ip_usuario, navegador_usuario)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "isissss",
        $id_usuario,
        $tabla_afectada,
        $id_registro_afectado,
        $accion,
        $detalle,
        $ip_usuario,
        $navegador_usuario
    );
    $stmt->execute();
}
?>
