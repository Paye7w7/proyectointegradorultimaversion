<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../config/conexion.php';
$conexion = obtenerConexion();
$id_hotel = $_SESSION['usuario']['id_hotel'];

$sql = "
SELECT n.id_normas_hoteles, n.descripcion, n.activo
FROM normas_hoteles n
JOIN hoteles_normashoteles hn ON n.id_normas_hoteles = hn.id_normas_hoteles
WHERE hn.id_hotel = ?
";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_hotel);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Normas del Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include '../partials/navbaradmin.php'; ?>
<div class="container mt-5">
    <h2>Normas del Hotel</h2>

    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success">
            <?php
            if ($_GET['mensaje'] === 'creado') echo "Norma registrada.";
            elseif ($_GET['mensaje'] === 'editado') echo "Norma actualizada.";
            elseif ($_GET['mensaje'] === 'eliminado') echo "Norma eliminada.";
            ?>
        </div>
    <?php endif; ?>

    <!-- Formulario crear -->
    <form action="../../controllers/normasController.php?accion=guardar" method="POST" class="mb-4">
        <div class="mb-3">
            <label for="descripcion" class="form-label">Nueva norma:</label>
            <textarea name="descripcion" class="form-control" required></textarea>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="activo" id="activo" checked>
            <label class="form-check-label" for="activo">Activa</label>
        </div>
        <button type="submit" class="btn btn-primary">Agregar norma</button>
    </form>

    <!-- Lista de normas -->
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Descripción</th>
                <th>Activo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($norma = $resultado->fetch_assoc()): ?>
            <tr>
                <form action="../../controllers/normasController.php?accion=editar" method="POST">
                    <input type="hidden" name="id" value="<?php echo $norma['id_normas_hoteles']; ?>">
                    <td>
                        <textarea name="descripcion" class="form-control" rows="2"><?php echo htmlspecialchars($norma['descripcion']); ?></textarea>
                    </td>
                    <td class="text-center">
                        <input type="checkbox" name="activo" <?php echo $norma['activo'] ? 'checked' : ''; ?>>
                    </td>
                    <td>
                        <button type="submit" class="btn btn-sm btn-success">Guardar</button>
                        <a href="../../controllers/normasController.php?accion=eliminar&id=<?php echo $norma['id_normas_hoteles']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro de eliminar esta norma?')">Eliminar</a>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
