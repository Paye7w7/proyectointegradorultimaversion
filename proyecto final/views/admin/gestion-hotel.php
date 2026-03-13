<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

include_once '../../controllers/gestionHotelController.php';

$jsonPath = '../../herramientas/json/pagos_reservas_hostal.json';
$datos = obtenerDatosPagosDesdeJSON($jsonPath);

$habitaciones = [
    1 => 'Simple',
    2 => 'Matrimonial',
    3 => 'Doble'
];

$pagosEstado = $datos['pagos_por_estado'];
$pagosMetodo = $datos['pagos_por_metodo'];
$totalPagos = $datos['total_pagos'];
$totalGanadoBs = $datos['total_ganado_bs'];
$habitacionPopular = $habitaciones[$datos['habitacion_mas_reservada']];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Panel de Administración - Sistema de Hoteles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
            background-color: #f8fafc;
        }
        .welcome-section {
            background-color: #f8f9fa;
            padding: 2rem;
            border-radius: 10px;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .marketing-msg {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-top: 1rem;
            box-shadow: 0 4px 20px rgb(37 99 235 / 0.4);
            font-size: 0.95rem;
            line-height: 1.4;
        }
        .card-summary {
            border-radius: 10px;
            box-shadow: 0 4px 12px rgb(0 0 0 / 0.05);
            padding: 0.8rem 1rem;
            text-align: center;
            transition: background-color 0.3s ease;
            cursor: default;
        }
        .card-summary:hover {
            background-color: #e2e8f0;
        }
        .card-summary h6 {
            color: #64748b;
            font-weight: 600;
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
        }
        .card-summary p {
            font-size: 1.6rem;
            font-weight: 700;
            margin: 0;
            color: #1e293b;
        }
        .chart-container {
            max-width: 320px;
            max-height: 320px;
            margin-left: auto;
            margin-right: auto;
        }
        canvas#pagosChart {
            max-width: 100%;
            height: 320px !important;
        }
        @media (max-width: 767.98px) {
            .welcome-section {
                margin-bottom: 2rem;
                height: auto;
            }
            .chart-container {
                max-width: 100%;
                height: 280px !important;
            }
        }
    </style>
</head>
<body>

<?php include '../partials/navbaradmin.php'; ?>

<div class="container mt-5">
    <div class="row g-4 align-items-center">

        <!-- Col izquierda: texto bienvenida + marketing -->
        <div class="col-md-7">
            <div class="welcome-section">
                <h1 class="mb-2">¡Hola, <?php echo htmlspecialchars($usuario['nombre']); ?>!</h1>
                <p class="lead mb-3">Panel de Administración del Sistema de Hoteles.</p>

                <div class="marketing-msg">
                    <h5><i class="bi bi-calendar-event-fill"></i> ¡Felicidades, <?php echo htmlspecialchars($usuario['nombre']); ?>!</h5>
                    <p class="mb-0">
                        Tuviste grandes resultados.<br />
                        Tu mes favorito es <strong>julio</strong>, donde se registraron <strong>1000 reservas</strong>.<br />
                        Sin embargo, también tuviste una pequeña pérdida.<br />
                        ¡Sigue así para mantener el crecimiento! 🚀
                    </p>
                </div>
            </div>
        </div>

        <!-- Col derecha: gráfico -->
        <div class="col-md-5">
            <div class="chart-container">
                <canvas id="pagosChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Resumen en cards pequeñas -->
    <div class="row g-3 mt-4 justify-content-center text-center">
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card-summary">
                <h6>Pagos Totales</h6>
                <p><?= $totalPagos ?></p>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card-summary">
                <h6>Ganancia Total (Bs)</h6>
                <p><?= number_format($totalGanadoBs, 2, '.', ',') ?></p>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card-summary">
                <h6>Habitación Más Reservada</h6>
                <p><?= $habitacionPopular ?></p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('pagosChart').getContext('2d');
const pagosChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Pagados', 'Pendientes'],
        datasets: [{
            label: 'Pagos por Estado',
            data: [<?= $pagosEstado['pagado'] ?>, <?= $pagosEstado['pendiente'] ?>],
            backgroundColor: ['#16a34a', '#ef4444'],
            hoverOffset: 20,
            borderRadius: 10,
            cutout: '70%'
        }]
    },
    options: {
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                }
            }
        },
        animation: {
            duration: 1200,
            easing: 'easeOutBounce'
        }
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
