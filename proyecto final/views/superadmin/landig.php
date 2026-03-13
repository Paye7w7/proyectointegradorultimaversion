<?php
session_start();

// Seguridad: solo superadmin
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 3) {
    header("Location: ../../index.php");
    exit();
}

// Incluir conexión mysqli
require_once __DIR__ . '/../../config/conexion.php';
$conn = obtenerConexion();

// Inicializar variables
$total_hoteles = $total_admins = $total_huespedes = $total_superadmins = 0;
$hoteles_por_comunidad = $usuarios_por_rol = $ultimos_hoteles = [];

try {
    // Totales
    $result = $conn->query("SELECT COUNT(*) as total FROM hoteles WHERE activo = 1");
    $total_hoteles = $result && $result->num_rows > 0 ? $result->fetch_assoc()['total'] : 0;

    $result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE id_rol = 1");
    $total_admins = $result && $result->num_rows > 0 ? $result->fetch_assoc()['total'] : 0;

    $result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE id_rol = 2");
    $total_huespedes = $result && $result->num_rows > 0 ? $result->fetch_assoc()['total'] : 0;

    $result = $conn->query("SELECT COUNT(*) as total FROM usuarios WHERE id_rol = 3");
    $total_superadmins = $result && $result->num_rows > 0 ? $result->fetch_assoc()['total'] : 0;

    // Hoteles por comunidad
    $result = $conn->query("
        SELECT comunidad, COUNT(*) as cantidad 
        FROM hoteles 
        WHERE activo = 1 AND comunidad IS NOT NULL AND comunidad != ''
        GROUP BY comunidad 
        ORDER BY cantidad DESC 
        LIMIT 10
    ");
    $hoteles_por_comunidad = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

    // Usuarios por rol
    $result = $conn->query("
        SELECT r.nombre as rol, COUNT(u.id_usuario) as cantidad 
        FROM usuarios u 
        JOIN roles r ON u.id_rol = r.id_rol 
        GROUP BY u.id_rol, r.nombre
    ");
    $usuarios_por_rol = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

    // Últimos 5 hoteles creados
    $result = $conn->query("
        SELECT h.nombre, h.comunidad, u.nombre as admin, h.fecha_creacion 
        FROM hoteles h 
        JOIN usuarios u ON h.id_usuario = u.id_usuario 
        WHERE h.activo = 1 
        ORDER BY h.fecha_creacion DESC 
        LIMIT 5
    ");
    $ultimos_hoteles = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

} catch (Exception $e) {
    error_log("Error en dashboard: " . $e->getMessage());
    $total_hoteles = $total_admins = $total_huespedes = $total_superadmins = 0;
    $hoteles_por_comunidad = $usuarios_por_rol = $ultimos_hoteles = [];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuperAdmin - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Importar tipografía Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --color-primary: #F2CF1D;
            --color-secondary: #F28C0F;
            --color-accent: #D96F32;
            --color-dark: #8C2703;
            --color-darker: #591902;
            --color-light: #FFF8E7;
            --transition-speed: 0.3s;
        }

        body {
            background: linear-gradient(135deg, #FFF8E7 0%, #F8F0E3 100%);
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
            color: var(--color-darker);
        }

        .dashboard-container {
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .welcome-section {
            background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 100%);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            color: var(--color-light);
            box-shadow: 0 10px 30px rgba(89, 25, 2, 0.2);
        }

        .welcome-section h2 {
            font-weight: 700;
            margin-bottom: 5px;
        }

        .welcome-section p {
            opacity: 0.9;
            font-weight: 300;
        }

        .stat-card {
            background: white;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(89, 25, 2, 0.08);
            transition: all var(--transition-speed) ease;
            border: 1px solid rgba(242, 207, 29, 0.1);
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(89, 25, 2, 0.15);
            border-color: rgba(242, 207, 29, 0.3);
        }

        .stat-icon {
            font-size: 2.8rem;
            color: var(--color-primary);
            margin-bottom: 15px;
            background: linear-gradient(135deg, var(--color-light), #FFF8E7);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 10px 0;
            background: linear-gradient(135deg, var(--color-darker), var(--color-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: var(--color-dark);
            font-weight: 500;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(89, 25, 2, 0.08);
            transition: transform var(--transition-speed) ease;
            background: white;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(89, 25, 2, 0.12);
        }

        .card-header {
            background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 100%);
            color: var(--color-light);
            border-radius: 18px 18px 0 0 !important;
            padding: 20px;
            font-weight: 600;
            font-size: 1.1rem;
            border: none;
        }

        .chart-container {
            position: relative;
            height: 320px;
            padding: 15px;
        }

        .table-container {
            border-radius: 15px;
            overflow: hidden;
            border: 1px solid rgba(242, 207, 29, 0.1);
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background: linear-gradient(135deg, var(--color-light), #FFF8E7);
            color: var(--color-darker);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 15px;
            border-bottom: 2px solid var(--color-primary);
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            border-color: rgba(242, 207, 29, 0.1);
        }

        .table tbody tr {
            transition: all var(--transition-speed) ease;
        }

        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(242, 207, 29, 0.05), rgba(242, 140, 15, 0.05));
            transform: translateX(5px);
        }

        .badge-comunidad {
            background: linear-gradient(135deg, var(--color-accent), var(--color-dark));
            color: white;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .date-badge {
            background: linear-gradient(135deg, var(--color-light), #FFF8E7);
            color: var(--color-darker);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            border: 1px solid rgba(242, 207, 29, 0.3);
        }

        .empty-state {
            padding: 50px 20px;
            text-align: center;
            color: var(--color-accent);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-container {
                padding: 10px;
            }
            
            .welcome-section {
                padding: 20px;
                margin-bottom: 20px;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .stat-icon {
                font-size: 2rem;
                width: 50px;
                height: 50px;
            }
            
            .chart-container {
                height: 250px;
            }
        }
    </style>
</head>
<body>
    <?php include dirname(__DIR__) . '/partials/superadminnav.php'; ?>

    <div class="dashboard-container">
        <!-- Sección de bienvenida -->
        <div class="welcome-section">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2>¡Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre']); ?>!</h2>
                    <p>Panel de control del sistema HotelHub - SuperAdmin</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="date-badge d-inline-block">
                        <i class="bi bi-calendar-check me-2"></i>
                        <?= date('d/m/Y'); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjetas de estadísticas -->
        <div class="row g-4 mb-5">
            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="text-center">
                        <div class="stat-icon mx-auto">
                            <i class="bi bi-building"></i>
                        </div>
                        <div class="stat-number"><?= $total_hoteles ?></div>
                        <div class="stat-label">Hoteles Activos</div>
                        <small class="text-muted mt-2 d-block">Total en el sistema</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="text-center">
                        <div class="stat-icon mx-auto">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <div class="stat-number"><?= $total_admins ?></div>
                        <div class="stat-label">Administradores</div>
                        <small class="text-muted mt-2 d-block">Gestores de hoteles</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="text-center">
                        <div class="stat-icon mx-auto">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-number"><?= $total_huespedes ?></div>
                        <div class="stat-label">Huéspedes</div>
                        <small class="text-muted mt-2 d-block">Usuarios registrados</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="stat-card">
                    <div class="text-center">
                        <div class="stat-icon mx-auto">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <div class="stat-number"><?= $total_superadmins ?></div>
                        <div class="stat-label">SuperAdmins</div>
                        <small class="text-muted mt-2 d-block">Administradores del sistema</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráficos -->
        <div class="row g-4 mb-5">
            <!-- Gráfico de Hoteles por Comunidad -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <i class="bi bi-pie-chart me-2"></i>
                        Hoteles por Comunidad Autónoma
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="chartComunidades"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráfico de Usuarios por Rol -->
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <i class="bi bi-pie-chart-fill me-2"></i>
                        Distribución de Usuarios
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="chartRoles"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Últimos Hoteles -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <div>
                            <i class="bi bi-clock-history me-2"></i>
                            Últimos Hoteles Creados
                        </div>
                        <small class="text-light opacity-75">Últimos 5 registros</small>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-container">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th width="30%">Hotel</th>
                                        <th width="25%">Comunidad</th>
                                        <th width="25%">Administrador</th>
                                        <th width="20%">Fecha de Creación</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($ultimos_hoteles) > 0): ?>
                                        <?php foreach ($ultimos_hoteles as $hotel): ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-building me-3" style="color: var(--color-primary);"></i>
                                                        <strong><?= htmlspecialchars($hotel['nombre']) ?></strong>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge-comunidad"><?= htmlspecialchars($hotel['comunidad']) ?></span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <i class="bi bi-person-circle me-2" style="color: var(--color-accent);"></i>
                                                        <?= htmlspecialchars($hotel['admin']) ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="date-badge">
                                                        <i class="bi bi-calendar-event me-1"></i>
                                                        <?= date('d/m/Y', strtotime($hotel['fecha_creacion'])) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4">
                                                <div class="empty-state">
                                                    <i class="bi bi-inbox"></i>
                                                    <p class="mb-0">No hay hoteles registrados aún.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Gráfico de Comunidades (Barras)
        const ctxComunidades = document.getElementById('chartComunidades').getContext('2d');
        new Chart(ctxComunidades, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($hoteles_por_comunidad, 'comunidad')) ?: '[]' ?>,
                datasets: [{
                    label: 'Número de Hoteles',
                    data: <?= json_encode(array_column($hoteles_por_comunidad, 'cantidad')) ?: '[]' ?>,
                    backgroundColor: [
                        '#F2CF1D',
                        '#F28C0F',
                        '#D96F32',
                        '#8C2703',
                        '#591902',
                        '#F2CF1D',
                        '#F28C0F',
                        '#D96F32',
                        '#8C2703',
                        '#591902'
                    ],
                    borderColor: '#FFF8E7',
                    borderWidth: 2,
                    borderRadius: 10,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { 
                        backgroundColor: 'rgba(89, 25, 2, 0.9)',
                        titleColor: '#FFF8E7',
                        bodyColor: '#FFF8E7',
                        borderColor: '#F2CF1D',
                        borderWidth: 1,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        ticks: { 
                            stepSize: 1, 
                            font: { 
                                family: 'Montserrat',
                                size: 12 
                            },
                            color: '#591902'
                        },
                        grid: { 
                            color: 'rgba(89, 25, 2, 0.05)',
                            drawBorder: false
                        }
                    },
                    x: { 
                        grid: { display: false },
                        ticks: {
                            font: {
                                family: 'Montserrat',
                                size: 11
                            },
                            color: '#591902'
                        }
                    }
                }
            }
        });

        // Gráfico de Roles (Dona)
        const ctxRoles = document.getElementById('chartRoles').getContext('2d');
        new Chart(ctxRoles, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($usuarios_por_rol, 'rol')) ?: '[]' ?>,
                datasets: [{
                    data: <?= json_encode(array_column($usuarios_por_rol, 'cantidad')) ?: '[]' ?>,
                    backgroundColor: [
                        '#F2CF1D', // Administrador
                        '#F28C0F', // Huésped
                        '#591902'  // SuperAdmin
                    ],
                    borderWidth: 4,
                    borderColor: '#FFF8E7',
                    hoverOffset: 15,
                    hoverBorderWidth: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { 
                            padding: 20, 
                            font: { 
                                family: 'Montserrat',
                                size: 13,
                                weight: '500'
                            },
                            usePointStyle: true,
                            pointStyle: 'circle',
                            color: '#591902'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(89, 25, 2, 0.9)',
                        titleColor: '#FFF8E7',
                        bodyColor: '#FFF8E7',
                        borderColor: '#F2CF1D',
                        borderWidth: 1,
                        cornerRadius: 8
                    }
                },
                cutout: '65%'
            }
        });
    </script>

    <?php 
    // Cerrar conexión
    if (isset($conn)) {
        $conn->close();
    }
    ?>
</body>
</html>