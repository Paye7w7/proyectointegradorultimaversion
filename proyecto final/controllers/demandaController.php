<?php
function obtenerDemandaDesdeJSON($jsonPath) {
    if (!file_exists($jsonPath)) {
        return [];
    }

    $contenido = file_get_contents($jsonPath);
    $reservas = json_decode($contenido, true);

    // Contar reservas por hotel en julio
    $demanda = [];

    foreach ($reservas as $reserva) {
        $mes = date('m', strtotime($reserva['fecha_inicio']));
        if ($mes == '07') {
            $id_hotel = $reserva['id_hotel'];
            if (!isset($demanda[$id_hotel])) {
                $demanda[$id_hotel] = 0;
            }
            $demanda[$id_hotel]++;
        }
    }

    return $demanda;
}
