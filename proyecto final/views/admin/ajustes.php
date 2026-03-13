<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 1) {
    header("Location: ../auth/login.php");
    exit();
}

$usuario = $_SESSION['usuario'];

include_once '../../controllers/ajustesController.php';

$hotel = obtenerDatosHotel($usuario['id_usuario']);
$servicios = obtenerServiciosDisponibles();
$tiposHotel = obtenerTiposHotelesDisponibles();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $comunidad = $_POST['comunidad'];
    $info = $_POST['informacion'];
    $tipo = $_POST['id_tipo_hotel'];
    $id_hotel = $_POST['id_hotel'];
    $serviciosSeleccionados = $_POST['servicios'] ?? [];

    // Subida de imagen
    $imagen = $hotel['imagen'];
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombreImagen = uniqid() . '_' . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], '../../img/hoteles/' . $nombreImagen);
        $imagen = $nombreImagen;
    }

    actualizarHotel([
        'nombre' => $nombre,
        'comunidad' => $comunidad,
        'informacion' => $info,
        'id_tipo_hotel' => $tipo,
        'id_hotel' => $id_hotel,
        'servicios' => $serviciosSeleccionados
    ], $imagen);

    header("Location: ajustes.php?actualizado=1");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ajustes del Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include '../partials/navbaradmin.php'; ?>
<div class="container mt-5">
    <h2 class="mb-4">Editar información de mi hotel</h2>
    <?php if (isset($_GET['actualizado'])): ?>
        <div class="alert alert-success">¡Hotel actualizado correctamente!</div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_hotel" value="<?= $hotel['id_hotel'] ?>">

        <div class="mb-3">
            <label class="form-label">Nombre del Hotel</label>
            <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($hotel['nombre']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Comunidad</label>
            <input type="text" name="comunidad" class="form-control" value="<?= htmlspecialchars($hotel['comunidad']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo de Hotel</label>
            <select name="id_tipo_hotel" class="form-select" required>
                <?php foreach ($tiposHotel as $tipo): ?>
                    <option value="<?= $tipo['id_tipo_hotel'] ?>" <?= ($hotel['id_tipo_hotel'] == $tipo['id_tipo_hotel']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($tipo['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Imagen del Hotel</label>
            <?php if (!empty($hotel['imagen'])): ?>
                <div><img src="../../img/hoteles/<?= $hotel['imagen'] ?>" alt="Hotel" width="150"></div>
            <?php endif; ?>
            <input type="file" name="imagen" class="form-control mt-2">
        </div>

        <div class="mb-3">
            <label class="form-label">Servicios disponibles</label><br>
            <?php foreach ($servicios as $servicio): ?>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="servicios[]" value="<?= $servicio['id_servicio'] ?>" <?= in_array($servicio['id_servicio'], $hotel['servicios']) ? 'checked' : '' ?>>
                    <label class="form-check-label"><?= htmlspecialchars($servicio['nombre']) ?></label>
                </div>
            <?php endforeach; ?>
            <div class="mt-2">
                <input type="text" id="nuevoServicio" placeholder="Nuevo servicio" class="form-control d-inline w-auto">
                <button type="button" class="btn btn-outline-success btn-sm" onclick="agregarServicio()">Añadir servicio</button>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Información del hotel</label>
            <textarea name="informacion" class="form-control" rows="5" required><?= htmlspecialchars($hotel['informacion']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Guardar cambios</button>
    </form>
</div>

<script>
function agregarServicio() {
    const nuevo = document.getElementById('nuevoServicio').value.trim();
    if (!nuevo) return;

    fetch('../../controllers/agregarServicio.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({nombre: nuevo})
    })
    .then(response => response.json())
    .then(data => {
        if (data.exito) {
            const div = document.createElement('div');
            div.className = 'form-check form-check-inline';
            div.innerHTML = `<input class="form-check-input" type="checkbox" name="servicios[]" value="${data.id}" checked>
                             <label class="form-check-label">${nuevo}</label>`;
            document.querySelector('.mb-3').appendChild(div);
            document.getElementById('nuevoServicio').value = '';
        } else {
            alert('No se pudo añadir el servicio.');
        }
    });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>