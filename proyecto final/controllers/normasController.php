<?php
session_start();
require_once '../config/conexion.php';
$conexion = obtenerConexion();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../views/auth/login.php");
    exit();
}

$accion = $_GET['accion'] ?? 'listar';

switch ($accion) {
    case 'guardar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $descripcion = $_POST['descripcion'];
            $activo = isset($_POST['activo']) ? 1 : 0;
            $id_hotel = $_SESSION['usuario']['id_hotel'];

            $stmt = $conexion->prepare("INSERT INTO normas_hoteles (descripcion, activo) VALUES (?, ?)");
            $stmt->bind_param("si", $descripcion, $activo);
            $stmt->execute();
            $id_norma = $stmt->insert_id;

            $stmt2 = $conexion->prepare("INSERT INTO hoteles_normashoteles (id_hotel, id_normas_hoteles, activo) VALUES (?, ?, ?)");
            $stmt2->bind_param("iii", $id_hotel, $id_norma, $activo);
            $stmt2->execute();

            header("Location: ../views/admin/normas.php?mensaje=creado");
            exit();
        }
        break;

    case 'editar':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $descripcion = $_POST['descripcion'];
            $activo = isset($_POST['activo']) ? 1 : 0;

            $stmt = $conexion->prepare("UPDATE normas_hoteles SET descripcion = ?, activo = ? WHERE id_normas_hoteles = ?");
            $stmt->bind_param("sii", $descripcion, $activo, $id);
            $stmt->execute();

            // También actualizamos el estado en la tabla pivote
            $stmt2 = $conexion->prepare("UPDATE hoteles_normashoteles SET activo = ? WHERE id_normas_hoteles = ?");
            $stmt2->bind_param("ii", $activo, $id);
            $stmt2->execute();

            header("Location: ../views/admin/normas.php?mensaje=editado");
            exit();
        }
        break;

    case 'eliminar':
        $id = $_GET['id'];

        // Eliminamos primero de la tabla pivote
        $stmt = $conexion->prepare("DELETE FROM hoteles_normashoteles WHERE id_normas_hoteles = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        // Luego la norma principal
        $stmt2 = $conexion->prepare("DELETE FROM normas_hoteles WHERE id_normas_hoteles = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();

        header("Location: ../views/admin/normas.php?mensaje=eliminado");
        exit();
        break;
}
