<?php
session_start();
require_once '../config/conexion.php';
require_once '../helpers/logs.php'; // ✅ Se agrega el helper para registrar logs

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recoger datos del formulario
    $nombre = $_POST['nombre'] ?? '';
    $apellido_paterno = $_POST['apellido_paterno'] ?? '';
    $apellido_materno = $_POST['apellido_materno'] ?? '';
    $gmail = $_POST['gmail'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $contraseña = $_POST['contraseña'] ?? '';

    // Asignar rol según el correo
    if (str_contains(strtolower($gmail), 'superadmin')) {
        $id_rol = 3; // superadmin
    } else {
        $id_rol = 2; // huésped
    }

    // Validar datos básicos
    if (empty($nombre) || empty($apellido_paterno) || empty($gmail) || empty($contraseña)) {
        $_SESSION['error_registro'] = "Todos los campos obligatorios deben ser completados";
        
        // ❌ Log de intento fallido por campos vacíos
        registrarLog(null, 'usuarios', null, 'Registro fallido', "Intento de registro incompleto (correo: $gmail)");
        
        header("Location: ../views/auth/register.php");
        exit();
    }

    // Conexión a la BD
    $conexion = obtenerConexion();

    // Verificar si el correo ya existe
    $stmt = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE gmail = ?");
    $stmt->bind_param("s", $gmail);
    $stmt->execute();
    $resultado = $stmt->get_result();
    
    if ($resultado->num_rows > 0) {
        $_SESSION['error_registro'] = "El correo electrónico ya está registrado";

        // ❌ Log de intento con correo repetido
        registrarLog(null, 'usuarios', null, 'Registro fallido', "Intento de registro con correo ya existente: $gmail");
        
        header("Location: ../views/auth/register.php");
        exit();
    }

    // Procesar imagen
    $imagen = null;
    $directorioImagenes = "D:/7mo/proyecto final/img/usuarios/";
    
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombreArchivo = uniqid() . '.' . $extension;
        $rutaCompleta = $directorioImagenes . $nombreArchivo;
        
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaCompleta)) {
            $imagen = $nombreArchivo;
        }
    }

    // Hash de la contraseña
    $contraseñaHash = password_hash($contraseña, PASSWORD_DEFAULT);

    // Insertar usuario
    $stmt = $conexion->prepare("
        INSERT INTO usuarios (id_rol, imagen, gmail, contraseña, apellido_paterno, apellido_materno, telefono, nombre)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("isssssss", $id_rol, $imagen, $gmail, $contraseñaHash, $apellido_paterno, $apellido_materno, $telefono, $nombre);
    
    if ($stmt->execute()) {
        // ✅ Registro exitoso
        $id_usuario = $conexion->insert_id;

        registrarLog($id_usuario, 'usuarios', $id_usuario, 'Registro', "Nuevo usuario registrado: $nombre $apellido_paterno ($gmail)");

        // Iniciar sesión automática
        $_SESSION['usuario'] = [
            'id_usuario' => $id_usuario,
            'nombre' => $nombre,
            'apellido_paterno' => $apellido_paterno,
            'apellido_materno' => $apellido_materno,
            'gmail' => $gmail,
            'imagen' => $imagen,
            'rol' => $id_rol
        ];

        // ✅ Log de login automático después del registro
        registrarLog($id_usuario, 'usuarios', $id_usuario, 'Login', "Inicio de sesión automático después del registro");

        // Redirigir según el rol
        if ($id_rol == 3) {
            header("Location: ../views/superadmin/landig.php");
        } else {
            header("Location: ../views/huesped/index.php");
        }
        exit();
    } else {
        // ❌ Error al insertar usuario
        registrarLog(null, 'usuarios', null, 'Error', "Error al registrar usuario con correo: $gmail. Detalle: {$stmt->error}");
        
        $_SESSION['error_registro'] = "Error al registrar el usuario. Por favor, inténtalo de nuevo.";
        header("Location: ../views/auth/register.php");
        exit();
    }
} else {
    header("Location: ../views/auth/register.php");
    exit();
}
?>
