<?php
session_start();
require_once '../config/conexion.php';
$conexion = obtenerConexion();

$id_hotel = $_SESSION['usuario']['id_hotel'] ?? null;

// Crear imagen
if (isset($_POST['crear'])) {
    $descripcion = isset($_POST['descripcion']) && trim($_POST['descripcion']) !== '' ? trim($_POST['descripcion']) : '';
    $fecha = date('Y-m-d H:i:s');

    if ($_FILES['imagen']['error'] == 0) {
        $nombreOriginal = $_FILES['imagen']['name'];
        $extension = pathinfo($nombreOriginal, PATHINFO_EXTENSION);
        $nombreArchivo = 'gal_' . uniqid() . '.' . $extension;
        $rutaDestino = '../img/galeria/' . $nombreArchivo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaDestino)) {
            $sql = "INSERT INTO galeria (imagen, descripcion, fecha_subido, activo) VALUES (?, ?, ?, 1)";
            $stmt = $conexion->prepare($sql);
            $stmt->bind_param("sss", $nombreArchivo, $descripcion, $fecha);
            $stmt->execute();

            $id_galeria = $stmt->insert_id;

            // Insertar en tabla pivote
            $sqlPivote = "INSERT INTO hoteles_galeria (id_hotel, id_galeria) VALUES (?, ?)";
            $stmt2 = $conexion->prepare($sqlPivote);
            $stmt2->bind_param("ii", $id_hotel, $id_galeria);
            $stmt2->execute();

            header("Location: ../views/admin/galeria.php");
            exit();
        }
    }
}

// Eliminar imagen
if (isset($_POST['eliminar'])) {
    $id = $_POST['id_galeria'];

    $stmt = $conexion->prepare("DELETE FROM galeria WHERE id_galeria = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $conexion->query("DELETE FROM hoteles_galeria WHERE id_galeria = $id");

    header("Location: ../views/admin/galeria.php");
    exit();
}

// Activar / Desactivar
if (isset($_POST['toggle'])) {
    $id = $_POST['id_galeria'];

    $sql = "UPDATE galeria SET activo = NOT activo WHERE id_galeria = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: ../views/admin/galeria.php");
    exit();
}
