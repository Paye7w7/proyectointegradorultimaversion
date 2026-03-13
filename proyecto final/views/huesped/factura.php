<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 2) {
    header("Location: ../../login.php");
    exit();
}

require_once '../../config/conexion.php';
$conexion = obtenerConexion();

if (!isset($_GET['id_pago'])) {
    echo "No se especificó el pago.";
    exit();
}

$id_pago = intval($_GET['id_pago']);

// Consulta para obtener datos de factura, pago, reserva, habitación, hotel y usuario
$sql = "
SELECT 
    f.id_factura,
    f.fecha AS fecha_factura,
    p.metodo_pago,
    p.fecha AS fecha_pago,
    r.fecha_inicio,
    r.fecha_fin,
    r.monto_total,
    h.numero_habitacion,
    ho.nombre AS nombre_hotel,
    u.nombre,
    u.apellido_paterno,
    u.apellido_materno
FROM facturas f
INNER JOIN pagos p ON f.id_pago = p.id_pago
INNER JOIN reservas r ON p.id_reserva = r.id_reservas
INNER JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
INNER JOIN hoteles ho ON h.id_hotel = ho.id_hotel
INNER JOIN usuarios u ON r.id_usuario = u.id_usuario
WHERE f.id_pago = ? AND f.activo = 1
LIMIT 1";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_pago);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Factura no encontrada para este pago o no tienes permiso para verla.";
    exit();
}

$factura = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Factura N° <?php echo $factura['id_factura']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <?php include '../partials/navbar.php'; ?>

    <div class="container mt-5">
        <h2>Factura N° <?php echo $factura['id_factura']; ?></h2>
        <p><strong>Fecha de emisión:</strong> <?php echo $factura['fecha_factura']; ?></p>
        <p><strong>Nombre del cliente:</strong> <?php echo htmlspecialchars($factura['nombre'] . ' ' . $factura['apellido_paterno'] . ' ' . $factura['apellido_materno']); ?></p>
        <p><strong>Hotel:</strong> <?php echo htmlspecialchars($factura['nombre_hotel']); ?></p>
        <p><strong>Habitación:</strong> <?php echo htmlspecialchars($factura['numero_habitacion']); ?></p>
        <p><strong>Fecha de reserva:</strong> <?php echo $factura['fecha_inicio']; ?> a <?php echo $factura['fecha_fin']; ?></p>
        <p><strong>Monto total:</strong> $<?php echo number_format($factura['monto_total'], 2); ?></p>
        <p><strong>Método de pago:</strong> <?php echo htmlspecialchars($factura['metodo_pago']); ?></p>
        <p><strong>Fecha de pago:</strong> <?php echo $factura['fecha_pago']; ?></p>

        <hr />
        <a href="../../herramientas/fpdf186/facturaPdf.php?id_pago=<?php echo $id_pago; ?>" class="btn btn-primary" target="_blank">Descargar Factura PDF</a>
        <a href="index.php" class="btn btn-secondary">Ir al menú principal</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
