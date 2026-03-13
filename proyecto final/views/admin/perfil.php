<?php
require_once '../../controllers/perfilControlleradmi.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container {
            max-width: 800px;
            margin: 30px auto;
        }
        .profile-pic {
            max-width: 150px;
            max-height: 150px;
            object-fit: cover;
            border-radius: 50%;
        }
    </style>
</head>
<body>

<?php include '../partials/navbaradmin.php'; ?>

<div class="container form-container">
    <h2 class="mb-4">Editar Perfil</h2>

    <?php if (isset($_SESSION['exito_perfil'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['exito_perfil']; unset($_SESSION['exito_perfil']); ?></div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_perfil'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_perfil']; unset($_SESSION['error_perfil']); ?></div>
    <?php endif; ?>

    <form action="../../controllers/perfilControlleradmi.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3 text-center">
            <?php if (!empty($usuario['imagen'])): ?>
                <img src="../../img/usuarios/<?php echo htmlspecialchars($usuario['imagen']); ?>" alt="Foto de perfil" class="profile-pic">
            <?php else: ?>
                <p class="text-muted">Sin imagen</p>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="imagen" class="form-label">Actualizar Imagen</label>
            <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
            <input type="hidden" name="imagen_actual" value="<?php echo htmlspecialchars($usuario['imagen']); ?>">
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre*</label>
                <input type="text" class="form-control" name="nombre" id="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="telefono" class="form-label">Teléfono</label>
                <input type="text" class="form-control" name="telefono" id="telefono" value="<?php echo htmlspecialchars($usuario['telefono']); ?>">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="apellido_paterno" class="form-label">Apellido Paterno*</label>
                <input type="text" class="form-control" name="apellido_paterno" id="apellido_paterno" value="<?php echo htmlspecialchars($usuario['apellido_paterno']); ?>" required>
            </div>
            <div class="col-md-6">
                <label for="apellido_materno" class="form-label">Apellido Materno</label>
                <input type="text" class="form-control" name="apellido_materno" id="apellido_materno" value="<?php echo htmlspecialchars($usuario['apellido_materno']); ?>">
            </div>
        </div>

        <div class="mb-3">
            <label for="gmail" class="form-label">Correo Electrónico*</label>
            <input type="email" class="form-control" name="gmail" id="gmail" value="<?php echo htmlspecialchars($usuario['gmail']); ?>" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Nueva Contraseña (opcional)</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Deja vacío para no cambiar">
        </div>

        <button type="submit" class="btn btn-primary w-100">Guardar Cambios</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
