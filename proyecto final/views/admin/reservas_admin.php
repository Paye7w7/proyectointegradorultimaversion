<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

require_once '../../controllers/reservasAdmin.php';

$tipo_cambio = 6.96; // Tipo de cambio USD a Bs

// Función para filtrar reservas por mes y ordenar por fecha_inicio descendente
function filtrarReservasPorMesOrdenadas($reservas, $mes) {
    $filtradas = array_filter($reservas, function($reserva) use ($mes) {
        $fechaInicioMes = (int)date('n', strtotime($reserva['fecha_inicio']));
        $fechaFinMes = (int)date('n', strtotime($reserva['fecha_fin']));
        return $fechaInicioMes === $mes || $fechaFinMes === $mes;
    });
    usort($filtradas, function($a, $b) {
        return strtotime($b['fecha_inicio']) - strtotime($a['fecha_inicio']);
    });
    return $filtradas;
}

// Obtener el mes a filtrar (por ejemplo desde un formulario o GET)
$mesSeleccionado = isset($_GET['mes']) ? (int)$_GET['mes'] : (int)date('n');

$reservasFiltradas = filtrarReservasPorMesOrdenadas($reservas, $mesSeleccionado);

$reservas_realizadas = array_filter($reservasFiltradas, fn($r) => strtolower($r['estado']) === 'realizada');
$reservas_canceladas = array_filter($reservasFiltradas, fn($r) => strtolower($r['estado']) === 'cancelada');

function nombreMes($num) {
    $meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
    return $meses[$num - 1] ?? '';
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Reservas - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .cancelada { background-color: #f8d7da !important; }
    </style>
</head>
<body>
<?php include '../partials/navbaradmin.php'; ?>

<div class="container mt-5">
    <h2 class="mb-4">Reservas Realizadas en tu Hotel - <?php echo nombreMes($mesSeleccionado); ?></h2>

    <form method="get" class="mb-4 d-flex align-items-center gap-3">
        <label for="mes" class="form-label mb-0">Filtrar por mes:</label>
        <select id="mes" name="mes" class="form-select" style="width: 180px;">
            <?php
            for ($i = 1; $i <= 12; $i++) {
                $selected = ($i === $mesSeleccionado) ? 'selected' : '';
                echo "<option value=\"$i\" $selected>" . nombreMes($i) . "</option>";
            }
            ?>
        </select>
        <button type="submit" class="btn btn-primary">Filtrar</button>
        <a href="generarReporteReserva.php?mes=<?php echo $mesSeleccionado ?>" class="btn btn-success ms-auto">Generar reporte PDF</a>
    </form>

    <?php if (count($reservas_realizadas) === 0 && count($reservas_canceladas) === 0): ?>
        <div class="alert alert-info">No se han realizado reservas para este mes.</div>
    <?php else: ?>

        <?php if (count($reservas_realizadas) > 0): ?>
            <h4>Reservas Realizadas</h4>
            <div class="table-responsive mb-5">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Hotel</th>
                            <th>Nº Habitación</th>
                            <th>Imagen</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Monto Total (USD)</th>
                            <th>Monto Total (Bs)</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservas_realizadas as $res): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($res['nombre_hotel']); ?></td>
                                <td><?php echo htmlspecialchars($res['numero_habitacion']); ?></td>
                                <td>
                                    <?php if (!empty($res['imagenes'])): ?>
                                        <img src="../../img/habitaciones/<?php echo $res['imagenes']; ?>" width="100" height="70" style="object-fit:cover;">
                                    <?php else: ?>
                                        <span class="text-muted">Sin imagen</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date("d/m/Y", strtotime($res['fecha_inicio'])); ?></td>
                                <td><?php echo date("d/m/Y", strtotime($res['fecha_fin'])); ?></td>
                                <td>$<?php echo number_format($res['monto_total'], 2); ?></td>
                                <td>Bs <?php echo number_format($res['monto_total'] * $tipo_cambio, 2); ?></td>
                                <td><span class="badge bg-success">Realizada</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if (count($reservas_canceladas) > 0): ?>
            <h4>Reservas Canceladas</h4>
            <div class="table-responsive mb-5">
                <table class="table table-bordered table-hover">
                    <thead class="table-danger">
                        <tr>
                            <th>Hotel</th>
                            <th>Nº Habitación</th>
                            <th>Imagen</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Monto Total (USD)</th>
                            <th>Monto Total (Bs)</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservas_canceladas as $res): ?>
                            <tr class="cancelada">
                                <td><?php echo htmlspecialchars($res['nombre_hotel']); ?></td>
                                <td><?php echo htmlspecialchars($res['numero_habitacion']); ?></td>
                                <td>
                                    <?php if (!empty($res['imagenes'])): ?>
                                        <img src="../../img/habitaciones/<?php echo $res['imagenes']; ?>" width="100" height="70" style="object-fit:cover;">
                                    <?php else: ?>
                                        <span class="text-muted">Sin imagen</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo date("d/m/Y", strtotime($res['fecha_inicio'])); ?></td>
                                <td><?php echo date("d/m/Y", strtotime($res['fecha_fin'])); ?></td>
                                <td>$<?php echo number_format($res['monto_total'], 2); ?></td>
                                <td>Bs <?php echo number_format($res['monto_total'] * $tipo_cambio, 2); ?></td>
                                <td><span class="badge bg-danger">Cancelada</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
