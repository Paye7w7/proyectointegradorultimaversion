<?php
function obtenerDatosPagosDesdeJSON($jsonPath) {
    if (!file_exists($jsonPath)) {
        return [];
    }
    $contenido = file_get_contents($jsonPath);
    $datos = json_decode($contenido, true);

    // Inicializamos variables resumen
    $totalPagos = 0;
    $totalGanadoBs = 0.0;
    $conteoPorEstado = ['pagado' => 0, 'pendiente' => 0];
    $conteoPorMetodo = ['tarjeta' => 0, 'efectivo' => 0, 'transferencia' => 0];
    $conteoHab = [1 => 0, 2 => 0, 3 => 0]; // habitaciones: simple, matrimonial, doble

    foreach ($datos as $item) {
        $pago = $item['pago'];
        $reserva = $item['reserva'];

        if ($pago['activo'] != 1 || $reserva['activo'] != 1) {
            continue;
        }

        // Solo vacaciones de invierno (julio)
        $mes = date('m', strtotime($pago['fecha']));
        if ($mes != '07') {
            continue;
        }

        $totalPagos++;

        // Sumar monto (ya convertido en bs en JSON)
        // Usamos monto_total_bs directamente
        $totalGanadoBs += floatval($reserva['monto_total_bs']);

        // Contar estado
        $estado = $pago['estado'];
        if (isset($conteoPorEstado[$estado])) {
            $conteoPorEstado[$estado]++;
        }

        // Contar método
        $metodo = strtolower($pago['metodo_pago']);
        if (isset($conteoPorMetodo[$metodo])) {
            $conteoPorMetodo[$metodo]++;
        }

        // Contar tipo habitación
        $id_habitacion = $reserva['id_habitacion'];
        if (isset($conteoHab[$id_habitacion])) {
            $conteoHab[$id_habitacion]++;
        }
    }

    return [
        'total_pagos' => $totalPagos,
        'total_ganado_bs' => $totalGanadoBs,
        'pagos_por_estado' => $conteoPorEstado,
        'pagos_por_metodo' => $conteoPorMetodo,
        'habitacion_mas_reservada' => array_search(max($conteoHab), $conteoHab)
    ];
}
