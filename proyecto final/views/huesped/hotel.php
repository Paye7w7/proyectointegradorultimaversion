<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] != 2) {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id_hotel'])) {
    echo "Hotel no especificado.";
    exit();
}

require_once '../../config/conexion.php';
$conexion = obtenerConexion();

$id_hotel = intval($_GET['id_hotel']);

// Obtener datos del hotel
$sqlHotel = "SELECT * FROM hoteles WHERE id_hotel = ? AND activo = 1";
$stmtHotel = $conexion->prepare($sqlHotel);
$stmtHotel->bind_param("i", $id_hotel);
$stmtHotel->execute();
$hotel = $stmtHotel->get_result()->fetch_assoc();

// Coordenadas aproximadas por nombre del hotel
$coordenadasHoteles = [
    'Hostal Inti Wayra' => ['lat' => -16.037562, 'lng' => -69.147437],
    'Hotel Las Montañas' => ['lat' => -16.0180, 'lng' => -69.1808],
    'Hostal Inti Kachy' => ['lat' => -16.0190, 'lng' => -69.1810],
    'Hotel Kantuta' => ['lat' => -16.036687, 'lng' => -69.147437],
    'Hostal Las Loma' => ['lat' => -16.0400, 'lng' => -69.1700],
    'Hotel Illimani' => ['lat' => -16.0415, 'lng' => -69.1690],
    'Hostal Montaña del sol' => ['lat' => -16.0175, 'lng' => -69.1812],
    'Hotel Copitos' => ['lat' => -16.0315, 'lng' => -69.1745],
    'Hostal Puerta del Sol' => ['lat' => -16.0182, 'lng' => -69.1804],
    'Hotel La Posada' => ['lat' => -16.0185, 'lng' => -69.1806],
    'Hostal kantuta' => ['lat' => -16.036687, 'lng' => -69.147437],
    'Hostal Sol y Luna' => ['lat' => -16.0190, 'lng' => -69.1811],
    'Hostal Utasawa' => ['lat' => -16.0195, 'lng' => -69.1813]
];


// Coordenadas por defecto si el nombre no se encuentra
$lat = $coordenadasHoteles[$hotel['nombre']]['lat'] ?? -16.0180;
$lng = $coordenadasHoteles[$hotel['nombre']]['lng'] ?? -69.1800;


if (!$hotel) {
    echo "Hotel no encontrado.";
    exit();
}

// Obtener habitaciones del hotel
$sqlHabitaciones = "
    SELECT h.*, th.nombre AS tipo_nombre
    FROM habitaciones h
    INNER JOIN tipos_habitaciones th ON h.id_tipo_habitacion = th.id_tipo_habitacion
    WHERE h.id_hotel = ? AND h.activo = 1
";
$stmtHab = $conexion->prepare($sqlHabitaciones);
$stmtHab->bind_param("i", $id_hotel);
$stmtHab->execute();
$resultadoHabitaciones = $stmtHab->get_result();

// Obtener normas del hotel
$sqlNormas = "
    SELECT nh.descripcion 
    FROM normas_hoteles nh
    INNER JOIN hoteles_normashoteles hnh ON nh.id_normas_hoteles = hnh.id_normas_hoteles
    WHERE hnh.id_hotel = ? AND nh.activo = 1 AND hnh.activo = 1
";
$stmtNormas = $conexion->prepare($sqlNormas);
$stmtNormas->bind_param("i", $id_hotel);
$stmtNormas->execute();
$resultadoNormas = $stmtNormas->get_result();

// Obtener imágenes del hotel (galería)
$sqlGaleria = "
    SELECT g.imagen, g.descripcion, g.fecha_subido
    FROM galeria g
    INNER JOIN hoteles_galeria hg ON g.id_galeria = hg.id_galeria
    WHERE hg.id_hotel = ? AND g.activo = 1
";
$stmtGaleria = $conexion->prepare($sqlGaleria);
$stmtGaleria->bind_param("i", $id_hotel);
$stmtGaleria->execute();
$resultadoGaleria = $stmtGaleria->get_result();

// Obtener servicios del hotel con sus nombres y activos
$sqlServicios = "
    SELECT s.nombre
    FROM servicios s
    INNER JOIN hoteles_servicios hs ON s.id_servicio = hs.id_servicio
    WHERE hs.id_hotel = ? AND s.activo = 1
";
$stmtServicios = $conexion->prepare($sqlServicios);
$stmtServicios->bind_param("i", $id_hotel);
$stmtServicios->execute();
$resultadoServicios = $stmtServicios->get_result();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($hotel['nombre']); ?> - Detalles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

</head>

<body>
    <?php include '../partials/navbar.php'; ?>

    <div class="container mt-5">

        <?php if (isset($_GET['comentario']) && $_GET['comentario'] === 'ok'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Comentario enviado correctamente.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endif; ?>

        <h2><?php echo htmlspecialchars($hotel['nombre']); ?></h2>
        <?php if ($resultadoGaleria->num_rows > 0): ?>
            <div class="mt-4">
                <h5>Galería del hotel</h5>
                <div id="carruselGaleria" class="carousel slide rounded shadow-sm" data-bs-ride="carousel" data-bs-interval="2000" style="max-width: 700px; margin: auto;">
                    <div class="carousel-inner">
                        <?php
                        $primera = true;
                        while ($imagen = $resultadoGaleria->fetch_assoc()):
                        ?>
                            <div class="carousel-item <?php echo $primera ? 'active' : ''; ?>">
                                <img src="../../img/galeria/<?php echo htmlspecialchars($imagen['imagen']); ?>"
                                    class="d-block w-100 rounded imagen-clickeable"
                                    style="height: 300px; object-fit: cover; cursor: pointer;"
                                    alt="Imagen galería"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalImagenAmpliada"
                                    data-src="../../img/galeria/<?php echo htmlspecialchars($imagen['imagen']); ?>"
                                    data-descripcion="<?php echo htmlspecialchars($imagen['descripcion']); ?>"
                                    data-fecha="<?php echo date('d/m/Y H:i', strtotime($imagen['fecha_subido'])); ?>">
                                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded p-2">
                                    <?php if (!empty($imagen['descripcion'])): ?>
                                        <p class="mb-1"><?php echo htmlspecialchars($imagen['descripcion']); ?></p>
                                    <?php endif; ?>
                                    <small class="text-light">Subido el: <?php echo date('d/m/Y H:i', strtotime($imagen['fecha_subido'])); ?></small>
                                </div>
                            </div>
                        <?php
                            $primera = false;
                        endwhile;
                        ?>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carruselGaleria" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carruselGaleria" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Siguiente</span>
                    </button>
                </div>
            </div>
        <?php else: ?>
            <p class="text-muted">Este hotel aún no tiene imágenes en la galería.</p>
        <?php endif; ?>

        <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($hotel['comunidad']); ?></p>
        <h5 class="mt-3">Ubicación en el mapa</h5>
        <div id="map" style="height: 400px; border-radius: 8px;" class="shadow-sm mb-4"></div>

        <p><strong>Descripción:</strong> <?php echo nl2br(htmlspecialchars($hotel['informacion'])); ?></p>

        <?php if ($resultadoServicios->num_rows > 0): ?>
            <h5 class="mt-4">Servicios del hotel</h5>
            <div class="d-flex flex-wrap gap-3 mb-3">
                <?php while ($servicio = $resultadoServicios->fetch_assoc()): ?>
                    <div class="d-flex align-items-center gap-2 border rounded px-3 py-1 shadow-sm" style="min-width: 140px;">
                        <?php
                        // Aquí asignamos iconos según el nombre del servicio:
                        $icono = match (strtolower($servicio['nombre'])) {
                            'wifi', 'internet' => '<i class="bi bi-wifi" title="WiFi"></i>',
                            'estacionamiento', 'parking' => '<i class="bi bi-car-front" title="Estacionamiento"></i>',
                            'piscina' => '<i class="bi bi-water" title="Piscina"></i>',
                            'gimnasio' => '<i class="bi bi-bicycle" title="Gimnasio"></i>',
                            'restaurante' => '<i class="bi bi-basket" title="Restaurante"></i>',
                            'spa' => '<i class="bi bi-heart-pulse" title="Spa"></i>',
                            'aire acondicionado', 'ac' => '<i class="bi bi-snow" title="Aire Acondicionado"></i>',
                            'servicio a la habitación' => '<i class="bi bi-bell" title="Servicio a la habitación"></i>',
                            'bar' => '<i class="bi bi-cup-straw" title="Bar"></i>',
                            default => '<i class="bi bi-building" title="' . htmlspecialchars($servicio['nombre']) . '"></i>',
                        };
                        ?>
                        <span class="fs-4 text-primary"><?php echo $icono; ?></span>
                        <span><?php echo htmlspecialchars($servicio['nombre']); ?></span>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>


        <?php if ($resultadoNormas->num_rows > 0): ?>
            <h5 class="mt-4">Normas del hotel</h5>
            <ul>
                <?php while ($norma = $resultadoNormas->fetch_assoc()): ?>
                    <li><?php echo htmlspecialchars($norma['descripcion']); ?></li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p class="text-muted">Este hotel aún no tiene normas registradas.</p>
        <?php endif; ?>

        <h4 class="mt-4">Habitaciones disponibles</h4>
        <div class="list-group mb-4">
            <?php while ($habitacion = $resultadoHabitaciones->fetch_assoc()): ?>
                <button type="button"
                    class="list-group-item list-group-item-action habitacion-btn"
                    data-bs-toggle="modal"
                    data-bs-target="#modalHabitacion"
                    data-numero="<?php echo htmlspecialchars($habitacion['numero_habitacion']); ?>"
                    data-piso="<?php echo htmlspecialchars($habitacion['piso']); ?>"
                    data-precio="<?php echo number_format($habitacion['precio_noche'], 2); ?>"
                    data-estado="<?php echo ucfirst($habitacion['estado']); ?>"
                    data-capacidad="<?php echo htmlspecialchars($habitacion['capacidad_personas']); ?>"
                    data-tipo="<?php echo htmlspecialchars($habitacion['tipo_nombre']); ?>"
                    data-imagen="<?php echo !empty($habitacion['imagenes']) ? '../../img/habitaciones/' . htmlspecialchars($habitacion['imagenes']) : ''; ?>">
                    Habitación <?php echo htmlspecialchars($habitacion['numero_habitacion']); ?>
                </button>
            <?php endwhile; ?>
        </div>

        <!-- Modal habitación -->
        <div class="modal fade" id="modalHabitacion" tabindex="-1" aria-labelledby="modalHabitacionLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 id="modalHabitacionLabel" class="modal-title">Detalles de la habitación</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <img id="modalImagen" src="" alt="Imagen habitación" class="img-fluid mb-3" style="max-height: 250px; object-fit: cover; display: none;">
                        <p><strong>Número:</strong> <span id="modalNumero"></span></p>
                        <p><strong>Piso:</strong> <span id="modalPiso"></span></p>
                        <p><strong>Precio por noche:</strong> $<span id="modalPrecio"></span></p>
                        <p><strong>Estado:</strong> <span id="modalEstado"></span></p>
                        <p><strong>Tipo de habitación:</strong> <span id="modalTipo"></span></p>
                        <p><strong>Capacidad:</strong> <span id="modalCapacidad"></span></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones lado a lado -->
        <div class="d-flex gap-2 mt-3">
            <a href="index.php" class="btn btn-secondary">Volver al menú principal</a>
            <button class="btn btn-warning" id="btnComentario">Hacer comentario</button>
        </div>

        <!-- Formulario oculto para comentarios -->
        <div id="formComentario" class="mt-3" style="display: none;">
            <form action="../../controllers/guardarComentarioController.php" method="POST">
                <input type="hidden" name="id_usuario" value="<?php echo $_SESSION['usuario']['id_usuario']; ?>">
                <input type="hidden" name="id_hotel" value="<?php echo $id_hotel; ?>">

                <div class="mb-3">
                    <label for="comentario" class="form-label">Comentario:</label>
                    <textarea class="form-control" name="comentario" id="comentario" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="calificacion" class="form-label">Calificación (1 a 5):</label>
                    <select class="form-select" name="calificacion" id="calificacion" required>
                        <option value="">Selecciona una calificación</option>
                        <option value="1">1 - Muy malo</option>
                        <option value="2">2 - Malo</option>
                        <option value="3">3 - Regular</option>
                        <option value="4">4 - Bueno</option>
                        <option value="5">5 - Excelente</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Enviar comentario</button>
            </form>
        </div>

        <?php
        // Obtener comentarios del hotel con info del usuario
        $sqlComentarios = "
    SELECT c.comentario, c.calificacion, c.fecha, u.nombre, u.apellido_paterno, u.imagen
    FROM comentarios c
    INNER JOIN hoteles_comentario hc ON c.id_comentario = hc.id_comentario
    INNER JOIN usuarios u ON u.id_usuario = c.id_usuario
    WHERE hc.id_hotel = ? AND c.activo = 1
    ORDER BY c.fecha DESC
";
        $stmtComentarios = $conexion->prepare($sqlComentarios);
        $stmtComentarios->bind_param("i", $id_hotel);
        $stmtComentarios->execute();
        $comentarios = $stmtComentarios->get_result();
        ?>

        <?php if ($comentarios->num_rows > 0): ?>
            <h4 class="mt-5">Comentarios de otros huéspedes</h4>
            <div class="row">
                <?php while ($row = $comentarios->fetch_assoc()): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <?php if (!empty($row['imagen'])): ?>
                                        <img src="../../img/usuarios/<?php echo htmlspecialchars($row['imagen']); ?>" class="rounded-circle me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-secondary text-white d-flex justify-content-center align-items-center me-3" style="width: 50px; height: 50px;">
                                            <?php echo strtoupper(substr($row['nombre'], 0, 1) . substr($row['apellido_paterno'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <strong><?php echo htmlspecialchars($row['nombre'] . ' ' . $row['apellido_paterno']); ?></strong><br>
                                        <small class="text-muted"><?php echo date("d/m/Y H:i", strtotime($row['fecha'])); ?></small>
                                    </div>
                                </div>
                                <p class="mb-2"><?php echo nl2br(htmlspecialchars($row['comentario'])); ?></p>
                                <div>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi <?php echo $i <= $row['calificacion'] ? 'bi-star-fill text-warning' : 'bi-star text-muted'; ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

        <?php else: ?>
            <p class="mt-4 text-muted">Este hotel aún no tiene comentarios.</p>
        <?php endif; ?>


    </div>

    <!-- Modal para mostrar imagen ampliada -->
    <div class="modal fade" id="modalImagenAmpliada" tabindex="-1" aria-labelledby="modalImagenAmpliadaLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark text-white">
                <div class="modal-header border-0">
                    <h5 class="modal-title" id="modalImagenAmpliadaLabel">Imagen de galería</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="imagenAmpliada" src="" class="img-fluid rounded mb-3" style="max-height: 90vh;" alt="Imagen ampliada">
                    <p id="modalDescripcion" class="mb-1"></p>
                    <small id="modalFecha" class="text-muted"></small>
                </div>
            </div>
        </div>
    </div>


    <script>
        document.getElementById('btnComentario').addEventListener('click', function() {
            const form = document.getElementById('formComentario');
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        });

        // Rellenar modal con datos de la habitación al hacer clic
        document.querySelectorAll('.habitacion-btn').forEach(button => {
            button.addEventListener('click', () => {
                const numero = button.getAttribute('data-numero');
                const piso = button.getAttribute('data-piso');
                const precio = button.getAttribute('data-precio');
                const estado = button.getAttribute('data-estado');
                const imagen = button.getAttribute('data-imagen');
                const capacidad = button.getAttribute('data-capacidad'); // ✅ NUEVO
                const tipo = button.getAttribute('data-tipo');

                document.getElementById('modalNumero').textContent = numero;
                document.getElementById('modalPiso').textContent = piso;
                document.getElementById('modalPrecio').textContent = precio;
                document.getElementById('modalEstado').textContent = estado;
                document.getElementById('modalCapacidad').textContent = capacidad; // ✅ NUEVO
                document.getElementById('modalTipo').textContent = tipo;

                const imgElement = document.getElementById('modalImagen');
                if (imagen) {
                    imgElement.src = imagen;
                    imgElement.style.display = 'block';
                } else {
                    imgElement.style.display = 'none';
                }
            });
        });

        const modalImagen = document.getElementById('modalImagenAmpliada');
        modalImagen.addEventListener('show.bs.modal', function(event) {
            const trigger = event.relatedTarget;
            const src = trigger.getAttribute('data-src');
            const descripcion = trigger.getAttribute('data-descripcion');
            const fecha = trigger.getAttribute('data-fecha');

            document.getElementById('imagenAmpliada').src = src;
            document.getElementById('modalDescripcion').textContent = descripcion || '';
            document.getElementById('modalFecha').textContent = fecha || '';
        });
    </script>

    <!-- Script Leaflet (requerido para mapa) -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <!-- Tu script que crea el mapa -->
    <script>
        const lat = <?php echo $lat; ?>;
        const lng = <?php echo $lng; ?>;

        const map = L.map('map').setView([lat, lng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        L.marker([lat, lng]).addTo(map)
            .bindPopup('<?php echo addslashes($hotel["nombre"]); ?>')
            .openPopup();
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>