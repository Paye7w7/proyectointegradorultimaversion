<?php
require_once '../../controllers/pagosController.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Pagos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include '../partials/navbar.php'; ?>

<div class="container mt-4">
    <h2 class="mb-4">Mis Pagos</h2>

    <?php if (count($pagos) > 0): ?>

        <?php $tipo_cambio = 6.96; // Tasa de cambio fija ?>

        <!-- Pagos Pagados -->
        <h4>Pagos Pagados</h4>
        <div class="table-responsive mb-5">
            <table class="table table-bordered table-hover">
                <thead class="table-success">
                <tr>
                    <th>ID Pago</th>
                    <th>Hotel</th>
                    <th>Habitación</th>
                    <th>Fecha de Pago</th>
                    <th>Monto Total (USD)</th>
                    <th>Monto Total (Bs)</th>
                    <th>Estado</th>
                    <th>Código Pago Físico</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($pagos as $pago): ?>
                    <?php if ($pago['estado'] === 'pagado'): ?>
                        <tr>
                            <td><?php echo $pago['id_pago']; ?></td>
                            <td><?php echo htmlspecialchars($pago['nombre_hotel']); ?></td>
                            <td><?php echo htmlspecialchars($pago['numero_habitacion']); ?></td>
                            <td><?php echo $pago['fecha']; ?></td>
                            <td>$<?php echo number_format($pago['monto_total'], 2); ?></td>
                            <td>Bs <?php echo number_format($pago['monto_total'] * $tipo_cambio, 2); ?></td>
                            <td><span class="badge bg-success">Pagado</span></td>
                            <td>
                                <?php 
                                if (!empty($pago['codigo_pago_fisico'])) {
                                    echo htmlspecialchars($pago['codigo_pago_fisico']);
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagos Pendientes -->
        <h4>Pagos Pendientes</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-warning">
                <tr>
                    <th>ID Pago</th>
                    <th>Hotel</th>
                    <th>Habitación</th>
                    <th>Fecha de Pago</th>
                    <th>Monto Total (USD)</th>
                    <th>Monto Total (Bs)</th>
                    <th>Estado</th>
                    <th>Código Pago Físico</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($pagos as $pago): ?>
                    <?php if ($pago['estado'] === 'pendiente'): ?>
                        <tr>
                            <td><?php echo $pago['id_pago']; ?></td>
                            <td><?php echo htmlspecialchars($pago['nombre_hotel']); ?></td>
                            <td><?php echo htmlspecialchars($pago['numero_habitacion']); ?></td>
                            <td><?php echo $pago['fecha']; ?></td>
                            <td>$<?php echo number_format($pago['monto_total'], 2); ?></td>
                            <td>Bs <?php echo number_format($pago['monto_total'] * $tipo_cambio, 2); ?></td>
                            <td><span class="badge bg-warning text-dark">Pendiente</span></td>
                            <td>
                                <?php 
                                if (!empty($pago['codigo_pago_fisico'])) {
                                    echo htmlspecialchars($pago['codigo_pago_fisico']);
                                } else {
                                    echo '-';
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>
        <div class="alert alert-info">No tienes pagos registrados.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
