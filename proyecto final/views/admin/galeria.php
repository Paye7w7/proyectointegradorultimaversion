<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../config/conexion.php';
$conexion = obtenerConexion();
$id_hotel = $_SESSION['usuario']['id_hotel'] ?? null;

// Obtener galería del hotel
$sql = "
    SELECT g.*, hg.id_hotel
    FROM galeria g
    INNER JOIN hoteles_galeria hg ON g.id_galeria = hg.id_galeria
    WHERE hg.id_hotel = ?
";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_hotel);
$stmt->execute();
$galeria = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Galería del Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include '../partials/navbaradmin.php'; ?>
    <div class="container mt-4">
        <h3>Galería del Hotel</h3>

        <!-- Formulario para agregar imagen -->
        <form action="../../controllers/galeriaController.php" method="POST" enctype="multipart/form-data" class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label">Imagen</label>
                <input type="file" name="imagen" class="form-control" required accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label">Descripción</label>
                <input type="text" name="descripcion" class="form-control">
            </div>

            <div class="col-12">
                <button type="submit" name="crear" class="btn btn-success">Subir Imagen</button>
            </div>
        </form>

        <!-- Lista galería -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Imagen</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                    <th>Activo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $galeria->fetch_assoc()): ?>
                    <tr>
                        <td><img src="../../img/galeria/<?php echo htmlspecialchars($row['imagen']); ?>" width="120"></td>
                        <td><?php echo htmlspecialchars($row['descripcion']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['fecha_subido'])); ?></td>
                        <td><?php echo $row['activo'] ? 'Sí' : 'No'; ?></td>
                        <td>
                            <form action="../../controllers/galeriaController.php" method="POST" class="d-inline">
                                <input type="hidden" name="id_galeria" value="<?php echo $row['id_galeria']; ?>">
                                <button name="editar" class="btn btn-sm btn-warning">Editar</button>
                            </form>
                            <form action="../../controllers/galeriaController.php" method="POST" class="d-inline">
                                <input type="hidden" name="id_galeria" value="<?php echo $row['id_galeria']; ?>">
                                <button name="eliminar" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta imagen?')">Eliminar</button>
                            </form>
                            <form action="../../controllers/galeriaController.php" method="POST" class="d-inline">
                                <input type="hidden" name="id_galeria" value="<?php echo $row['id_galeria']; ?>">
                                <button name="toggle" class="btn btn-sm btn-secondary">
                                    <?php echo $row['activo'] ? 'Desactivar' : 'Activar'; ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>