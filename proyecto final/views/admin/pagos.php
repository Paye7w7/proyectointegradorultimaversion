<?php
require_once '../../controllers/pagosAdmin.php';

$mesActual = date('n');
$mesesEsp = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pagos Recibidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .pagado { background-color: #d4edda; }
        .pendiente { background-color: #fff3cd; }
        .cancelado { background-color: #f8d7da; }
    </style>
</head>
<body>
    <?php include '../partials/navbaradmin.php'; ?>

    <div class="container mt-5">
        <h2>Pagos Recibidos</h2>

        <!-- FILTRO MES -->
        <form method="GET" class="row g-3 align-items-center mb-4">
            <div class="col-auto">
                <label for="mes" class="col-form-label">Filtrar por mes:</label>
            </div>
            <div class="col-auto">
                <select name="mes" id="mes" class="form-select" onchange="this.form.submit()">
                    <?php
                    for ($m = 1; $m <= 12; $m++) {
                        $selected = (isset($_GET['mes']) && (int)$_GET['mes'] === $m) || (!isset($_GET['mes']) && $mesActual === $m) ? 'selected' : '';
                        echo "<option value=\"$m\" $selected>{$mesesEsp[$m]}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-auto">
                <a href="generarReportePago.php?mes=<?= isset($_GET['mes']) ? (int)$_GET['mes'] : $mesActual ?>" class="btn btn-primary">
                    <i class="bi bi-file-earmark-pdf"></i> Descargar Reporte PDF
                </a>
            </div>
        </form>

        <?php if (count($pagos) === 0): ?>
            <div class="alert alert-info">No se han registrado pagos aún.</div>
        <?php else: ?>
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Hotel</th>
                        <th>Habitación</th>
                        <th>Método</th>
                        <th>Monto</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $tipo_cambio = 6.96;
                    $mesFiltro = isset($_GET['mes']) ? (int)$_GET['mes'] : $mesActual;

                    $pagosFiltrados = array_filter($pagos, function($pago) use ($mesFiltro) {
                        return (int)date('n', strtotime($pago['fecha'])) === $mesFiltro;
                    });

                    foreach ($pagosFiltrados as $pago):
                        $esFisicoPendiente = $pago['metodo_pago'] === 'Pago físico' && $pago['estado'] === 'pendiente';
                    ?>
                        <tr class="<?= $pago['estado'] === 'pagado' ? 'pagado' : 'pendiente'; ?>">
                            <td><?= htmlspecialchars($pago['nombre_hotel']) ?></td>
                            <td><?= htmlspecialchars($pago['numero_habitacion']) ?></td>
                            <td><?= htmlspecialchars($pago['metodo_pago']) ?></td>
                            <td>
                                $<?= number_format($pago['monto_total'], 2) ?>
                                <span class="text-muted ms-2">
                                    <i class="bi bi-currency-exchange"></i> Bs <?= number_format($pago['monto_total'] * $tipo_cambio, 2) ?>
                                </span>
                            </td>
                            <td><?= date("d/m/Y H:i", strtotime($pago['fecha'])) ?></td>
                            <td>
                                <span class="badge bg-<?= $pago['estado'] === 'pagado' ? 'success' : 'warning' ?>">
                                    <?= ucfirst($pago['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($pago['estado'] === 'pendiente'): ?>
                                    <form style="display:inline" method="POST" action="../../controllers/pagosAdmin.php">
                                        <input type="hidden" name="id_pago" value="<?= $pago['id_pago'] ?>">
                                        <button type="submit" name="marcar_pagado" class="btn btn-link p-0" title="Marcar como pagado">
                                            <i class="bi bi-check-circle text-success fs-5"></i>
                                        </button>
                                    </form>
                                <?php endif; ?>

                                <?php if ($pago['metodo_pago'] === 'Pago físico'): ?>
                                    <a href="#" data-bs-toggle="modal" data-bs-target="#modalVerPago<?= $pago['id_pago'] ?>" title="Ver código de pago">
                                        <i class="bi bi-eye text-info fs-5 ms-2"></i>
                                    </a>

                                    <!-- Modal -->
                                    <div class="modal fade" id="modalVerPago<?= $pago['id_pago'] ?>" tabindex="-1" aria-labelledby="modalVerPagoLabel<?= $pago['id_pago'] ?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalVerPagoLabel<?= $pago['id_pago'] ?>">Detalle del Pago Físico</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Código de Pago Físico:</strong></p>
                                                    <h4 class="text-primary text-center"><?= htmlspecialchars($pago['codigo_pago_fisico']) ?></h4>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($pagosFiltrados) === 0): ?>
                        <tr><td colspan="7" class="text-center">No se encontraron pagos para este mes.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
