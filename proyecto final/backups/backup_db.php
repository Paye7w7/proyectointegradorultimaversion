<?php
date_default_timezone_set('America/La_Paz');

// === INCLUIR CONEXIÓN ===
require_once __DIR__ . '/../config/conexion.php';

// Obtenemos los datos de conexión desde la función
$host = '127.0.0.1';
$port = 3306;
$usuario = 'root';
$password = '13760584';
$baseDatos = 'sistema_hoteles';

// === RUTA DE RESPALDOS ===
$carpetaBackup = __DIR__ . '/respaldos_bd/';
if (!file_exists($carpetaBackup)) {
    mkdir($carpetaBackup, 0777, true);
}

// === NOMBRE DEL ARCHIVO ===
$fecha = date('Y-m-d_H-i-s');
$nombreArchivo = "backup_db_{$baseDatos}_{$fecha}.sql";
$rutaCompleta = $carpetaBackup . $nombreArchivo;

// === RUTA DEL EJECUTABLE MYSQLDUMP ===
// (Ruta por defecto para MySQL 8.0 en Windows)
$mysqldump = "\"C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe\"";

// === COMANDO DE BACKUP ===
// Incluye puerto y contraseña (sin espacios extra)
$comando = "{$mysqldump} --user=\"{$usuario}\" --password=\"{$password}\" --host=\"{$host}\" --port={$port} {$baseDatos} > \"{$rutaCompleta}\"";

// === EJECUTAR COMANDO ===
system($comando, $resultado);

// === MENSAJE DE RESULTADO ===
if ($resultado === 0) {
    echo "<h3 style='color:green;'>✅ Backup de base de datos creado correctamente:</h3>";
    echo "<p><b>Archivo:</b> {$rutaCompleta}</p>";
} else {
    echo "<h3 style='color:red;'>❌ Error al crear el backup de la base de datos.</h3>";
    echo "<p>Verifica que la ruta de mysqldump y los datos de conexión sean correctos.</p>";
    echo "<p><b>Comando ejecutado:</b><br><code>{$comando}</code></p>";
}
?>
