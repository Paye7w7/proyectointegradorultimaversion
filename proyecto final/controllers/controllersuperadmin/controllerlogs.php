<?php
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 3) {
    header("Location: ../../auth/login.php");
    exit();
}

require_once __DIR__ . '/../../config/conexion.php';
$conexion = obtenerConexion();

/* ==========================
   PAGINACIÓN
========================== */

$registros_por_pagina = 10;

// Página actual
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_actual < 1) $pagina_actual = 1;

$offset = ($pagina_actual - 1) * $registros_por_pagina;

/* ==========================
   TOTAL DE REGISTROS
========================== */

$total_sql = "SELECT COUNT(*) as total FROM logs";
$total_result = $conexion->query($total_sql);
$total_fila = $total_result->fetch_assoc();
$total_registros = $total_fila['total'];

$total_paginas = ceil($total_registros / $registros_por_pagina);

/* ==========================
   CONSULTA PAGINADA
========================== */

$sql = "
    SELECT l.*, u.nombre AS nombre_usuario, u.apellido_paterno
    FROM logs l
    LEFT JOIN usuarios u ON l.id_usuario = u.id_usuario
    ORDER BY l.fecha DESC
    LIMIT $registros_por_pagina OFFSET $offset
";

$result = $conexion->query($sql);

$logs = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $logs[] = $row;
    }
}

$conexion->close();
?>