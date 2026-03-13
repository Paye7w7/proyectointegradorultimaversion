<?php require_once '../../controllers/comentario.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Mis Comentarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        .star { color: gold; font-size: 1.2rem; }
        .star-empty { color: #ccc; }
        .comentario-desactivado {
            background-color: #f8f9fa !important;
            color: #6c757d !important;
        }
        .edit-form {
            border: 1px solid #ced4da;
            padding: 15px;
            margin-top: 10px;
            border-radius: 5px;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
<?php include '../partials/navbar.php'; ?>

<div class="container mt-5">
    <h2>Mis Comentarios</h2>

    <?php if (count($comentarios) === 0): ?>
        <div class="alert alert-info">No has realizado ningún comentario aún.</div>
    <?php else: ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Hotel</th>
                    <th>Comentario</th>
                    <th>Calificación</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($comentarios as $com):
                    $claseFila = $com['activo'] == 0 ? 'comentario-desactivado' : '';
                    $uniqueId = $com['id_comentario'];
                ?>
                    <tr class="<?php echo $claseFila; ?>">
                        <td><?php echo htmlspecialchars($com['nombre_hotel']); ?></td>
                        <td>
                            <div class="comentario-text" id="comentario-text-<?php echo $uniqueId; ?>">
                                <?php echo nl2br(htmlspecialchars($com['comentario'])); ?>
                            </div>
                            <!-- Formulario de edición oculto -->
                            <form action="../../controllers/comentario.php" method="POST" class="edit-form" id="edit-form-<?php echo $uniqueId; ?>" style="display:none;">
                                <input type="hidden" name="id_comentario" value="<?php echo $uniqueId; ?>">
                                <textarea name="comentario" class="form-control mb-2" required><?php echo htmlspecialchars($com['comentario']); ?></textarea>

                                <label for="calificacion_<?php echo $uniqueId; ?>">Calificación:</label>
                                <select id="calificacion_<?php echo $uniqueId; ?>" name="calificacion" class="form-select mb-2" required>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?php echo $i; ?>" <?php echo ($i == $com['calificacion']) ? 'selected' : ''; ?>>
                                            <?php echo $i; ?> estrella<?php echo ($i > 1) ? 's' : ''; ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                                
                                <button type="submit" name="editar" class="btn btn-success btn-sm">Guardar</button>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="toggleEditForm(<?php echo $uniqueId; ?>)">Cancelar</button>
                            </form>
                        </td>
                        <td>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?php echo $i > $com['calificacion'] ? 'star-empty' : ''; ?>">&#9733;</span>
                            <?php endfor; ?>
                        </td>
                        <td><?php echo date("d/m/Y H:i", strtotime($com['fecha'])); ?></td>
                        <td><?php echo $com['activo'] == 1 ? 'Activo' : 'Desactivado'; ?></td>
                        <td class="d-flex flex-wrap gap-1 align-items-center">
                            <?php if ($com['activo'] == 1): ?>
                                <button class="btn btn-sm btn-warning" onclick="toggleEditForm(<?php echo $uniqueId; ?>)">Editar</button>
                                <a href="../../controllers/comentario.php?desactivar=<?php echo $uniqueId; ?>" class="btn btn-sm btn-secondary">Desactivar</a>
                            <?php else: ?>
                                <a href="../../controllers/comentario.php?activar=<?php echo $uniqueId; ?>" class="btn btn-sm btn-success">Activar</a>
                                <button class="btn btn-sm btn-warning" disabled>Editar</button>
                            <?php endif; ?>

                            <a href="../../controllers/comentario.php?eliminar=<?php echo $uniqueId; ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('¿Seguro que deseas eliminar este comentario?');">
                               Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<script>
    function toggleEditForm(id) {
        const form = document.getElementById('edit-form-' + id);
        const text = document.getElementById('comentario-text-' + id);
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
            text.style.display = 'none';
        } else {
            form.style.display = 'none';
            text.style.display = 'block';
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
