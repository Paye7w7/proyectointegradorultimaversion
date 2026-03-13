<?php
date_default_timezone_set('America/La_Paz');

$carpetaProyecto = realpath("D:/proyectointegrador/proyecto final");
$carpetaBackup = __DIR__ . '/respaldos_sistema/';
if (!file_exists($carpetaBackup)) {
    mkdir($carpetaBackup, 0777, true);
}

$fecha = date('Y-m-d_H-i-s');
$nombreArchivo = "backup_sistema_{$fecha}.zip";
$rutaCompleta = $carpetaBackup . $nombreArchivo;

$zip = new ZipArchive();
if ($zip->open($rutaCompleta, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    die("❌ No se pudo crear el archivo ZIP.");
}

$dir = new RecursiveDirectoryIterator($carpetaProyecto, RecursiveDirectoryIterator::SKIP_DOTS);
$files = new RecursiveIteratorIterator($dir, RecursiveIteratorIterator::SELF_FIRST);

foreach ($files as $file) {
    $filePath = realpath($file);
    $relativePath = substr($filePath, strlen($carpetaProyecto) + 1);

    if (is_dir($filePath)) {
        $zip->addEmptyDir($relativePath);
    } else {
        $zip->addFile($filePath, $relativePath);
    }
}

$zip->close();

echo "<h3>✅ Backup del sistema generado correctamente:</h3>";
echo "<p><b>Archivo:</b> {$rutaCompleta}</p>";
?>
