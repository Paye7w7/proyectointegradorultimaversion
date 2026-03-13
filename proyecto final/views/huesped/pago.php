<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 2) {
    header("Location: ../../login.php");
    exit();
}

require_once '../../config/conexion.php';
$conexion = obtenerConexion();

if (!isset($_GET['id_reserva'])) {
    echo "Reserva no especificada.";
    exit();
}

$id_reserva = intval($_GET['id_reserva']);
$id_usuario = $_SESSION['usuario']['id_usuario'];
$tipo_cambio = 6.96;

// Obtener detalles de la reserva y del usuario
$sql = "SELECT r.*, h.numero_habitacion, u.nombre, u.apellido_paterno, u.apellido_materno
        FROM reservas r
        INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
        INNER JOIN usuarios u ON r.id_usuario = u.id_usuario
        WHERE r.id_reservas = ? AND r.id_usuario = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $id_reserva, $id_usuario);
$stmt->execute();
$resultado = $stmt->get_result();
$reserva = $resultado->fetch_assoc();

if (!$reserva) {
    echo "No se encontró la reserva.";
    exit();
}

$monto_bs = $reserva['monto_total'] * $tipo_cambio;
$nombre_usuario = $reserva['nombre'] . ' ' . $reserva['apellido_paterno'] . ' ' . $reserva['apellido_materno'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Pagar Reserva</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include '../partials/navbar.php'; ?>

    <div class="container mt-5">
        <h3>Pago de Reserva</h3>

        <div class="card mb-4">
            <div class="card-body">
                <h5>Detalles de la Reserva</h5>
                <p><strong>Usuario:</strong> <?php echo htmlspecialchars($nombre_usuario); ?></p>
                <p><strong>Habitación:</strong> <?php echo htmlspecialchars($reserva['numero_habitacion']); ?></p>
                <p><strong>Fecha Inicio:</strong> <?php echo $reserva['fecha_inicio']; ?></p>
                <p><strong>Fecha Fin:</strong> <?php echo $reserva['fecha_fin']; ?></p>
                <p><strong>Monto Total:</strong> $<?php echo number_format($reserva['monto_total'], 2); ?> USD / Bs <?php echo number_format($monto_bs, 2); ?></p>
                <p><strong>Estado:</strong> <?php echo ucfirst($reserva['estado']); ?></p>
            </div>
        </div>

        <form action="../../controllers/pagoController.php" method="POST" class="mb-3">
            <input type="hidden" name="id_reserva" value="<?php echo $id_reserva; ?>">

            <div class="mb-3">
                <label for="metodo_pago" class="form-label">Método de Pago</label>
                <select name="metodo_pago" id="metodo_pago" class="form-select" required>
                    <option value="">Seleccione un método</option>
                    <option value="Transferencia bancaria">Transferencia bancaria</option>
                    <option value="Tarjeta de crédito">Tarjeta de crédito</option>
                    <option value="Tarjeta de débito">Tarjeta de débito</option>
                    <option value="Pago móvil">Pago móvil</option>
                    <option value="Efectivo">Efectivo</option>
                </select>
            </div>

            <button type="submit" name="pagar" class="btn btn-success">Confirmar Pago</button>
        </form>

        <!-- Formulario para cancelar reserva -->
        <form action="../../controllers/pagoController.php" method="POST" onsubmit="return confirm('¿Está seguro de cancelar la reserva?');">
            <input type="hidden" name="id_reserva" value="<?php echo $id_reserva; ?>">
            <button type="submit" name="cancelar" class="btn btn-danger">Cancelar Reserva</button>
        </form>
    </div>

    <?php if (isset($_GET['pago']) && $_GET['pago'] === 'exito' && isset($_GET['id_pago'])): ?>
    <?php $id_pago = intval($_GET['id_pago']); ?>
    <!-- Modal con botón corregido -->
    <div class="modal fade" id="pagoExitosoModal" tabindex="-1" aria-labelledby="pagoExitosoLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pagoExitosoLabel">¡Pago exitoso!</h5>
                </div>
                <div class="modal-body">
                    Su pago fue procesado correctamente.<br>
                    ¿Desea generar la factura o volver al menú principal?
                </div>
                <div class="modal-footer">
                    <a href="../../controllers/generarFacturaController.php?id_pago=<?php echo $id_pago; ?>" class="btn btn-primary">Generar Factura</a>
                    <a href="index.php" class="btn btn-secondary">Ir al Menú Principal</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var modal = new bootstrap.Modal(document.getElementById('pagoExitosoModal'));
            modal.show();
        });
    </script>
<?php endif; ?>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>