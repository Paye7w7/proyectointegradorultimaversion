<?php
require_once '../config/conexion.php';
session_start();
header('Content-Type: application/json');

$conexion = obtenerConexion();
$action = $_GET['action'] ?? '';
$cambio_bs = 6.9;

// Función para obtener servicios de un hotel
function obtenerServiciosHotel($conexion, $id_hotel)
{
    $sql = "SELECT s.nombre FROM hoteles_servicios hs
            JOIN servicios s ON s.id_servicio = hs.id_servicio
            WHERE hs.id_hotel = $id_hotel AND s.activo = 1";
    $res = $conexion->query($sql);
    $servicios = [];
    while ($row = $res->fetch_assoc()) {
        $servicios[] = $row['nombre'];
    }
    return $servicios;
}

if ($action === 'usuario') {
    echo json_encode(['nombre' => $_SESSION['usuario']['nombre'] ?? null]);
    exit;
}

if ($action === 'hoteles') {
    $sql = "SELECT h.id_hotel, h.nombre, h.comunidad, h.informacion, h.imagen,
            MIN(hab.precio_noche) AS precio_min
            FROM hoteles h
            LEFT JOIN habitaciones hab ON hab.id_hotel = h.id_hotel AND hab.estado = 'libre' AND hab.activo = 1
            WHERE h.activo = 1
            GROUP BY h.id_hotel";

    $res = $conexion->query($sql);
    $hoteles = [];

    while ($row = $res->fetch_assoc()) {
        $precio = $row['precio_min'] ?? 0;
        $hoteles[] = [
            'id_hotel' => $row['id_hotel'],
            'nombre' => $row['nombre'],
            'comunidad' => $row['comunidad'],
            'informacion' => $row['informacion'],
            'imagen' => '../../img/hoteles/' . $row['imagen'],
            'precio_usd' => number_format($precio, 2),
            'precio_bs' => number_format($precio * $cambio_bs, 2),
            'servicios' => obtenerServiciosHotel($conexion, $row['id_hotel'])
        ];
    }

    echo json_encode(['status' => 'ok', 'data' => $hoteles]);
    exit;
}

if ($action === 'habitaciones' && isset($_GET['id_hotel'])) {
    $id = (int)$_GET['id_hotel'];

    $sql = "SELECT id_habitacion, precio_noche, piso, numero_habitacion, estado, imagenes, capacidad_personas
            FROM habitaciones
            WHERE id_hotel = $id AND estado = 'libre' AND activo = 1";
    $res = $conexion->query($sql);
    $habitaciones = [];

    while ($row = $res->fetch_assoc()) {
        $imgs = explode(',', $row['imagenes']);
        $habitaciones[] = [
            'id_habitacion' => $row['id_habitacion'],
            'precio_usd' => number_format($row['precio_noche'], 2),
            'precio_bs' => number_format($row['precio_noche'] * $cambio_bs, 2),
            'piso' => $row['piso'],
            'numero_habitacion' => $row['numero_habitacion'],
            'estado' => $row['estado'],
            'imagen' => '../../img/habitaciones/' . trim($imgs[0]),
            'capacidad_personas' => $row['capacidad_personas']
        ];
    }

    echo json_encode(['status' => 'ok', 'data' => $habitaciones]);
    exit;
}

if ($action === 'reservar') {
    $json = json_decode(file_get_contents('php://input'), true);
    $id_usuario = $_SESSION['id_usuario'] ?? null;

    if (!$id_usuario) {
        echo json_encode(['status' => 'error', 'message' => 'Usuario no autenticado']);
        exit;
    }

    $id_habitacion = intval($json['id_habitacion']);
    $fecha_inicio = $conexion->real_escape_string($json['fecha_inicio']);
    $fecha_fin = $conexion->real_escape_string($json['fecha_fin']);

    if (!$fecha_inicio || !$fecha_fin || !$id_habitacion) {
        echo json_encode(['status' => 'error', 'message' => 'Datos incompletos']);
        exit;
    }

    $dias = (strtotime($fecha_fin) - strtotime($fecha_inicio)) / (60 * 60 * 24);
    if ($dias <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Fechas inválidas']);
        exit;
    }

    $sqlPrecio = "SELECT precio_noche FROM habitaciones WHERE id_habitacion = $id_habitacion AND activo = 1";
    $resPrecio = $conexion->query($sqlPrecio);
    $precioNoche = floatval($resPrecio->fetch_assoc()['precio_noche'] ?? 0);
    $monto_total = $dias * $precioNoche;

    $sqlReserva = "INSERT INTO reservas (fecha_inicio, fecha_fin, monto_total, estado, id_habitacion, id_usuario, activo)
                   VALUES ('$fecha_inicio', '$fecha_fin', $monto_total, 'realizada', $id_habitacion, $id_usuario, 1)";
    if ($conexion->query($sqlReserva)) {
        $id_reserva = $conexion->insert_id;
        $conexion->query("UPDATE habitaciones SET estado = 'ocupada' WHERE id_habitacion = $id_habitacion");

        $codigo = random_int(100000, 999999);
        $sqlPago = "INSERT INTO pagos (metodo_pago, id_reserva, activo, estado, codigo_pago_fisico, fecha)
                    VALUES ('pago físico', $id_reserva, 1, 'pendiente', $codigo, CURRENT_TIMESTAMP)";
        if ($conexion->query($sqlPago)) {
            echo json_encode(['status' => 'ok', 'codigo_pago' => $codigo]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Error al guardar el pago']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al registrar reserva']);
    }
    exit;
}

if ($action === 'servicios') {
    $servicios = [];
    $res = $conexion->query("SELECT id_servicio, nombre FROM servicios WHERE activo = 1");
    while ($r = $res->fetch_assoc()) {
        $servicios[] = $r;
    }
    echo json_encode(['status' => 'ok', 'data' => $servicios]);
    exit;
}

if ($action === 'filtrar_servicio' && isset($_GET['ids'])) {
    $ids = explode(',', $_GET['ids']);
    $idList = implode(',', array_map('intval', $ids));
    $totalServicios = count($ids);

    $sql = "SELECT h.id_hotel, h.nombre, h.comunidad, h.informacion, h.imagen,
                   MIN(hab.precio_noche) AS precio_min,
                   COUNT(DISTINCT hs.id_servicio) AS servicios_encontrados
            FROM hoteles h
            JOIN hoteles_servicios hs ON hs.id_hotel = h.id_hotel
            JOIN servicios s ON s.id_servicio = hs.id_servicio
            LEFT JOIN habitaciones hab ON hab.id_hotel = h.id_hotel AND hab.estado = 'libre' AND hab.activo = 1
            WHERE h.activo = 1 AND s.id_servicio IN ($idList)
            GROUP BY h.id_hotel
            HAVING servicios_encontrados = $totalServicios";

    $res = $conexion->query($sql);
    $hoteles = [];

    while ($row = $res->fetch_assoc()) {
        $precio = $row['precio_min'] ?? 0;
        $hoteles[] = [
            'id_hotel' => $row['id_hotel'],
            'nombre' => $row['nombre'],
            'comunidad' => $row['comunidad'],
            'informacion' => $row['informacion'],
            'imagen' => '../../img/hoteles/' . $row['imagen'],
            'precio_usd' => number_format($precio, 2),
            'precio_bs' => number_format($precio * $cambio_bs, 2),
            'servicios' => obtenerServiciosHotel($conexion, $row['id_hotel'])
        ];
    }

    echo json_encode(['status' => 'ok', 'data' => $hoteles]);
    exit;
}

if ($action === 'buscar_comunidad' && isset($_GET['comunidad'])) {
    $comunidad = strtolower(trim($_GET['comunidad']));
    $sql = "SELECT h.id_hotel, h.nombre, h.comunidad, h.informacion, h.imagen,
                   MIN(hab.precio_noche) AS precio_min
            FROM hoteles h
            LEFT JOIN habitaciones hab ON hab.id_hotel = h.id_hotel AND hab.estado = 'libre' AND hab.activo = 1
            WHERE h.activo = 1 AND LOWER(h.comunidad) LIKE '%$comunidad%'
            GROUP BY h.id_hotel";

    $result = $conexion->query($sql);
    $hoteles = [];

    while ($row = $result->fetch_assoc()) {
        $precio_dolar = $row['precio_min'] ?? 0;
        $servicios = obtenerServiciosHotel($conexion, $row['id_hotel']);

        $hoteles[] = [
            'id_hotel' => $row['id_hotel'],
            'nombre' => $row['nombre'],
            'comunidad' => $row['comunidad'],
            'informacion' => $row['informacion'],
            'imagen' => '../../img/hoteles/' . $row['imagen'],
            'precio_usd' => number_format($precio_dolar, 2),
            'precio_bs' => number_format($precio_dolar * 6.9, 2),
            'servicios' => $servicios
        ];
    }

    echo json_encode(['status' => 'ok', 'data' => $hoteles]);
    exit;
}

if ($action === 'buscar_tipo' && isset($_GET['tipo'])) {
    $tipo = $conexion->real_escape_string($_GET['tipo']);

    $sql = "SELECT h.id_hotel, h.nombre, h.comunidad, h.imagen, h.informacion,
                   MIN(hab.precio_noche) AS precio_min
            FROM hoteles h
            JOIN tipos_hoteles t ON t.id_tipo_hotel = h.id_tipo_hotel
            LEFT JOIN habitaciones hab ON hab.id_hotel = h.id_hotel AND hab.estado = 'libre' AND hab.activo = 1
            WHERE h.activo = 1 AND t.nombre LIKE '%$tipo%'
            GROUP BY h.id_hotel";

    $res = $conexion->query($sql);
    $hoteles = [];
    while ($row = $res->fetch_assoc()) {
        $usd = $row['precio_min'] ?: 0;
        $servicios = obtenerServiciosHotel($conexion, $row['id_hotel']);

        $hoteles[] = [
            'id_hotel' => $row['id_hotel'],
            'nombre' => $row['nombre'],
            'comunidad' => $row['comunidad'],
            'informacion' => $row['informacion'],
            'imagen' => '../../img/hoteles/' . $row['imagen'],
            'precio_usd' => number_format($usd, 2),
            'precio_bs' => number_format($usd * 6.9, 2),
            'servicios' => $servicios
        ];
    }

    echo json_encode(['status' => 'ok', 'data' => $hoteles]);
    exit;
}

if ($action === 'buscar_tipo_comunidad' && isset($_GET['tipo']) && isset($_GET['comunidad'])) {
    $tipo = $conexion->real_escape_string($_GET['tipo']);
    $comunidad = strtolower(trim($conexion->real_escape_string($_GET['comunidad'])));

    $sql = "SELECT h.id_hotel, h.nombre, h.comunidad, h.imagen, h.informacion,
                   MIN(hab.precio_noche) AS precio_min
            FROM hoteles h
            JOIN tipos_hoteles t ON t.id_tipo_hotel = h.id_tipo_hotel
            LEFT JOIN habitaciones hab ON hab.id_hotel = h.id_hotel AND hab.estado = 'libre' AND hab.activo = 1
            WHERE h.activo = 1 AND LOWER(h.comunidad) LIKE '%$comunidad%' AND t.nombre LIKE '%$tipo%'
            GROUP BY h.id_hotel";

    $res = $conexion->query($sql);
    $hoteles = [];
    while ($row = $res->fetch_assoc()) {
        $usd = $row['precio_min'] ?: 0;
        $servicios = obtenerServiciosHotel($conexion, $row['id_hotel']);

        $hoteles[] = [
            'id_hotel' => $row['id_hotel'],
            'nombre' => $row['nombre'],
            'comunidad' => $row['comunidad'],
            'informacion' => $row['informacion'],
            'imagen' => '../../img/hoteles/' . $row['imagen'],
            'precio_usd' => number_format($usd, 2),
            'precio_bs' => number_format($usd * 6.9, 2),
            'servicios' => $servicios
        ];
    }

    echo json_encode(['status' => 'ok', 'data' => $hoteles]);
    exit;
}

if ($action === 'habitaciones_libres') {
    $sql = "SELECT h.id_habitacion, h.precio_noche, h.piso, h.numero_habitacion,
                   h.imagenes, h.capacidad_personas, hot.nombre AS nombre_hotel
            FROM habitaciones h
            JOIN hoteles hot ON hot.id_hotel = h.id_hotel
            WHERE h.estado = 'libre' AND h.activo = 1";

    $result = $conexion->query($sql);

    $habitaciones = [];
    while ($row = $result->fetch_assoc()) {
        $row['imagenes'] = "../../img/habitaciones/" . $row['imagenes'];
        $habitaciones[] = $row;
    }

    echo json_encode([
        'status' => count($habitaciones) ? 'ok' : 'empty',
        'data' => $habitaciones
    ]);
    exit;
}

if ($action === 'lugares_turisticos') {
    $lugares = [
        [
            'nombre' => 'Escalera del Inca',
            'descripcion' => 'Antigua escalinata de piedra construida por los incas que conduce desde el puerto hasta el pueblo de Yumani.',
            'imagen' => 'escalera_inca.jpg',
            'latitud' => -16.0355,
            'longitud' => -69.1483
        ],
        [
            'nombre' => 'Fuente de la Vida',
            'descripcion' => 'También conocida como Fuente de la Eterna Juventud, es una fuente de agua natural que según la leyenda otorga juventud eterna.',
            'imagen' => 'fuente_vida.jpg',
            'latitud' => -16.0362,
            'longitud' => -69.1478
        ],
        [
            'nombre' => 'Templo del Sol',
            'descripcion' => 'Ruinas de un antiguo templo inca dedicado al dios Inti (Sol), ubicado en la parte norte de la isla.',
            'imagen' => 'templo_sol.jpg',
            'latitud' => -16.0167,
            'longitud' => -69.1667
        ],
        [
            'nombre' => 'Roca Sagrada',
            'descripcion' => 'Formación rocosa donde según la mitología inca, el dios Viracocha creó el sol, la luna y las estrellas.',
            'imagen' => 'roca_sagrada.jpg',
            'latitud' => -16.0189,
            'longitud' => -69.1642
        ],
        [
            'nombre' => 'Chincana (Laberinto)',
            'descripcion' => 'Complejo de ruinas con pasadizos estrechos y cámaras que forman un laberinto, ubicado cerca del Templo del Sol.',
            'imagen' => 'chincana.jpg',
            'latitud' => -16.0175,
            'longitud' => -69.1658
        ],
        [
            'nombre' => 'Museo de Oro',
            'descripcion' => 'Pequeño museo que exhibe artefactos de oro y cerámica encontrados en la isla, incluyendo piezas de la época inca.',
            'imagen' => 'museo_oro.jpg',
            'latitud' => -16.0191,
            'longitud' => -69.1639
        ]
    ];
    
    // Añadir rutas completas a las imágenes
    foreach ($lugares as &$lugar) {
        $lugar['imagen'] = '../../img/lugares/' . $lugar['imagen'];
    }
    
    echo json_encode(['status' => 'ok', 'data' => $lugares]);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Acción inválida']);