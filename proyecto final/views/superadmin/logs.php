<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 3) {
    header("Location: ../../auth/login.php");
    exit();
}

require_once __DIR__ . '/../../controllers/controllersuperadmin/controllerlogs.php';
require_once __DIR__ . '/../../views/partials/superadminnav.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Logs del Sistema - SuperAdmin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Importar tipografía Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-primary: #F2CF1D;
            --color-secondary: #F28C0F;
            --color-accent: #D96F32;
            --color-dark: #8C2703;
            --color-darker: #591902;
            --color-light: #FFF8E7;
            --color-success: #198754;
            --color-warning: #ffc107;
            --color-danger: #dc3545;
            --color-info: #0dcaf0;
            --transition-speed: 0.3s;
        }

        body {
            background: linear-gradient(135deg, #FFF8E7 0%, #F8F0E3 100%);
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
            color: var(--color-darker);
        }

        .logs-container {
            padding: 30px 20px;
            max-width: 1800px;
            margin: 0 auto;
        }

        .header-section {
            background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 100%);
            border-radius: 20px;
            padding: 25px 30px;
            margin-bottom: 30px;
            color: var(--color-light);
            box-shadow: 0 10px 30px rgba(89, 25, 2, 0.2);
        }

        .header-section h1 {
            font-weight: 700;
            margin-bottom: 5px;
            font-size: 2.2rem;
        }

        .header-section p {
            opacity: 0.9;
            font-weight: 300;
            font-size: 1.1rem;
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(89, 25, 2, 0.08);
            border: 1px solid rgba(242, 207, 29, 0.1);
            transition: all var(--transition-speed) ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(89, 25, 2, 0.15);
        }

        .stat-icon {
            font-size: 2.5rem;
            color: var(--color-primary);
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--color-darker), var(--color-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: var(--color-dark);
            font-weight: 500;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Estilos para la tabla */
        .table-container {
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(89, 25, 2, 0.12);
            margin-top: 20px;
            border: 1px solid rgba(242, 207, 29, 0.1);
        }

        .table-header {
            background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 100%);
            color: var(--color-light);
            padding: 20px 25px;
        }

        .table-header h3 {
            margin: 0;
            font-weight: 600;
            font-size: 1.3rem;
        }

        .table {
            margin-bottom: 0;
            font-size: 0.95rem;
        }

        .table thead th {
            background: linear-gradient(135deg, var(--color-light), #FFF8E7);
            color: var(--color-darker);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 18px 15px;
            border-bottom: 3px solid var(--color-primary);
            font-size: 0.9rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table tbody tr {
            transition: all var(--transition-speed) ease;
            border-bottom: 1px solid rgba(242, 207, 29, 0.1);
        }

        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(242, 207, 29, 0.05), rgba(242, 140, 15, 0.05));
            transform: translateX(5px);
        }

        .table td {
            padding: 16px 15px;
            vertical-align: middle;
            color: var(--color-darker);
        }

        /* Colores para las acciones */
        .accion-crear {
            background: linear-gradient(135deg, rgba(25, 135, 84, 0.1), rgba(25, 135, 84, 0.05)) !important;
            border-left: 4px solid var(--color-success);
        }

        .accion-editar {
            background: linear-gradient(135deg, rgba(255, 193, 7, 0.1), rgba(255, 193, 7, 0.05)) !important;
            border-left: 4px solid var(--color-warning);
        }

        .accion-eliminar {
            background: linear-gradient(135deg, rgba(220, 53, 69, 0.1), rgba(220, 53, 69, 0.05)) !important;
            border-left: 4px solid var(--color-danger);
        }

        .accion-activar {
            background: linear-gradient(135deg, rgba(13, 202, 240, 0.1), rgba(13, 202, 240, 0.05)) !important;
            border-left: 4px solid var(--color-info);
        }

        .accion-desactivar {
            background: linear-gradient(135deg, rgba(108, 117, 125, 0.1), rgba(108, 117, 125, 0.05)) !important;
            border-left: 4px solid #6c757d;
        }

        /* Badges para acciones */
        .badge-crear {
            background: linear-gradient(135deg, var(--color-success), #157347);
            color: white;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .badge-editar {
            background: linear-gradient(135deg, var(--color-warning), #ffc107);
            color: #212529;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .badge-eliminar {
            background: linear-gradient(135deg, var(--color-danger), #bb2d3b);
            color: white;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .badge-activar {
            background: linear-gradient(135deg, var(--color-info), #0dcaf0);
            color: white;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        .badge-desactivar {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            color: white;
            font-weight: 600;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
        }

        /* Detalle con scroll */
        .detalle-cell {
            max-width: 300px;
            max-height: 100px;
            overflow-y: auto;
            padding: 10px !important;
            background: rgba(242, 207, 29, 0.05);
            border-radius: 8px;
            font-size: 0.9rem;
            line-height: 1.4;
        }

        /* Badge para usuario */
        .badge-usuario {
            background: linear-gradient(135deg, var(--color-accent), var(--color-dark));
            color: white;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        /* Badge para fecha */
        .badge-fecha {
            background: linear-gradient(135deg, var(--color-light), #FFF8E7);
            color: var(--color-darker);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            border: 1px solid rgba(242, 207, 29, 0.3);
        }

        /* Filtros */
        .filters-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(89, 25, 2, 0.08);
            border: 1px solid rgba(242, 207, 29, 0.1);
        }

        .filter-btn {
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            color: var(--color-darker);
            border: none;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 25px;
            transition: all var(--transition-speed) ease;
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(242, 207, 29, 0.3);
        }

        /* Estado vacío */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: var(--color-accent);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 1.1rem;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .logs-container {
                padding: 15px;
            }
            
            .header-section {
                padding: 20px;
            }
            
            .header-section h1 {
                font-size: 1.8rem;
            }
            
            .table-responsive {
                margin: 0 -15px;
                padding: 0 15px;
            }
            
            .detalle-cell {
                max-width: 200px;
            }
            
            .stat-number {
                font-size: 1.8rem;
            }
        }

        /* Scroll personalizado */
        .detalle-cell::-webkit-scrollbar {
            width: 6px;
        }

        .detalle-cell::-webkit-scrollbar-track {
            background: rgba(242, 207, 29, 0.1);
            border-radius: 10px;
        }

        .detalle-cell::-webkit-scrollbar-thumb {
            background: var(--color-primary);
            border-radius: 10px;
        }

        .pagination .page-link {
    color: var(--color-darker);
    border-radius: 10px;
    margin: 0 4px;
    border: 1px solid rgba(242, 207, 29, 0.3);
}

.pagination .page-item.active .page-link {
    background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
    border: none;
    color: var(--color-darker);
    font-weight: 600;
}

.pagination .page-link:hover {
    background: var(--color-light);
}
    </style>
</head>
<body>
<div class="logs-container">
    <!-- Header -->
    <div class="header-section">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1><i class="bi bi-journal-text me-3"></i>Logs del Sistema</h1>
                <p>Registro completo de todas las actividades en el sistema HotelHub</p>
            </div>
            <div class="col-md-4 text-end">
                <div class="badge-fecha">
                    <i class="bi bi-calendar-check me-2"></i>
                    <?= date('d/m/Y H:i'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="filters-section">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filtrar Logs</h5>
            </div>
            <div class="col-md-6 text-end">
                <button class="btn filter-btn me-2">
                    <i class="bi bi-filter me-1"></i> Aplicar Filtros
                </button>
                <button class="btn" style="background: var(--color-light); color: var(--color-darker); border: 1px solid rgba(242, 207, 29, 0.3); padding: 10px 20px; border-radius: 25px;">
                    <i class="bi bi-arrow-clockwise me-1"></i> Limpiar
                </button>
            </div>
        </div>
    </div>
    <form method="GET" action="exportar_logs_pdf.php" class="row g-2 align-items-end">
    <div class="col-md-4">
        <label class="form-label">Desde:</label>
        <input type="date" name="fecha_inicio" class="form-control" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Hasta:</label>
        <input type="date" name="fecha_fin" class="form-control" required>
    </div>

    <div class="col-md-4 text-end">
        <button type="submit" class="btn filter-btn">
            <i class="bi bi-file-earmark-pdf"></i> Exportar PDF
        </button>
    </div>
</form>

    <!-- Estadísticas rápidas -->
    <div class="row mb-4">
        <div class="col-md-3 col-6">
            <div class="stats-card">
                <div class="text-center">
                    <div class="stat-icon">
                        <i class="bi bi-journal"></i>
                    </div>
                    <div class="stat-number"><?= count($logs); ?></div>
                    <div class="stat-label">Total de Logs</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stats-card">
                <div class="text-center">
                    <div class="stat-icon">
                        <i class="bi bi-plus-circle"></i>
                    </div>
                    <div class="stat-number">
                        <?= count(array_filter($logs, function($log) { return strtolower($log['accion']) == 'crear'; })); ?>
                    </div>
                    <div class="stat-label">Creaciones</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stats-card">
                <div class="text-center">
                    <div class="stat-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <div class="stat-number">
                        <?= count(array_filter($logs, function($log) { return strtolower($log['accion']) == 'editar'; })); ?>
                    </div>
                    <div class="stat-label">Ediciones</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="stats-card">
                <div class="text-center">
                    <div class="stat-icon">
                        <i class="bi bi-trash"></i>
                    </div>
                    <div class="stat-number">
                        <?= count(array_filter($logs, function($log) { return strtolower($log['accion']) == 'eliminar'; })); ?>
                    </div>
                    <div class="stat-label">Eliminaciones</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de logs -->
    <div class="table-container">
        <div class="table-header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3><i class="bi bi-table me-2"></i>Registros de Actividad</h3>
                </div>
                <div class="col-md-4 text-end">
                    <small class="opacity-75">Mostrando <?= count($logs); ?> registros</small>
                </div>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th width="120">Usuario</th>
                        <th width="120">Tabla</th>
                        <th width="80">ID</th>
                        <th width="100">Acción</th>
                        <th width="250">Detalle</th>
                        <th width="120">Fecha</th>
                        <th width="100">IP</th>
                        <th width="150">Navegador</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $log): ?>
                        <?php
                            $claseAccion = '';
                            $badgeClass = '';
                            $badgeText = '';
                            
                            switch (strtolower($log['accion'])) {
                                case 'crear':
                                    $claseAccion = 'accion-crear';
                                    $badgeClass = 'badge-crear';
                                    $badgeText = 'Crear';
                                    break;
                                case 'editar':
                                    $claseAccion = 'accion-editar';
                                    $badgeClass = 'badge-editar';
                                    $badgeText = 'Editar';
                                    break;
                                case 'eliminar':
                                    $claseAccion = 'accion-eliminar';
                                    $badgeClass = 'badge-eliminar';
                                    $badgeText = 'Eliminar';
                                    break;
                                case 'activar':
                                    $claseAccion = 'accion-activar';
                                    $badgeClass = 'badge-activar';
                                    $badgeText = 'Activar';
                                    break;
                                case 'desactivar':
                                    $claseAccion = 'accion-desactivar';
                                    $badgeClass = 'badge-desactivar';
                                    $badgeText = 'Desactivar';
                                    break;
                                default:
                                    $claseAccion = '';
                                    $badgeClass = 'badge-crear';
                                    $badgeText = htmlspecialchars($log['accion']);
                                    break;
                            }
                        ?>
                        <tr class="<?php echo $claseAccion; ?>">
                            <td>
                                <span class="badge-fecha"><?php echo $log['id_log']; ?></span>
                            </td>
                            <td>
                                <span class="badge-usuario">
                                    <i class="bi bi-person-fill me-1"></i>
                                    <?php echo htmlspecialchars($log['nombre_usuario']); ?>
                                </span>
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($log['tabla_afectada']); ?></strong>
                            </td>
                            <td>
                                <span class="badge-fecha"><?php echo $log['id_registro_afectado']; ?></span>
                            </td>
                            <td>
                                <span class="<?php echo $badgeClass; ?>">
                                    <?php echo $badgeText; ?>
                                </span>
                            </td>
                            <td class="detalle-cell"><?php echo htmlspecialchars($log['detalle']); ?></td>
                            <td>
                                <span class="badge-fecha">
                                    <i class="bi bi-clock me-1"></i>
                                    <?php echo date('H:i', strtotime($log['fecha'])); ?>
                                    <br>
                                    <small><?php echo date('d/m/Y', strtotime($log['fecha'])); ?></small>
                                </span>
                            </td>
                            <td>
                                <code><?php echo $log['ip_usuario']; ?></code>
                            </td>
                            <td>
                                <small><?php echo htmlspecialchars($log['navegador_usuario']); ?></small>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <p class="mb-0">No hay registros de logs disponibles.</p>
                                <p class="text-muted mt-2">Los logs aparecerán aquí cuando haya actividad en el sistema.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Paginación -->
<?php if ($total_paginas > 1): ?>
<div class="d-flex justify-content-center mt-4">
    <nav>
        <ul class="pagination">

            <!-- Botón Anterior -->
            <li class="page-item <?= ($pagina_actual <= 1) ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $pagina_actual - 1 ?>">
                    <i class="bi bi-chevron-left"></i>
                </a>
            </li>

            <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                <li class="page-item <?= ($pagina_actual == $i) ? 'active' : '' ?>">
                    <a class="page-link" href="?pagina=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
            <?php endfor; ?>

            <!-- Botón Siguiente -->
            <li class="page-item <?= ($pagina_actual >= $total_paginas) ? 'disabled' : '' ?>">
                <a class="page-link" href="?pagina=<?= $pagina_actual + 1 ?>">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </li>

        </ul>
    </nav>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Script para manejar filtros (puedes expandir esto según tus necesidades)
    document.addEventListener('DOMContentLoaded', function() {
        // Ejemplo de filtro por acción
        const filterButtons = document.querySelectorAll('.filter-btn');
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Aquí puedes implementar la lógica de filtrado
                alert('Funcionalidad de filtros en desarrollo');
            });
        });

        // Mejorar la visualización de detalles largos
        const detailCells = document.querySelectorAll('.detalle-cell');
        detailCells.forEach(cell => {
            if (cell.scrollHeight > cell.clientHeight) {
                cell.title = cell.textContent;
            }
        });
    });
</script>
</body>
</html>