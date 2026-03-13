<?php
require_once '../../controllers/misReservasController.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include '../partials/navbar.php'; ?>

<div class="container mt-4">
    <h2 class="mb-4">Mis Reservas</h2>

    <?php if (isset($_GET['accion']) && $_GET['accion'] === 'ok'): ?>
        <div class="alert alert-success">¡Acción realizada exitosamente!</div>
    <?php endif; ?>

    <?php if (count($reservas) > 0): ?>
        
        <!-- Reservas Realizadas -->
<h4>Reservas Realizadas</h4>
<div class="table-responsive mb-5">
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
        <tr>
            <th>Hotel</th>
            <th>Habitación</th>
            <th>Fecha de entrada</th>
            <th>Fecha de salida</th>
            <th>Noches</th>
            <th>Monto Total (USD)</th>
            <th>Monto Total (Bs)</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($reservas as $reserva): ?>
            <?php if ($reserva['estado'] == 'realizada'): ?>
                <tr>
                    <td><?php echo htmlspecialchars($reserva['nombre_hotel']); ?></td>
                    <td><?php echo htmlspecialchars($reserva['numero_habitacion']); ?></td>
                    <td><?php echo $reserva['fecha_inicio']; ?></td>
                    <td><?php echo $reserva['fecha_fin']; ?></td>
                    <td>
                        <?php
                        $inicio = new DateTime($reserva['fecha_inicio']);
                        $fin = new DateTime($reserva['fecha_fin']);
                        echo $inicio->diff($fin)->days;
                        ?>
                    </td>
                    <?php
                    $tipo_cambio = 6.96;
                    $monto_bs = $reserva['monto_total'] * $tipo_cambio;
                    ?>
                    <td>$<?php echo number_format($reserva['monto_total'], 2); ?></td>
                    <td>Bs <?php echo number_format($monto_bs, 2); ?></td>
                    <td><span class="badge bg-success">Realizada</span></td>
                    <td>
                        <?php
                        $fechaFin = new DateTime($reserva['fecha_fin']);
                        $hoy = new DateTime();
                        if ($fechaFin >= $hoy):
                        ?>
                            <form action="../../controllers/confirmarReservaController.php" method="POST">
                                <input type="hidden" name="id_reserva" value="<?php echo $reserva['id_reservas']; ?>">
                                <input type="hidden" name="id_habitacion" value="<?php echo $reserva['id_habitacion']; ?>">
                                <input type="hidden" name="accion" value="cancelar">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de cancelar esta reserva?, una vez cancelada no hay vuelta atrás');">Cancelar</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">Finalizada</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

        <!-- Reservas Canceladas -->
        <h4>Reservas Canceladas</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-secondary">
                <tr>
                    <th>Hotel</th>
                    <th>Habitación</th>
                    <th>Fecha de entrada</th>
                    <th>Fecha de salida</th>
                    <th>Noches</th>
                    <th>Monto Total (USD)</th>
                    <th>Monto Total (Bs)</th>
                    <th>Estado</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($reservas as $reserva): ?>
                    <?php if ($reserva['estado'] == 'cancelada'): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($reserva['nombre_hotel']); ?></td>
                            <td><?php echo htmlspecialchars($reserva['numero_habitacion']); ?></td>
                            <td><?php echo $reserva['fecha_inicio']; ?></td>
                            <td><?php echo $reserva['fecha_fin']; ?></td>
                            <td>
                                <?php
                                $inicio = new DateTime($reserva['fecha_inicio']);
                                $fin = new DateTime($reserva['fecha_fin']);
                                echo $inicio->diff($fin)->days;
                                ?>
                            </td>
                            <?php
                            $tipo_cambio = 6.96;
                            $monto_bs = $reserva['monto_total'] * $tipo_cambio;
                            ?>
                            <td>$<?php echo number_format($reserva['monto_total'], 2); ?></td>
                            <td>Bs <?php echo number_format($monto_bs, 2); ?></td>
                            <td><span class="badge bg-secondary">Cancelada</span></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">No tienes reservas registradas.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
