<?php
session_start();
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar sesión y rol
    if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 2) {
        header("Location: ../views/auth/login.php");
        exit();
    }

    // Obtener datos
    $id_usuario = $_SESSION['usuario']['id_usuario'];
    $nombre = trim($_POST['nombre'] ?? '');
    $comunidad = trim($_POST['comunidad'] ?? '');
    $id_tipo_hotel = intval($_POST['id_tipo_hotel'] ?? 0);
    $informacion = trim($_POST['informacion'] ?? '');
    $activo = 1;

    // Validar campos obligatorios
    if (empty($nombre) || empty($comunidad) || empty($id_tipo_hotel) || empty($informacion)) {
        $_SESSION['error_hotel'] = "Todos los campos obligatorios deben ser completados";
        header("Location: ../views/huesped/registro-hotel.php");
        exit();
    }

    // Procesar imagen
    $imagen = null;
    $directorioImagenes = "D:/7mo/proyecto final/img/hoteles/";

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombreArchivo = uniqid() . '.' . $extension;
        $rutaCompleta = $directorioImagenes . $nombreArchivo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaCompleta)) {
            $imagen = $nombreArchivo;
        } else {
            $_SESSION['error_hotel'] = "Error al subir la imagen del hotel";
            header("Location: ../views/huesped/registro-hotel.php");
            exit();
        }
    } else {
        $_SESSION['error_hotel'] = "Debes subir una imagen del hotel";
        header("Location: ../views/huesped/registro-hotel.php");
        exit();
    }

    // Insertar hotel
    $conexion = obtenerConexion();
    $stmt = $conexion->prepare("
        INSERT INTO hoteles (imagen, id_tipo_hotel, activo, id_usuario, nombre, comunidad, informacion, fecha_creacion) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("siiisss", $imagen, $id_tipo_hotel, $activo, $id_usuario, $nombre, $comunidad, $informacion);

    if ($stmt->execute()) {
        $id_hotel = $stmt->insert_id;

        // Insertar servicios seleccionados
        if (!empty($_POST['servicios']) && is_array($_POST['servicios'])) {
            $stmtServicio = $conexion->prepare("INSERT INTO hoteles_servicios (id_hotel, id_servicio) VALUES (?, ?)");
            foreach ($_POST['servicios'] as $id_servicio) {
                $id_servicio = intval($id_servicio);
                $stmtServicio->bind_param("ii", $id_hotel, $id_servicio);
                $stmtServicio->execute();
            }
        }

        // Insertar otro servicio si se especifica
        if (!empty($_POST['otro_servicio'])) {
            $otroServicio = trim($_POST['otro_servicio']);
            if ($otroServicio !== '') {
                $stmtNuevoServicio = $conexion->prepare("INSERT INTO servicios (activo, nombre) VALUES (1, ?)");
                $stmtNuevoServicio->bind_param("s", $otroServicio);
                if ($stmtNuevoServicio->execute()) {
                    $idNuevoServicio = $stmtNuevoServicio->insert_id;

                    $stmtInsertPivot = $conexion->prepare("INSERT INTO hoteles_servicios (id_hotel, id_servicio) VALUES (?, ?)");
                    $stmtInsertPivot->bind_param("ii", $id_hotel, $idNuevoServicio);
                    $stmtInsertPivot->execute();
                }
            }
        }

        // Cambiar rol del usuario a administrador
        $stmt = $conexion->prepare("UPDATE usuarios SET id_rol = 1 WHERE id_usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();

        $_SESSION['usuario'] = [
            'id_usuario' => $id_usuario,
            'nombre' => $_SESSION['usuario']['nombre'] ?? '',
            'apellido_paterno' => $_SESSION['usuario']['apellido_paterno'] ?? '',
            'apellido_materno' => $_SESSION['usuario']['apellido_materno'] ?? '',
            'gmail' => $_SESSION['usuario']['gmail'] ?? '',
            'imagen' => $_SESSION['usuario']['imagen'] ?? null,
            'rol' => 1,
            'id_hotel' => $id_hotel,
            'nombre_hotel' => $nombre
        ];

        $_SESSION['exito_hotel'] = "Hotel registrado exitosamente. Ahora eres administrador.";
        header("Location: ../views/admin/index.php");
        exit();
    } else {
        $_SESSION['error_hotel'] = "Error al registrar el hotel: " . $stmt->error;
        header("Location: ../views/huesped/registro-hotel.php");
        exit();
    }
} else {
    header("Location: ../views/huesped/registro-hotel.php");
    exit();
}
