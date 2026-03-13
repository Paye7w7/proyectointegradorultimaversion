<?php
// Verificar si la sesión está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --color-primary: #F2CF1D;
            --color-secondary: #F28C0F;
            --color-accent: #D96F32;
            --color-dark: #8C2703;
            --color-darker: #591902;
            --color-light: #FFF8E7;
            --color-white: #FFFFFF;
            --color-gray-light: #f8f9fa;
            --color-shadow: rgba(89, 25, 2, 0.25);
            --color-border: rgba(217, 111, 50, 0.2);
        }

        /* Estilos personalizados para el navbar */
        .navbar-custom {
            background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 50%, var(--color-accent) 100%) !important;
            box-shadow: 0 6px 25px var(--color-shadow);
            border-bottom: none;
            padding: 1rem 0;
            font-family: 'Montserrat', sans-serif;
            position: relative;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700 !important;
            font-size: 1.8rem !important;
            color: var(--color-light) !important;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.3);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand:hover {
            color: var(--color-primary) !important;
            transform: translateY(-2px);
        }

        .brand-icon {
            font-size: 1.5rem;
            color: var(--color-primary);
        }

        .navbar-nav .nav-link {
            color: var(--color-light) !important;
            font-weight: 500;
            padding: 0.6rem 1.2rem !important;
            margin: 0 0.3rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
        }

        .navbar-nav .nav-link i {
            font-size: 1.1rem;
            transition: transform 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background: rgba(242, 207, 29, 0.15);
            color: var(--color-primary) !important;
            transform: translateY(-1px);
        }

        .navbar-nav .nav-link:hover i {
            transform: scale(1.1);
        }

        .nav-link.active {
            background: rgba(242, 207, 29, 0.2);
            color: var(--color-primary) !important;
            border: 1px solid rgba(242, 207, 29, 0.3);
        }

        .navbar-nav .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
            transition: all 0.3s ease;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .navbar-nav .nav-link:hover::before {
            width: 70%;
        }

        .dropdown-toggle::after {
            color: var(--color-primary);
            margin-left: 0.5rem;
            transition: transform 0.3s ease;
        }

        .dropdown-toggle:hover::after {
            transform: rotate(180deg);
        }

        .dropdown-menu {
            background: var(--color-white);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(89, 25, 2, 0.15);
            padding: 0.8rem 0;
            margin-top: 0.8rem;
            border: 1px solid var(--color-border);
            animation: dropdownFadeIn 0.3s ease;
        }

        @keyframes dropdownFadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            color: var(--color-darker) !important;
            padding: 0.8rem 1.8rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border-radius: 8px;
            margin: 0.1rem 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-size: 0.95rem;
        }

        .dropdown-item i {
            width: 20px;
            text-align: center;
            color: var(--color-accent);
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, var(--color-accent), var(--color-dark));
            color: var(--color-light) !important;
            transform: translateX(8px);
            box-shadow: 0 4px 12px rgba(217, 111, 50, 0.3);
        }

        .dropdown-item:hover i {
            color: var(--color-light);
        }

        .dropdown-divider {
            border-color: rgba(217, 111, 50, 0.2);
            margin: 0.8rem 1.2rem;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .nav-user:hover {
            background: rgba(242, 207, 29, 0.2);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--color-primary), var(--color-secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-darker);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .navbar-toggler {
            border: 2px solid var(--color-primary);
            padding: 0.5rem 0.7rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .navbar-toggler:hover {
            background: rgba(242, 207, 29, 0.1);
            transform: scale(1.05);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 0.25rem rgba(242, 207, 29, 0.25);
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23F2CF1D' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='m4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Animación de entrada del navbar */
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .navbar-custom {
            animation: slideInDown 0.5s ease-out;
        }

        /* Responsive improvements */
        @media (max-width: 991.98px) {
            .navbar-nav {
                padding: 1.5rem 0;
                background: linear-gradient(135deg, var(--color-darker), var(--color-dark));
                border-radius: 15px;
                margin-top: 1rem;
                padding: 1.5rem;
                box-shadow: 0 10px 30px rgba(89, 25, 2, 0.3);
            }

            .navbar-nav .nav-link {
                margin: 0.5rem 0;
                text-align: left;
                justify-content: flex-start;
                padding: 0.8rem 1.5rem !important;
                border-radius: 10px;
            }

            .nav-user {
                margin-top: 1rem;
                justify-content: center;
            }

            .dropdown-menu {
                background: var(--color-dark);
                border-radius: 10px;
                margin: 0.5rem 1rem;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            }

            .dropdown-item {
                color: var(--color-light) !important;
            }

            .dropdown-item:hover {
                background: rgba(242, 207, 29, 0.2);
                color: var(--color-primary) !important;
                transform: translateX(5px);
            }

            .navbar-brand {
                font-size: 1.6rem !important;
            }
        }

        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1.4rem !important;
            }

            .brand-icon {
                font-size: 1.3rem;
            }

            .user-avatar {
                width: 32px;
                height: 32px;
                font-size: 0.8rem;
            }
        }

        /* Efecto de brillo en hover para enlaces principales */
        .nav-link-glow:hover {
            text-shadow: 0 0 8px rgba(242, 207, 29, 0.4);
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand nav-link-glow" href="../admin/index.php">
                <i class="bi bi-buildings-fill brand-icon"></i>
                Panel de control Alojate.
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAdmin" aria-controls="navbarNavAdmin" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAdmin">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link nav-link-glow" href="../admin/index.php">
                            <i class="bi bi-house"></i>
                            Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-glow" href="../admin/reservas_admin.php">
                            <i class="bi bi-calendar-check"></i>
                            Mis Reservas
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle nav-link-glow" href="#" id="adminDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-gear"></i>
                            Administración
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="adminDropdown">
                            <li>
                                <a class="dropdown-item" href="../admin/habitaciones.php">
                                    <i class="bi bi-door-open"></i>
                                    Habitaciones
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="../admin/equipamiento.php">
                                    <i class="bi bi-tools"></i>
                                    Equipamiento de hotel
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="../admin/normas.php">
                                    <i class="bi bi-journal-bookmark-fill"></i>
                                    Normas de Hotel
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="../admin/pagos.php">
                                    <i class="bi bi-credit-card"></i>
                                    Pagos
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="../admin/comentarios.php">
                                    <i class="bi bi-chat-text"></i>
                                    Comentarios
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item" href="../admin/galeria.php">
                                    <i class="bi bi-images"></i>
                                    Mi Galería
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="../admin/promociones.php">
                                    <i class="bi bi-percent"></i>
                                    Promociones
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['usuario'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle nav-user" href="#" id="navbarDropdownAdmin" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar">
                                    <?php
                                    $nombre = htmlspecialchars($_SESSION['usuario']['nombre']);
                                    echo strtoupper(substr($nombre, 0, 1));
                                    ?>
                                </div>
                                <span class="d-none d-lg-inline">
                                    <?php echo $nombre; ?>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownAdmin">
                                <li>
                                    <a class="dropdown-item" href="../admin/perfil.php">
                                        <i class="bi bi-person-circle"></i>
                                        Mi perfil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="../admin/ajustes.php">
                                        <i class="bi bi-sliders"></i>
                                        Configuración
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger" href="../../logout.php">
                                        <i class="bi bi-box-arrow-right"></i>
                                        Cerrar sesión
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

</body>

</html>