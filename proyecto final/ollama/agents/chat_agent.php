<?php
require_once __DIR__ . '/../models/ollama_client.php';
require_once __DIR__ . '/../models/hotel_manager.php';

class ChatAgent
{
    private $ollama;
    private $hotelManager;
    private $idiomaActual;

    public function __construct()
    {
        $this->ollama = new OllamaClient();
        $this->hotelManager = new HotelManager();
        $this->idiomaActual = 'es'; // Idioma por defecto
    }

    public function procesarConsulta($consulta, $idUsuario = null)
    {
        try {
            // Detectar idioma de la consulta
            $this->idiomaActual = $this->ollama->detectarIdioma($consulta);
            error_log("Idioma detectado: " . $this->idiomaActual . " para consulta: " . $consulta);

            $intencion = $this->analizarIntencion($consulta);
            $datosContexto = $this->obtenerDatosContexto($intencion, $consulta, $idUsuario);

            // Procesar diferentes tipos de intenciones con carrusel
            if (in_array($intencion, ['buscar_hoteles_carrusel', 'buscar_habitaciones_carrusel', 'consultar_servicios', 'consultar_normas', 'ver_reservas'])) {
                return $this->procesarCarrusel($intencion, $datosContexto, $consulta);
            }

            // Procesar intención de reserva
            if ($intencion === 'hacer_reserva') {
                return $this->procesarReserva($consulta, $datosContexto, $idUsuario);
            }

            // PARA GENERAL: Evitar saludos repetidos
            $contexto = $this->construirContexto($datosContexto, $intencion);

            // Agregar instrucción específica para evitar saludos
            $instruccionEvitarSaludo = $this->idiomaActual === 'es'
                ? "\n\nIMPORTANTE: No incluyas saludos como 'Hola', 'Hola de nuevo', '¡Hola!', etc. en tu respuesta. Responde directamente a la consulta del usuario."
                : "\n\nIMPORTANT: Do not include greetings like 'Hello', 'Hi', 'Hello again', etc. in your response. Respond directly to the user's query.";

            $contexto .= $instruccionEvitarSaludo;

            return $this->ollama->query($consulta, $contexto, $this->idiomaActual);
        } catch (Exception $e) {
            return $this->getErrorMessage($e->getMessage());
        }
    }

    private function procesarCarrusel($intencion, $datosContexto, $consulta)
    {
        error_log("Procesando carrusel - Intención: " . $intencion);

        $datos = $datosContexto['datos'] ?? [];

        if (empty($datos)) {
            $hotelNombre = $datosContexto['hotel_nombre'] ?? '';
            if ($hotelNombre) {
                return $this->getIdiomaText('no_info_hotel', $hotelNombre);
            }
            return $this->getIdiomaText('no_info_general');
        }

        // Obtener respuesta del Ollama primero
        $contexto = $this->construirContexto($datosContexto, $intencion);
        $respuestaTexto = $this->ollama->query($consulta, $contexto, $this->idiomaActual);

        // Preparar datos para el frontend según el tipo
        $tipoCarrusel = '';
        $datosCarrusel = [];

        switch ($intencion) {
            case 'buscar_hoteles_carrusel':
                $tipoCarrusel = 'hoteles';
                $datosCarrusel = [
                    'hoteles' => $datos,
                    'total' => count($datos),
                    'tipo' => 'hoteles',
                    'idioma' => $this->idiomaActual
                ];
                break;

            case 'buscar_habitaciones_carrusel':
                $tipoCarrusel = 'habitaciones';
                $datosCarrusel = [
                    'habitaciones' => $datos,
                    'total' => count($datos),
                    'hotel_id' => $datosContexto['hotel_id'] ?? null,
                    'hotel_nombre' => $datosContexto['hotel_nombre'] ?? null,
                    'tipo' => 'habitaciones',
                    'idioma' => $this->idiomaActual
                ];
                break;

            case 'consultar_servicios':
                $tipoCarrusel = 'servicios';
                $datosCarrusel = [
                    'servicios' => $datos,
                    'total' => count($datos),
                    'hotel_id' => $datosContexto['hotel_id'] ?? null,
                    'hotel_nombre' => $datosContexto['hotel_nombre'] ?? null,
                    'tipo' => 'servicios',
                    'idioma' => $this->idiomaActual
                ];
                break;

            case 'consultar_normas':
                $tipoCarrusel = 'normas';
                $datosCarrusel = [
                    'normas' => $datos,
                    'total' => count($datos),
                    'hotel_id' => $datosContexto['hotel_id'] ?? null,
                    'hotel_nombre' => $datosContexto['hotel_nombre'] ?? null,
                    'tipo' => 'normas',
                    'idioma' => $this->idiomaActual
                ];
                break;

            case 'ver_reservas':
                $tipoCarrusel = 'reservas';
                $datosCarrusel = [
                    'reservas' => $datos,
                    'total' => count($datos),
                    'tipo' => 'reservas',
                    'idioma' => $this->idiomaActual
                ];
                break;
        }

        $respuestaEstructurada = [
            'texto' => $respuestaTexto,
            'carrusel' => $datosCarrusel,
            'idioma' => $this->idiomaActual
        ];

        return json_encode($respuestaEstructurada, JSON_UNESCAPED_UNICODE);
    }

    // Método para procesar reservas
    private function procesarReserva($consulta, $datosContexto, $idUsuario)
    {
        if (!$idUsuario) {
            return $this->getIdiomaText('reserva_sin_sesion');
        }

        // Extraer información de la reserva de la consulta
        $infoReserva = $this->extraerInfoReserva($consulta);

        if (!$infoReserva['id_habitacion']) {
            return $this->getIdiomaText('reserva_sin_habitacion');
        }

        if (!$infoReserva['fecha_inicio'] || !$infoReserva['fecha_fin']) {
            return $this->getIdiomaText('reserva_sin_fechas');
        }

        // Verificar que la fecha de inicio sea anterior a la fecha fin
        if (strtotime($infoReserva['fecha_inicio']) >= strtotime($infoReserva['fecha_fin'])) {
            return $this->getIdiomaText('reserva_fechas_invalidas');
        }

        // Verificar que no sea una fecha pasada
        if (strtotime($infoReserva['fecha_inicio']) < strtotime(date('Y-m-d'))) {
            return $this->getIdiomaText('reserva_fecha_pasada');
        }

        try {
            // Crear la reserva
            $datosReserva = [
                'id_habitacion' => $infoReserva['id_habitacion'],
                'id_usuario' => $idUsuario,
                'fecha_inicio' => $infoReserva['fecha_inicio'],
                'fecha_fin' => $infoReserva['fecha_fin']
            ];

            $resultadoReserva = $this->hotelManager->crearReserva($datosReserva);

            // Obtener información de la habitación para el contexto
            $infoHabitacion = $this->hotelManager->obtenerInfoHabitacion($infoReserva['id_habitacion']);

            $contextoReserva = [
                'tipo' => 'reserva_exitosa',
                'reserva' => $resultadoReserva,
                'habitacion' => $infoHabitacion,
                'usuario_id' => $idUsuario
            ];

            $contexto = $this->construirContexto($contextoReserva, 'reserva_exitosa');
            return $this->ollama->query($consulta, $contexto, $this->idiomaActual);
        } catch (Exception $e) {
            return "❌ " . ($this->idiomaActual === 'en' ? 'Error creating reservation: ' : 'Error al crear la reserva: ') . $e->getMessage();
        }
    }

    // Método para obtener textos según idioma
    private function getIdiomaText($clave, $parametro = null)
    {
        $textos = [
            'es' => [
                'no_info_hotel' => "No encontré información para '$parametro'. ¿Podrías verificar el nombre del hotel?",
                'no_info_general' => "No encontré información que coincida con tu búsqueda.",
                'error_general' => "Lo siento, hubo un error procesando tu consulta: ",
                'reserva_sin_sesion' => "❌ Para hacer una reserva necesitas iniciar sesión. Por favor, regístrate o inicia sesión primero.",
                'reserva_sin_habitacion' => "❌ No pude identificar qué habitación quieres reservar. Por favor, especifica el número de habitación o selecciónala del carrusel.",
                'reserva_sin_fechas' => "📅 Por favor, especifica las fechas de tu estadía. Por ejemplo: 'Quiero reservar del 15 al 20 de diciembre'",
                'reserva_fechas_invalidas' => "❌ La fecha de salida debe ser posterior a la fecha de llegada.",
                'reserva_fecha_pasada' => "❌ No puedes reservar para fechas pasadas."
            ],
            'en' => [
                'no_info_hotel' => "I couldn't find information for '$parametro'. Could you verify the hotel name?",
                'no_info_general' => "I couldn't find any information matching your search.",
                'error_general' => "Sorry, there was an error processing your request: ",
                'reserva_sin_sesion' => "❌ To make a reservation you need to log in. Please register or log in first.",
                'reserva_sin_habitacion' => "❌ I couldn't identify which room you want to reserve. Please specify the room number or select it from the carousel.",
                'reserva_sin_fechas' => "📅 Please specify your stay dates. For example: 'I want to book from December 15th to 20th'",
                'reserva_fechas_invalidas' => "❌ The check-out date must be after the check-in date.",
                'reserva_fecha_pasada' => "❌ You cannot book for past dates."
            ]
        ];

        $texto = $textos[$this->idiomaActual][$clave] ?? $textos['es'][$clave] ?? $clave;

        if ($parametro) {
            $texto = str_replace('$parametro', $parametro, $texto);
        }

        return $texto;
    }

    // Método para mensajes de error según idioma
    private function getErrorMessage($mensajeError)
    {
        return $this->getIdiomaText('error_general') . $mensajeError;
    }

    private function analizarIntencion($consulta)
    {
        $consulta = strtolower($consulta);

        // Primero detectar consultas sobre pasos/procedimientos
        if (
            strpos($consulta, 'pasos') !== false ||
            strpos($consulta, 'cómo') !== false ||
            strpos($consulta, 'como') !== false ||
            strpos($consulta, 'procedimiento') !== false ||
            strpos($consulta, 'proceso') !== false ||
            strpos($consulta, 'instrucciones') !== false ||
            strpos($consulta, 'qué debo hacer') !== false ||
            strpos($consulta, 'que debo hacer') !== false ||
            strpos($consulta, 'steps') !== false ||
            strpos($consulta, 'how to') !== false ||
            strpos($consulta, 'what should i do') !== false
        ) {

            // Si es una consulta sobre pasos/procedimientos, es general
            return 'general';
        }

        // Detectar ver reservas (debe estar ANTES de hacer_reserva)
        if (
            strpos($consulta, 'mis reservas') !== false ||
            strpos($consulta, 'ver reservas') !== false ||
            strpos($consulta, 'historial de reservas') !== false ||
            strpos($consulta, 'reservas realizadas') !== false ||
            strpos($consulta, 'mis reservaciones') !== false ||
            strpos($consulta, 'ver mis reservas') !== false ||
            strpos($consulta, 'listar reservas') !== false ||
            strpos($consulta, 'mostrar reservas') !== false ||
            strpos($consulta, 'my reservations') !== false ||
            strpos($consulta, 'view reservations') !== false ||
            strpos($consulta, 'booking history') !== false ||
            strpos($consulta, 'my bookings') !== false ||
            strpos($consulta, 'show my reservations') !== false
        ) {
            return 'ver_reservas';
        }

        // Detectar intención de reserva ESPECÍFICA (debe ser más específica)
        // Solo si incluye verbos de acción específicos o menciona fechas/tiempos
        if ((strpos($consulta, 'quiero reservar') !== false &&
                (strpos($consulta, 'habitación') !== false || strpos($consulta, 'room') !== false)) ||
            (strpos($consulta, 'deseo reservar') !== false &&
                (strpos($consulta, 'habitación') !== false || strpos($consulta, 'room') !== false)) ||
            (strpos($consulta, 'hacer reserva') !== false &&
                (strpos($consulta, 'para') !== false || strpos($consulta, 'del') !== false || strpos($consulta, 'from') !== false)) ||
            (strpos($consulta, 'confirmar reserva') !== false &&
                (strpos($consulta, 'habitación') !== false || strpos($consulta, 'room') !== false)) ||
            (strpos($consulta, 'reservar la habitación') !== false) ||
            (strpos($consulta, 'reservar habitación') !== false) ||
            (strpos($consulta, 'book the room') !== false) ||
            (strpos($consulta, 'make a reservation') !== false &&
                (strpos($consulta, 'for') !== false || strpos($consulta, 'room') !== false)) ||
            (strpos($consulta, 'want to book') !== false &&
                (strpos($consulta, 'room') !== false || strpos($consulta, 'from') !== false))
        ) {
            return 'hacer_reserva';
        }

        // Detectar intención de carrusel de hoteles
        if (
            strpos($consulta, 'hotel') !== false ||
            strpos($consulta, 'alojamiento') !== false ||
            strpos($consulta, 'hospedaje') !== false ||
            strpos($consulta, 'hostal') !== false ||
            strpos($consulta, 'residencia') !== false ||
            strpos($consulta, 'carrusel') !== false ||
            strpos($consulta, 'carousel') !== false ||
            strpos($consulta, 'mostrar') !== false ||
            strpos($consulta, 'show') !== false ||
            strpos($consulta, 'display') !== false ||
            strpos($consulta, 'ver hoteles') !== false ||
            strpos($consulta, 'see hotels') !== false ||
            strpos($consulta, 'disponibles') !== false ||
            strpos($consulta, 'available') !== false
        ) {
            return 'buscar_hoteles_carrusel';
        }

        // Detectar intención de carrusel de habitaciones
        if (
            strpos($consulta, 'habitación') !== false ||
            strpos($consulta, 'habitaciones') !== false ||
            strpos($consulta, 'cuarto') !== false ||
            strpos($consulta, 'room') !== false ||
            strpos($consulta, 'rooms') !== false ||
            strpos($consulta, 'alojarme') !== false ||
            strpos($consulta, 'quedarme') !== false ||
            strpos($consulta, 'stay') !== false
        ) {
            return 'buscar_habitaciones_carrusel';
        }

        // Detectar servicios específicos de hotel
        if (
            strpos($consulta, 'servicio') !== false ||
            strpos($consulta, 'service') !== false ||
            strpos($consulta, 'wifi') !== false ||
            strpos($consulta, 'desayuno') !== false ||
            strpos($consulta, 'breakfast') !== false ||
            strpos($consulta, 'piscina') !== false ||
            strpos($consulta, 'pool') !== false ||
            strpos($consulta, 'estacionamiento') !== false ||
            strpos($consulta, 'parking') !== false ||
            strpos($consulta, 'incluye') !== false ||
            strpos($consulta, 'includes') !== false
        ) {
            return 'consultar_servicios';
        }

        // Detectar normas específicas de hotel
        if (
            strpos($consulta, 'norma') !== false ||
            strpos($consulta, 'regla') !== false ||
            strpos($consulta, 'rule') !== false ||
            strpos($consulta, 'política') !== false ||
            strpos($consulta, 'policy') !== false ||
            strpos($consulta, 'check-in') !== false ||
            strpos($consulta, 'check-out') !== false ||
            strpos($consulta, 'horario') !== false ||
            strpos($consulta, 'schedule') !== false
        ) {
            return 'consultar_normas';
        }

        return 'general';
    }

    private function obtenerDatosContexto($intencion, $consulta, $idUsuario = null)
    {
        switch ($intencion) {
            case 'buscar_hoteles_carrusel':
                $ubicacion = $this->extraerUbicacion($consulta);
                $hoteles = $this->hotelManager->obtenerHotelesParaCarrusel(['comunidad' => $ubicacion]);
                return [
                    'tipo' => 'hoteles_carrusel',
                    'datos' => $hoteles,
                    'total_hoteles' => count($hoteles),
                    'ubicacion_buscada' => $ubicacion
                ];

            case 'buscar_habitaciones_carrusel':
                $hotelInfo = $this->extraerHotelInfo($consulta);

                // Si no se encontró un hotel específico, mostrar todos
                if (!$hotelInfo['id']) {
                    $habitaciones = $this->hotelManager->obtenerHabitacionesParaCarrusel();
                    return [
                        'tipo' => 'habitaciones_carrusel',
                        'datos' => $habitaciones,
                        'total_habitaciones' => count($habitaciones),
                        'hotel_id' => null,
                        'hotel_nombre' => null
                    ];
                }

                // Obtener solo las habitaciones del hotel específico
                $habitaciones = $this->hotelManager->obtenerHabitacionesParaCarrusel($hotelInfo['id']);
                return [
                    'tipo' => 'habitaciones_carrusel',
                    'datos' => $habitaciones,
                    'total_habitaciones' => count($habitaciones),
                    'hotel_id' => $hotelInfo['id'],
                    'hotel_nombre' => $hotelInfo['nombre']
                ];

            case 'consultar_servicios':
                $hotelInfo = $this->extraerHotelInfo($consulta);

                if (!$hotelInfo['id']) {
                    return [
                        'tipo' => 'servicios',
                        'datos' => [],
                        'total_servicios' => 0,
                        'hotel_id' => null,
                        'hotel_nombre' => null
                    ];
                }

                $servicios = $this->hotelManager->obtenerServiciosHotel($hotelInfo['id']);
                return [
                    'tipo' => 'servicios',
                    'datos' => $servicios,
                    'total_servicios' => count($servicios),
                    'hotel_id' => $hotelInfo['id'],
                    'hotel_nombre' => $hotelInfo['nombre']
                ];

            case 'consultar_normas':
                $hotelInfo = $this->extraerHotelInfo($consulta);

                if (!$hotelInfo['id']) {
                    return [
                        'tipo' => 'normas',
                        'datos' => [],
                        'total_normas' => 0,
                        'hotel_id' => null,
                        'hotel_nombre' => null
                    ];
                }

                $normas = $this->hotelManager->obtenerNormasHotel($hotelInfo['id']);
                return [
                    'tipo' => 'normas',
                    'datos' => $normas,
                    'total_normas' => count($normas),
                    'hotel_id' => $hotelInfo['id'],
                    'hotel_nombre' => $hotelInfo['nombre']
                ];

            case 'ver_reservas':
                if (!$idUsuario) {
                    return [
                        'tipo' => 'reservas',
                        'datos' => [],
                        'total_reservas' => 0,
                        'mensaje' => 'Necesitas iniciar sesión para ver tus reservas'
                    ];
                }

                $reservas = $this->hotelManager->obtenerReservasUsuario($idUsuario);
                return [
                    'tipo' => 'reservas',
                    'datos' => $reservas,
                    'total_reservas' => count($reservas),
                    'usuario_id' => $idUsuario
                ];

            case 'hacer_reserva':
                $infoReserva = $this->extraerInfoReserva($consulta);
                return [
                    'tipo' => 'proceso_reserva',
                    'info_reserva' => $infoReserva,
                    'usuario_id' => $idUsuario
                ];

            default:
                // Para consultas generales sobre reservas, proporcionar información útil
                if (
                    strpos(strtolower($consulta), 'reserva') !== false ||
                    strpos(strtolower($consulta), 'reservacion') !== false ||
                    strpos(strtolower($consulta), 'booking') !== false
                ) {
                    return [
                        'tipo' => 'informacion_reservas',
                        'pasos_reserva' => [
                            '1. Buscar hoteles disponibles',
                            '2. Seleccionar habitación del carrusel',
                            '3. Especificar fechas de estadía',
                            '4. Iniciar sesión o registrarse',
                            '5. Confirmar la reserva'
                        ],
                        'requisitos' => [
                            'Debes tener una cuenta',
                            'Especificar número de habitación',
                            'Definir fechas de check-in y check-out'
                        ],
                        'comunidades_disponibles' => $this->hotelManager->obtenerComunidades(),
                        'total_habitaciones_disponibles' => count($this->hotelManager->obtenerHabitacionesDisponibles())
                    ];
                }

                return [
                    'tipo' => 'informacion_general',
                    'comunidades_disponibles' => $this->hotelManager->obtenerComunidades(),
                    'total_habitaciones_disponibles' => count($this->hotelManager->obtenerHabitacionesDisponibles())
                ];
        }
    }

    private function construirContexto($datos, $intencion)
    {
        $contexto = json_encode($datos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        // Agregar información específica según el tipo
        if ($this->idiomaActual === 'en') {
            $contexto .= "\n\nCURRENCY INFORMATION:";
            $contexto .= "\n- Prices are shown in USD ($) and BOB (Bs)";
            $contexto .= "\n- Approximate exchange rate: 1 USD = 6.96 BOB";
            $contexto .= "\n- Always show prices in both currencies";

            if ($intencion === 'hacer_reserva' || $intencion === 'reserva_exitosa') {
                $contexto .= "\n\nRESERVATION INFORMATION:";
                $contexto .= "\n- Reservations require hotel confirmation";
                $contexto .= "\n- Payment can be made at the establishment";
                $contexto .= "\n- Cancellation policy: 24 hours before check-in";
            } elseif ($datos['tipo'] === 'informacion_reservas') {
                $contexto .= "\n\nRESERVATION PROCESS INFORMATION:";
                $contexto .= "\n- You are explaining how to make a reservation";
                $contexto .= "\n- List the steps clearly and concisely";
                $contexto .= "\n- Mention the requirements (account, dates, room number)";
                $contexto .= "\n- Encourage the user to search for hotels first";
                $contexto .= "\n- Do not ask for specific reservation details yet";
            }

            // AGREGAR PARA GENERAL: Instrucción para evitar saludos
            if ($intencion === 'general') {
                $contexto .= "\n\nRESPONSE GUIDELINES:";
                $contexto .= "\n- Do not include greetings like 'Hello', 'Hi', 'Hello again'";
                $contexto .= "\n- Respond directly to the user's query";
                $contexto .= "\n- Be concise and informative";
            }
        } else {
            $contexto .= "\n\nINFORMACIÓN DE MONEDAS:";
            $contexto .= "\n- Los precios se muestran en USD ($) y BOB (Bs)";
            $contexto .= "\n- Tasa de cambio aproximada: 1 USD = 6.96 BOB";
            $contexto .= "\n- Siempre muestra precios en ambas monedas";

            if ($intencion === 'hacer_reserva' || $intencion === 'reserva_exitosa') {
                $contexto .= "\n\nINFORMACIÓN DE RESERVAS:";
                $contexto .= "\n- Las reservas requieren confirmación del hotel";
                $contexto .= "\n- El pago puede realizarse en el establecimiento";
                $contexto .= "\n- Política de cancelación: 24 horas antes del check-in";
            } elseif ($datos['tipo'] === 'informacion_reservas') {
                $contexto .= "\n\nINFORMACIÓN DEL PROCESO DE RESERVA:";
                $contexto .= "\n- Estás explicando cómo hacer una reserva";
                $contexto .= "\n- Enumera los pasos de manera clara y concisa";
                $contexto .= "\n- Menciona los requisitos (cuenta, fechas, número de habitación)";
                $contexto .= "\n- Sugiere al usuario buscar hoteles primero";
                $contexto .= "\n- No solicites detalles específicos de reserva todavía";
            }

            // AGREGAR PARA GENERAL: Instrucción para evitar saludos
            if ($intencion === 'general') {
                $contexto .= "\n\nDIRECTRICES DE RESPUESTA:";
                $contexto .= "\n- No incluyas saludos como 'Hola', 'Hola de nuevo', '¡Hola!'";
                $contexto .= "\n- Responde directamente a la consulta del usuario";
                $contexto .= "\n- Sé conciso e informativo";
            }
        }

        return $contexto;
    }

    // Método para extraer información de reserva
    private function extraerInfoReserva($consulta)
    {
        $info = [
            'id_habitacion' => null,
            'fecha_inicio' => null,
            'fecha_fin' => null,
            'numero_habitacion' => null
        ];

        // Extraer número de habitación
        if (preg_match('/habitación\s+(\d+)/i', $consulta, $matches)) {
            $info['numero_habitacion'] = $matches[1];
            // Buscar el ID de la habitación por número
            $info['id_habitacion'] = $this->obtenerIdHabitacionPorNumero($matches[1]);
        }

        // También detectar "room" en inglés
        if (preg_match('/room\s+(\d+)/i', $consulta, $matches)) {
            $info['numero_habitacion'] = $matches[1];
            $info['id_habitacion'] = $this->obtenerIdHabitacionPorNumero($matches[1]);
        }

        // Extraer fechas (formato: del 15 al 20 de diciembre)
        if (preg_match('/del\s+(\d+)\s+al\s+(\d+)\s+de\s+([a-z]+)/i', $consulta, $matches)) {
            $diaInicio = $matches[1];
            $diaFin = $matches[2];
            $mes = $matches[3];

            $mesNumero = $this->convertirMesANumero($mes);
            $año = date('Y');

            $info['fecha_inicio'] = "$año-$mesNumero-$diaInicio";
            $info['fecha_fin'] = "$año-$mesNumero-$diaFin";
        }

        // Extraer fechas (formato: 15/12 al 20/12)
        if (preg_match('/(\d{1,2}\/\d{1,2})\s+al\s+(\d{1,2}\/\d{1,2})/i', $consulta, $matches)) {
            $fechaInicio = DateTime::createFromFormat('d/m', $matches[1]);
            $fechaFin = DateTime::createFromFormat('d/m', $matches[2]);

            if ($fechaInicio && $fechaFin) {
                $año = date('Y');
                $info['fecha_inicio'] = $fechaInicio->format("$año-m-d");
                $info['fecha_fin'] = $fechaFin->format("$año-m-d");
            }
        }

        // Extraer fechas en inglés (from December 15 to 20)
        if (preg_match('/from\s+([a-z]+)\s+(\d+)\s+to\s+(\d+)/i', $consulta, $matches)) {
            $mes = $matches[1];
            $diaInicio = $matches[2];
            $diaFin = $matches[3];

            $mesNumero = $this->convertirMesANumero($mes);
            $año = date('Y');

            $info['fecha_inicio'] = "$año-$mesNumero-$diaInicio";
            $info['fecha_fin'] = "$año-$mesNumero-$diaFin";
        }

        return $info;
    }

    // Método para obtener ID de habitación por número
    private function obtenerIdHabitacionPorNumero($numeroHabitacion)
    {
        $sql = "SELECT id_habitacion FROM habitaciones WHERE numero_habitacion = ? AND activo = 1 LIMIT 1";
        $db = Database::getConnection();
        $stmt = $db->prepare($sql);
        $stmt->bind_param("s", $numeroHabitacion);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row ? $row['id_habitacion'] : null;
    }

    // Método para convertir mes en español/inglés a número
    private function convertirMesANumero($mes)
    {
        $meses = [
            // Español
            'enero' => '01',
            'febrero' => '02',
            'marzo' => '03',
            'abril' => '04',
            'mayo' => '05',
            'junio' => '06',
            'julio' => '07',
            'agosto' => '08',
            'septiembre' => '09',
            'octubre' => '10',
            'noviembre' => '11',
            'diciembre' => '12',
            // English
            'january' => '01',
            'february' => '02',
            'march' => '03',
            'april' => '04',
            'may' => '05',
            'june' => '06',
            'july' => '07',
            'august' => '08',
            'september' => '09',
            'october' => '10',
            'november' => '11',
            'december' => '12',
            // Abreviaciones
            'jan' => '01',
            'feb' => '02',
            'mar' => '03',
            'apr' => '04',
            'jun' => '06',
            'jul' => '07',
            'aug' => '08',
            'sep' => '09',
            'oct' => '10',
            'nov' => '11',
            'dec' => '12'
        ];

        $mes = strtolower(trim($mes));
        return $meses[$mes] ?? date('m');
    }

    private function extraerUbicacion($consulta)
    {
        $comunidades = $this->hotelManager->obtenerComunidades();

        foreach ($comunidades as $comunidad) {
            if (strpos(strtolower($consulta), strtolower($comunidad)) !== false) {
                return $comunidad;
            }
        }

        return '';
    }

    private function extraerHotelInfo($consulta)
    {
        // Lista de palabras a excluir en ambos idiomas
        $excluir = [
            'el',
            'la',
            'los',
            'las',
            'de',
            'del',
            'en',
            'y',
            'con',
            'para',
            'por',
            'sin',
            'sobre',
            'hotel',
            'hostal',
            'residencia',
            'hospedaje',
            'alojamiento',
            'sus',
            'tus',
            'mis',
            'nuestras',
            'the',
            'a',
            'an',
            'in',
            'on',
            'at',
            'for',
            'with',
            'to',
            'of',
            'and',
            'or',
            'but'
        ];

        $palabras = explode(' ', strtolower($consulta));
        $palabrasFiltradas = array_diff($palabras, $excluir);

        // Buscar nombres de hoteles en la consulta
        $hoteles = $this->hotelManager->buscarHoteles();

        foreach ($hoteles as $hotel) {
            $nombreHotel = strtolower($hotel['nombre']);

            // Verificar si el nombre completo del hotel está en la consulta
            if (strpos(strtolower($consulta), $nombreHotel) !== false) {
                return [
                    'id' => $hotel['id_hotel'],
                    'nombre' => $hotel['nombre']
                ];
            }

            // Verificar palabra por palabra (solo palabras de más de 3 caracteres)
            foreach ($palabrasFiltradas as $palabra) {
                if (strlen($palabra) > 3 && strpos($nombreHotel, $palabra) !== false) {
                    return [
                        'id' => $hotel['id_hotel'],
                        'nombre' => $hotel['nombre']
                    ];
                }
            }
        }

        // Si no se encuentra un hotel específico
        return [
            'id' => null,
            'nombre' => null
        ];
    }
}
