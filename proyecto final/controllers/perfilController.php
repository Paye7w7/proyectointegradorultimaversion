<?php
session_start();
require_once __DIR__ . '/../config/conexion.php';


if (!isset($_SESSION['usuario'])) {
    header("Location: ../views/auth/login.php");
    exit();
}

$conexion = obtenerConexion();
$id_usuario = $_SESSION['usuario']['id_usuario'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $apellido_paterno = $_POST['apellido_paterno'] ?? '';
    $apellido_materno = $_POST['apellido_materno'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $gmail = $_POST['gmail'] ?? '';
    $password_nueva = $_POST['password'] ?? '';
    $imagen_actual = $_POST['imagen_actual'];

    // Validar datos básicos
    if (empty($nombre) || empty($apellido_paterno) || empty($gmail)) {
        $_SESSION['error_perfil'] = "Los campos obligatorios deben ser completados.";
        header("Location: ../views/huesped/perfil.php");
        exit();
    }

    // Procesar imagen si se sube
    $imagen = $imagen_actual;
    // Dentro del controlador, después de obtener $imagen_actual

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
    $directorioImagenes = __DIR__ . '/../img/usuarios/';
    if (!is_dir($directorioImagenes)) {
        mkdir($directorioImagenes, 0755, true);
    }

    $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
    $nombre_img = uniqid() . '.' . $ext;
    $ruta = $directorioImagenes . $nombre_img;

    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta)) {
        // Eliminar imagen anterior si existe y no es vacía
        if (!empty($imagen_actual) && file_exists($directorioImagenes . $imagen_actual)) {
            unlink($directorioImagenes . $imagen_actual);
        }
        $imagen = $nombre_img;
    } else {
        $_SESSION['error_perfil'] = "No se pudo subir la imagen.";
        header("Location: ../views/huesped/perfil.php");
        exit();
    }
}


    // Actualizar con o sin contraseña
    if (!empty($password_nueva)) {
        $password_encriptada = password_hash($password_nueva, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nombre=?, apellido_paterno=?, apellido_materno=?, telefono=?, gmail=?, contraseña=?, imagen=? WHERE id_usuario=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssssssi", $nombre, $apellido_paterno, $apellido_materno, $telefono, $gmail, $password_encriptada, $imagen, $id_usuario);
    } else {
        $sql = "UPDATE usuarios SET nombre=?, apellido_paterno=?, apellido_materno=?, telefono=?, gmail=?, imagen=? WHERE id_usuario=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssssssi", $nombre, $apellido_paterno, $apellido_materno, $telefono, $gmail, $imagen, $id_usuario);
    }

    if ($stmt->execute()) {
        // Actualizar sesión con los nuevos datos
        $_SESSION['usuario']['nombre'] = $nombre;
        $_SESSION['usuario']['apellido_paterno'] = $apellido_paterno;
        $_SESSION['usuario']['apellido_materno'] = $apellido_materno;
        $_SESSION['usuario']['telefono'] = $telefono;
        $_SESSION['usuario']['gmail'] = $gmail;
        $_SESSION['usuario']['imagen'] = $imagen;

        $_SESSION['exito_perfil'] = "Perfil actualizado exitosamente.";
    } else {
        $_SESSION['error_perfil'] = "Error al actualizar el perfil.";
    }

    header("Location: ../views/huesped/perfil.php"); 
    exit();
} else {
    // Obtener los datos del usuario para mostrar en el formulario
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();
    $stmt->close();
}
?>
