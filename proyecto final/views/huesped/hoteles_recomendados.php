<?php
include_once '../../controllers/demandaController.php';

$jsonPath = '../../herramientas/json/reservas_simuladas.json';
$demanda = obtenerDemandaDesdeJSON($jsonPath);

define('UMBRAL_DEMANDA_ALTA', 150);

$hoteles = [
    1 => [
        "nombre" => "Hostal Inti Wayra",
        "imagen" => "6841326faf2f2.jpg",
        "habitacion_popular" => "matrimonial"
    ],
    4 => [
        "nombre" => "Hotel Kantuta",
        "imagen" => "6841409b41d65.jpg",
        "habitacion_popular" => "cuadruple"
    ]
];
?>

<style>
.card-hotel {
    border: none;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.04);
    transition: all 0.2s ease-in-out;
    border-radius: 12px;
    font-size: 0.9rem;
}
.card-hotel:hover {
    transform: translateY(-4px);
    box-shadow: 0 5px 16px rgba(0, 0, 0, 0.08);
}
.hotel-img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 12px 12px 0 0;
}
.badge-habitacion {
    font-size: 0.8rem;
    padding: 0.35rem 0.6rem;
    border-radius: 20px;
}
.card-title {
    font-size: 1.05rem;
}
.card-text {
    margin-bottom: 0.5rem;
}
</style>

<div class="container mt-4 mb-4">
    <h4 class="text-primary mb-3">
        <i class="bi bi-calendar-week"></i> ¿A dónde ir estas vacaciones de invierno?
    </h4>

    <div class="row">
        <?php foreach ($hoteles as $id_hotel => $info): 
            $nombre = $info['nombre'];
            $imagen = $info['imagen'];
            $habitacionPopular = $info['habitacion_popular'];
            $total = $demanda[$id_hotel] ?? 0;
            $demandaAlta = $total >= UMBRAL_DEMANDA_ALTA;
        ?>
            <div class="col-md-6 mb-3">
                <div class="card card-hotel h-100">
                    <img src="../../img/hoteles/<?php echo $imagen; ?>" alt="<?php echo $nombre; ?>" class="hotel-img">
                    <div class="card-body py-3 px-3">
                        <h5 class="card-title"><?php echo $nombre; ?></h5>
                        <p class="card-text text-muted mb-1">
                            <?php if ($demandaAlta): ?>
                                <span class="text-warning"><strong>Alta demanda:</strong></span>
                                <?php echo $total; ?> reservas en julio anteriores.
                            <?php else: ?>
                                <span class="text-success"><strong>Demanda moderada:</strong></span>
                                <?php echo $total; ?> reservas históricas.
                            <?php endif; ?>
                        </p>
                        <p class="card-text">
                            Habitación más reservada:
                            <span class="badge bg-light text-dark border badge-habitacion">
                                <?php echo ucfirst($habitacionPopular); ?>
                            </span>
                        </p>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-stars text-primary"></i>
                            Perfecto para tus vacaciones: buena atención y ubicación.
                        </p>
                    </div>
                    <div class="card-footer bg-transparent border-0 text-end py-2 px-3">
                        <a href="hotel.php?id_hotel=<?php echo $id_hotel; ?>" class="btn btn-outline-primary btn-sm">Ver hotel</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
