<?php
require_once __DIR__ . '/../database/database.php';

class HotelManager
{
    private $db;
    private $tasaCambio; // Tasa de cambio USD a BOB

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->tasaCambio = 6.96; // Tasa de cambio aproximada USD a BOB
    }

    // Método para convertir precios
    public function convertirPrecio($precioUSD, $moneda = 'USD')
    {
        if ($moneda === 'BOB') {
            return round($precioUSD * $this->tasaCambio, 2);
        }
        return $precioUSD;
    }

    // Método para formatear precio con moneda
    public function formatearPrecio($precio, $moneda = 'USD')
    {
        $simbolo = $moneda === 'BOB' ? 'Bs' : '$';
        return $simbolo . number_format($precio, 2);
    }

    public function verificarDisponibilidadHabitacion($idHabitacion, $fechaInicio, $fechaFin)
    {
        $sql = "SELECT COUNT(*) as reservas_count 
                FROM reservas r 
                WHERE r.id_habitacion = ? 
                AND r.estado = 'realizada' 
                AND r.activo = 1
                AND (
                    (r.fecha_inicio BETWEEN ? AND ?) 
                    OR (r.fecha_fin BETWEEN ? AND ?)
                    OR (? BETWEEN r.fecha_inicio AND r.fecha_fin)
                    OR (? BETWEEN r.fecha_inicio AND r.fecha_fin)
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("issssss", $idHabitacion, $fechaInicio, $fechaFin, $fechaInicio, $fechaFin, $fechaInicio, $fechaFin);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['reservas_count'] == 0;
    }

    public function crearReserva($datosReserva)
    {
        // Verificar disponibilidad primero
        $disponible = $this->verificarDisponibilidadHabitacion(
            $datosReserva['id_habitacion'],
            $datosReserva['fecha_inicio'],
            $datosReserva['fecha_fin']
        );

        if (!$disponible) {
            throw new Exception("La habitación no está disponible para las fechas seleccionadas");
        }

        // Calcular número de noches y monto total
        $fechaInicio = new DateTime($datosReserva['fecha_inicio']);
        $fechaFin = new DateTime($datosReserva['fecha_fin']);
        $diferencia = $fechaInicio->diff($fechaFin);
        $noches = $diferencia->days;

        // Obtener precio de la habitación
        $precioNoche = $this->obtenerPrecioHabitacion($datosReserva['id_habitacion']);
        $montoTotal = $precioNoche * $noches;

        // Insertar reserva
        $sql = "INSERT INTO reservas (fecha_inicio, fecha_fin, monto_total, estado, id_habitacion, id_usuario, activo) 
                VALUES (?, ?, ?, 'realizada', ?, ?, 1)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param(
            "ssdii",
            $datosReserva['fecha_inicio'],
            $datosReserva['fecha_fin'],
            $montoTotal,
            $datosReserva['id_habitacion'],
            $datosReserva['id_usuario']
        );

        if ($stmt->execute()) {
            $idReserva = $stmt->insert_id;

            // Crear pago pendiente
            $this->crearPago($idReserva, $montoTotal);

            return [
                'id_reserva' => $idReserva,
                'noches' => $noches,
                'monto_total' => $montoTotal,
                'monto_total_bob' => $this->convertirPrecio($montoTotal, 'BOB')
            ];
        } else {
            throw new Exception("Error al crear la reserva: " . $stmt->error);
        }
    }
    private function crearPago($idReserva, $montoTotal)
    {
        $codigoPago = mt_rand(100000, 999999);

        $sql = "INSERT INTO pagos (metodo_pago, id_reserva, activo, fecha, estado, codigo_pago_fisico) 
                VALUES ('pendiente', ?, 1, NOW(), 'pendiente', ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ii", $idReserva, $codigoPago);
        $stmt->execute();

        return $codigoPago;
    }
    private function obtenerPrecioHabitacion($idHabitacion)
    {
        $sql = "SELECT precio_noche FROM habitaciones WHERE id_habitacion = ? AND activo = 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idHabitacion);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['precio_noche'] ?? 0;
    }

    public function obtenerInfoHabitacion($idHabitacion)
    {
        $sql = "SELECT h.*, th.nombre as tipo_habitacion, hotel.nombre as hotel_nombre,
                       hotel.id_hotel, hotel.comunidad
                FROM habitaciones h
                LEFT JOIN tipos_habitaciones th ON h.id_tipo_habitacion = th.id_tipo_habitacion
                LEFT JOIN hoteles hotel ON h.id_hotel = hotel.id_hotel
                WHERE h.id_habitacion = ? AND h.activo = 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idHabitacion);
        $stmt->execute();
        $result = $stmt->get_result();

        $habitacion = $result->fetch_assoc();

        if ($habitacion) {
            // Agregar precios en ambas monedas
            $habitacion['precio_usd'] = $habitacion['precio_noche'];
            $habitacion['precio_bob'] = $this->convertirPrecio($habitacion['precio_noche'], 'BOB');
            $habitacion['imagen_url'] = $this->procesarImagenesHabitacion($habitacion['imagenes'])[0] ?? null;
        }

        return $habitacion;
    }

    // NUEVO: Método para obtener reservas de usuario
    public function obtenerReservasUsuario($idUsuario)
    {
        $sql = "SELECT r.*, h.numero_habitacion, hotel.nombre as hotel_nombre,
                       th.nombre as tipo_habitacion, p.estado as estado_pago
                FROM reservas r
                LEFT JOIN habitaciones h ON r.id_habitacion = h.id_habitacion
                LEFT JOIN hoteles hotel ON h.id_hotel = hotel.id_hotel
                LEFT JOIN tipos_habitaciones th ON h.id_tipo_habitacion = th.id_tipo_habitacion
                LEFT JOIN pagos p ON r.id_reservas = p.id_reserva
                WHERE r.id_usuario = ? AND r.activo = 1
                ORDER BY r.fecha_inicio DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idUsuario);
        $stmt->execute();
        $result = $stmt->get_result();

        $reservas = [];
        while ($row = $result->fetch_assoc()) {
            $row['monto_total_bob'] = $this->convertirPrecio($row['monto_total'], 'BOB');
            $reservas[] = $row;
        }

        return $reservas;
    }

    public function buscarHoteles($filtros = [])
    {
        $sql = "SELECT h.*, th.nombre as tipo_hotel 
                FROM hoteles h 
                LEFT JOIN tipos_hoteles th ON h.id_tipo_hotel = th.id_tipo_hotel 
                WHERE h.activo = 1";

        $params = [];
        $types = "";

        if (!empty($filtros['comunidad'])) {
            $sql .= " AND h.comunidad LIKE ?";
            $params[] = "%" . $filtros['comunidad'] . "%";
            $types .= "s";
        }

        if (!empty($filtros['nombre'])) {
            $sql .= " AND h.nombre LIKE ?";
            $params[] = "%" . $filtros['nombre'] . "%";
            $types .= "s";
        }

        if (!empty($filtros['id_hotel'])) {
            $sql .= " AND h.id_hotel = ?";
            $params[] = $filtros['id_hotel'];
            $types .= "i";
        }

        $stmt = $this->db->prepare($sql);

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $hoteles = [];
        while ($row = $result->fetch_assoc()) {
            // Procesar imagen del hotel automáticamente
            $row['imagen_url'] = $this->procesarImagenHotel($row['imagen']);
            $row['descripcion_imagen'] = $this->generarDescripcionImagenAutomatica($row['imagen'], $row['nombre'], $row['informacion']);

            // Obtener servicios y normas del hotel
            $row['servicios'] = $this->obtenerServiciosHotel($row['id_hotel']);
            $row['normas'] = $this->obtenerNormasHotel($row['id_hotel']);

            $hoteles[] = $row;
        }

        return $hoteles;
    }

    // Método para buscar hotel por nombre
    public function buscarHotelPorNombre($nombreHotel)
    {
        $sql = "SELECT h.*, th.nombre as tipo_hotel 
                FROM hoteles h 
                LEFT JOIN tipos_hoteles th ON h.id_tipo_hotel = th.id_tipo_hotel 
                WHERE h.activo = 1 AND h.nombre LIKE ?";

        $stmt = $this->db->prepare($sql);
        $nombreParam = "%" . $nombreHotel . "%";
        $stmt->bind_param("s", $nombreParam);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc();
    }

    public function obtenerHabitacionesDisponibles($idHotel = null)
    {
        $sql = "SELECT hab.*, th.nombre as tipo_habitacion, h.nombre as hotel, h.imagen as hotel_imagen
                FROM habitaciones hab
                LEFT JOIN tipos_habitaciones th ON hab.id_tipo_habitacion = th.id_tipo_habitacion
                LEFT JOIN hoteles h ON hab.id_hotel = h.id_hotel
                WHERE hab.estado = 'libre' AND hab.activo = 1 AND th.activo = 1";

        $params = [];
        $types = "";

        if ($idHotel) {
            $sql .= " AND hab.id_hotel = ?";
            $params[] = $idHotel;
            $types .= "i";
        }

        $stmt = $this->db->prepare($sql);

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $habitaciones = [];
        while ($row = $result->fetch_assoc()) {
            // Procesar imágenes automáticamente
            $row['hotel_imagen_url'] = $this->procesarImagenHotel($row['hotel_imagen']);
            $row['habitacion_imagenes_urls'] = $this->procesarImagenesHabitacion($row['imagenes']);
            $row['descripcion_imagen_habitacion'] = $this->generarDescripcionImagenHabitacionAutomatica($row['imagenes'], $row['tipo_habitacion'], $row['capacidad_personas']);

            // Agregar precios en ambas monedas
            $row['precio_usd'] = $row['precio_noche'];
            $row['precio_bob'] = $this->convertirPrecio($row['precio_noche'], 'BOB');

            $habitaciones[] = $row;
        }

        return $habitaciones;
    }

    // Método específico para carrusel de habitaciones con precios en ambas monedas
    public function obtenerHabitacionesParaCarrusel($idHotel = null)
    {
        $habitaciones = $this->obtenerHabitacionesDisponibles($idHotel);

        $habitacionesCarrusel = [];
        foreach ($habitaciones as $habitacion) {
            // Si se especificó un hotel, filtrar solo las habitaciones de ese hotel
            if ($idHotel && $habitacion['id_hotel'] != $idHotel) {
                continue;
            }

            $habitacionesCarrusel[] = [
                'id' => $habitacion['id_habitacion'],
                'numero' => $habitacion['numero_habitacion'],
                'tipo' => $habitacion['tipo_habitacion'],
                'precio_usd' => $habitacion['precio_usd'],
                'precio_bob' => $habitacion['precio_bob'],
                'piso' => $habitacion['piso'],
                'capacidad' => $habitacion['capacidad_personas'],
                'imagen' => !empty($habitacion['habitacion_imagenes_urls']) ? $habitacion['habitacion_imagenes_urls'][0] : null,
                'hotel_nombre' => $habitacion['hotel'],
                'hotel_id' => $habitacion['id_hotel'],
                'descripcion_imagen' => $habitacion['descripcion_imagen_habitacion'],
                'estado' => $habitacion['estado']
            ];
        }

        return $habitacionesCarrusel;
    }

    // Método para obtener servicios de un hotel específico
    public function obtenerServiciosHotel($idHotel)
    {
        $sql = "SELECT s.* 
                FROM servicios s 
                INNER JOIN hoteles_servicios hs ON s.id_servicio = hs.id_servicio 
                WHERE hs.id_hotel = ? AND s.activo = 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idHotel);
        $stmt->execute();
        $result = $stmt->get_result();

        $servicios = [];
        while ($row = $result->fetch_assoc()) {
            $servicios[] = $row;
        }

        return $servicios;
    }

    // Método para obtener normas de un hotel específico
    public function obtenerNormasHotel($idHotel)
    {
        $sql = "SELECT n.* 
                FROM normas_hoteles n 
                INNER JOIN hoteles_normashoteles hn ON n.id_normas_hoteles = hn.id_normas_hoteles 
                WHERE hn.id_hotel = ? AND hn.activo = 1 AND n.activo = 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idHotel);
        $stmt->execute();
        $result = $stmt->get_result();

        $normas = [];
        while ($row = $result->fetch_assoc()) {
            $normas[] = $row;
        }

        return $normas;
    }

    // Método para obtener todos los servicios disponibles
    public function obtenerTodosServicios()
    {
        $sql = "SELECT * FROM servicios WHERE activo = 1";
        $result = $this->db->query($sql);

        $servicios = [];
        while ($row = $result->fetch_assoc()) {
            $servicios[] = $row;
        }

        return $servicios;
    }

    // Método para obtener todas las normas disponibles
    public function obtenerTodasNormas()
    {
        $sql = "SELECT * FROM normas_hoteles WHERE activo = 1";
        $result = $this->db->query($sql);

        $normas = [];
        while ($row = $result->fetch_assoc()) {
            $normas[] = $row;
        }

        return $normas;
    }

    // En la clase HotelManager, mejora el método para carrusel:
    public function obtenerHotelesParaCarrusel($filtros = [])
    {
        $hoteles = $this->buscarHoteles($filtros);

        $hotelesCarrusel = [];
        foreach ($hoteles as $hotel) {
            $precioDesde = $this->obtenerPrecioDesdeHotel($hotel['id_hotel']);

            $hotelesCarrusel[] = [
                'id' => $hotel['id_hotel'],
                'nombre' => $hotel['nombre'],
                'imagen' => $hotel['imagen_url'],
                'comunidad' => $hotel['comunidad'],
                'tipo_hotel' => $hotel['tipo_hotel'],
                'informacion' => $this->acortarInformacion($hotel['informacion']),
                'descripcion_imagen' => $hotel['descripcion_imagen'],
                'estrellas' => $this->generarEstrellasAleatorias(),
                'precio_desde_usd' => $precioDesde['usd'],
                'precio_desde_bob' => $precioDesde['bob'],
                'servicios' => $hotel['servicios'],
                'normas' => $hotel['normas']
            ];
        }

        return $hotelesCarrusel;
    }

    private function obtenerPrecioDesdeHotel($idHotel)
    {
        $habitaciones = $this->obtenerHabitacionesDisponibles($idHotel);
        if (empty($habitaciones)) {
            return [
                'usd' => "Consultar",
                'bob' => "Consultar"
            ];
        }

        $precios = array_column($habitaciones, 'precio_noche');
        $precioMinimo = min($precios);

        return [
            'usd' => "$" . number_format($precioMinimo, 2),
            'bob' => "Bs" . number_format($this->convertirPrecio($precioMinimo, 'BOB'), 2)
        ];
    }

    private function acortarInformacion($informacion, $longitud = 100)
    {
        if (strlen($informacion) <= $longitud) {
            return $informacion;
        }
        return substr($informacion, 0, $longitud) . '...';
    }

    private function generarEstrellasAleatorias()
    {
        $estrellas = [3, 4, 5];
        return $estrellas[array_rand($estrellas)];
    }

    private function procesarImagenHotel($imagen)
    {
        if (empty($imagen)) {
            return null;
        }
        $basePath = '/img/hoteles/';
        return $basePath . $imagen;
    }

    private function procesarImagenesHabitacion($imagenes)
    {
        if (empty($imagenes)) {
            return [];
        }
        $basePath = '/img/habitaciones/';
        $imagenesArray = explode(',', $imagenes);
        $urls = [];
        foreach ($imagenesArray as $imagen) {
            $imagen = trim($imagen);
            if (!empty($imagen)) {
                $urls[] = $basePath . $imagen;
            }
        }
        return $urls;
    }

    private function generarDescripcionImagenAutomatica($nombreArchivo, $nombreHotel, $informacionHotel)
    {
        if (empty($nombreArchivo)) {
            return "No hay imagen disponible para este hotel";
        }

        // Generar descripción automática basada en el nombre del hotel y información
        $descripcion = "Imagen de {$nombreHotel}";

        // Extraer palabras clave de la información del hotel para enriquecer la descripción
        if (!empty($informacionHotel)) {
            if (
                strpos(strtolower($informacionHotel), 'vista') !== false ||
                strpos(strtolower($informacionHotel), 'panorám') !== false
            ) {
                $descripcion .= " con vistas panorámicas";
            }

            if (strpos(strtolower($informacionHotel), 'jardín') !== false) {
                $descripcion .= " y jardín";
            }

            if (strpos(strtolower($informacionHotel), 'terraza') !== false) {
                $descripcion .= " con terraza";
            }

            if (
                strpos(strtolower($informacionHotel), 'lago') !== false ||
                strpos(strtolower($informacionHotel), 'titicaca') !== false
            ) {
                $descripcion .= " al lago Titicaca";
            }

            if (strpos(strtolower($informacionHotel), 'montaña') !== false) {
                $descripcion .= " a las montañas";
            }
        }

        $descripcion .= " en la Isla del Sol";

        return $descripcion;
    }

    private function generarDescripcionImagenHabitacionAutomatica($nombreArchivo, $tipoHabitacion, $capacidad)
    {
        if (empty($nombreArchivo)) {
            return "No hay imagen disponible de esta habitación";
        }

        // Generar descripción automática basada en el tipo y capacidad
        $descripcionesTipo = [
            'Simple' => "Habitación individual acogedora",
            'Doble' => "Amplia habitación doble",
            'Matrimonial' => "Romántica habitación matrimonial",
            'Triple' => "Espaciosa habitación triple",
            'Cuádruple' => "Extensa habitación cuádruple"
        ];

        $descBase = $descripcionesTipo[$tipoHabitacion] ?? "Habitación {$tipoHabitacion}";

        // Añadir capacidad si está disponible
        if (!empty($capacidad)) {
            $descBase .= " para {$capacidad}";
        }

        $descBase .= " en la Isla del Sol";

        // Añadir detalles según el tipo
        switch ($tipoHabitacion) {
            case 'Simple':
                $descBase .= ", con cama individual y baño privado";
                break;
            case 'Doble':
            case 'Matrimonial':
                $descBase .= ", con cama matrimonial y área de descanso";
                break;
            case 'Triple':
            case 'Cuádruple':
                $descBase .= ", ideal para familias o grupos";
                break;
        }

        return $descBase;
    }

    private function crearDescripcionVisualHabitacion($habitacion)
    {
        $desc = "🏨 **{$habitacion['hotel']}**\n";
        $desc .= "🛏️ Habitación **{$habitacion['numero_habitacion']}** - **{$habitacion['tipo_habitacion']}**\n";
        $desc .= "👥 Capacidad: **{$habitacion['capacidad_personas']}**\n";
        $desc .= "📍 Piso: **{$habitacion['piso']}**\n";
        $desc .= "💰 Precio: **{$this->formatearPrecio($habitacion['precio_usd'])} USD** / **{$this->formatearPrecio($habitacion['precio_bob'], 'BOB')} BOB** por noche\n";

        if (!empty($habitacion['habitacion_imagenes_urls'])) {
            $desc .= "📸 **Imagen disponible**: " . $habitacion['descripcion_imagen_habitacion'] . "\n";
            foreach ($habitacion['habitacion_imagenes_urls'] as $url) {
                $desc .= "   📎 {$url}\n";
            }
        }

        if (!empty($habitacion['hotel_imagen_url'])) {
            $desc .= "🏞️ **Imagen del hotel disponible**: " . $this->generarDescripcionImagenAutomatica(
                basename($habitacion['hotel_imagen_url']),
                $habitacion['hotel'],
                ''
            ) . "\n";
            $desc .= "   📎 {$habitacion['hotel_imagen_url']}\n";
        }

        return $desc;
    }

    public function obtenerHabitacionesConImagenes($idHotel = null)
    {
        $habitaciones = $this->obtenerHabitacionesDisponibles($idHotel);

        // Agrupar por hotel para una mejor presentación
        $hotelesConHabitaciones = [];
        foreach ($habitaciones as $habitacion) {
            $idHotel = $habitacion['id_hotel'];
            if (!isset($hotelesConHabitaciones[$idHotel])) {
                $hotelesConHabitaciones[$idHotel] = [
                    'hotel_nombre' => $habitacion['hotel'],
                    'hotel_imagen' => $habitacion['hotel_imagen_url'],
                    'hotel_descripcion_imagen' => $habitacion['hotel_imagen_url'] ? "Imagen disponible: " . $this->generarDescripcionImagenAutomatica(
                        basename($habitacion['hotel_imagen_url']),
                        $habitacion['hotel'],
                        ''
                    ) : "Sin imagen del hotel",
                    'habitaciones' => []
                ];
            }

            $habitacion['descripcion_visual'] = $this->crearDescripcionVisualHabitacion($habitacion);
            $hotelesConHabitaciones[$idHotel]['habitaciones'][] = $habitacion;
        }

        return array_values($hotelesConHabitaciones);
    }

    public function obtenerTiposHabitacion()
    {
        $sql = "SELECT * FROM tipos_habitaciones WHERE activo = 1";
        $result = $this->db->query($sql);
        $tipos = [];
        while ($row = $result->fetch_assoc()) {
            $tipos[] = $row;
        }
        return $tipos;
    }

    public function obtenerComunidades()
    {
        $sql = "SELECT DISTINCT comunidad FROM hoteles WHERE activo = 1 ORDER BY comunidad";
        $result = $this->db->query($sql);
        $comunidades = [];
        while ($row = $result->fetch_assoc()) {
            $comunidades[] = $row['comunidad'];
        }
        return $comunidades;
    }

    // Método para obtener comentarios de un hotel
    public function obtenerComentariosHotel($idHotel)
    {
        $sql = "SELECT c.*, u.nombre as usuario_nombre 
                FROM comentarios c 
                LEFT JOIN usuarios u ON c.id_usuario = u.id_usuario 
                WHERE c.activo = 1 AND c.id_hotel = ? 
                ORDER BY c.fecha DESC 
                LIMIT 10";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idHotel);
        $stmt->execute();
        $result = $stmt->get_result();

        $comentarios = [];
        while ($row = $result->fetch_assoc()) {
            $comentarios[] = $row;
        }

        return $comentarios;
    }

    // Método para obtener el promedio de calificaciones de un hotel
    public function obtenerCalificacionPromedio($idHotel)
    {
        $sql = "SELECT AVG(calificacion) as promedio 
                FROM comentarios 
                WHERE activo = 1 AND id_hotel = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $idHotel);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row['promedio'] ? round($row['promedio'], 1) : 0;
    }
}
