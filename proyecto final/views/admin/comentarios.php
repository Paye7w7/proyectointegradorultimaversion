<?php
require_once '../../controllers/comentarioAdmin.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Comentarios Recibidos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .star {
            color: gold;
            font-size: 1.2rem;
        }
        .star-empty {
            color: #ccc;
        }
        .desactivado {
            background-color: #f8d7da !important;
        }
    </style>
</head>
<body>
<?php include '../partials/navbaradmin.php'; ?>

<div class="container mt-5">
    <h2>Comentarios Recibidos en tus Hoteles</h2>

    <?php if (count($comentarios) === 0): ?>
        <div class="alert alert-info">No se han registrado comentarios aún.</div>
    <?php else: ?>
        <table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>Hotel</th>
            <th>Comentario</th>
            <th>Calificación</th>
            <th>Fecha</th>
            <th>Usuario</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($comentarios as $com): ?>
            <tr class="<?php echo $com['activo'] == 0 ? 'desactivado' : ''; ?>">
                <td><?php echo htmlspecialchars($com['nombre_hotel']); ?></td>
                <td><?php echo nl2br(htmlspecialchars($com['comentario'])); ?></td>
                <td>
                    <?php
                    $cal = intval($com['calificacion']);
                    for ($i = 1; $i <= 5; $i++) {
                        echo $i <= $cal ? '<span class="star">&#9733;</span>' : '<span class="star star-empty">&#9733;</span>';
                    }
                    ?>
                </td>
                <td><?php echo date("d/m/Y H:i", strtotime($com['fecha'])); ?></td>
                <td><?php echo htmlspecialchars($com['nombre_usuario']); ?></td>
                <td>
                    <?php echo $com['activo'] ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-secondary">Desactivado</span>'; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
