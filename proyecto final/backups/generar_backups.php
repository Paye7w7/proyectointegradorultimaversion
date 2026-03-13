<?php
session_start();

// Verificar rol del usuario (solo superadmin)
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 3) {
    header("Location: ../../auth/login.php");
    exit();
}



date_default_timezone_set('America/La_Paz');

echo "<h2 style='color:#0078D7;'>🚀 Iniciando generación de backups...</h2>";
echo "<hr>";

// === Backup de la base de datos ===
include 'backup_db.php';
echo "<hr>";

// === Backup del sistema ===
include 'backup_sistema.php';
echo "<hr>";

echo "<h3 style='color:green;'>🎉 Proceso completado. Ambos backups creados correctamente.</h3>";

// === MOSTRAR LISTA DE BACKUPS DISPONIBLES ===
echo "<h2 style='margin-top:30px;'>📦 Archivos de Respaldo Disponibles</h2>";

$carpetas = [
    'respaldos_bd' => 'Base de Datos',
    'respaldos_sistema' => 'Sistema Completo'
];

echo "<div style='font-family:Arial; margin-top:20px;'>";

foreach ($carpetas as $carpeta => $titulo) {
    $rutaCarpeta = __DIR__ . "/$carpeta";
    echo "<h3 style='color:#444;'>📁 $titulo</h3>";

    if (is_dir($rutaCarpeta)) {
        $archivos = scandir($rutaCarpeta);
        $archivos = array_diff($archivos, ['.', '..']);

        if (count($archivos) > 0) {
            echo "<table border='1' cellpadding='10' cellspacing='0' style='border-collapse:collapse; width:100%; margin-bottom:30px;'>
                    <tr style='background-color:#0078D7; color:white;'>
                        <th>Nombre del archivo</th>
                        <th>Tamaño</th>
                        <th>Fecha de creación</th>
                        <th>Descargar</th>
                    </tr>";

            foreach ($archivos as $archivo) {
                $rutaArchivo = $rutaCarpeta . '/' . $archivo;
                $tamano = round(filesize($rutaArchivo) / 1024, 2) . " KB";
                $fecha = date("Y-m-d H:i:s", filemtime($rutaArchivo));

                // URL de descarga (asegúrate de que la carpeta backups sea accesible)
                $urlDescarga = "respaldos_{$carpeta}/" . urlencode($archivo);

                echo "<tr>
                        <td>$archivo</td>
                        <td>$tamano</td>
                        <td>$fecha</td>
                        <td><a href='$urlDescarga' download style='background-color:#28a745; color:white; padding:6px 12px; text-decoration:none; border-radius:5px;'>⬇ Descargar</a></td>
                      </tr>";
            }

            echo "</table>";
        } else {
            echo "<p style='color:gray;'>No hay respaldos en esta carpeta.</p>";
        }
    } else {
        echo "<p style='color:red;'>No existe la carpeta: $rutaCarpeta</p>";
    }
}

echo "</div>";
?>
