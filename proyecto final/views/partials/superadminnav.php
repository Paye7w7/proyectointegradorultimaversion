<style>
    /* Importar tipografía Montserrat */
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap');

    /* Variables CSS con tu paleta de colores */
    :root {
        --color-primary: #F2CF1D;
        --color-secondary: #F28C0F;
        --color-accent: #D96F32;
        --color-dark: #8C2703;
        --color-darker: #591902;
        --color-light: #FFF8E7;
        --shadow-navbar: 0 6px 25px rgba(89, 25, 2, 0.25);
        --transition-speed: 0.3s;
    }

    /* Iconos SVG como background images */
    .icon-hotel {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M18 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z'/%3E%3Cpolyline points='9 22 9 12 15 12 15 22'/%3E%3Cline x1='12' y1='6' x2='12' y2='12'/%3E%3C/svg%3E");
        width: 24px;
        height: 24px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 8px;
    }

    .icon-home {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z'/%3E%3Cpolyline points='9 22 9 12 15 12 15 22'/%3E%3C/svg%3E");
        width: 18px;
        height: 18px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 6px;
    }

    .icon-logs {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'/%3E%3Cpolyline points='14 2 14 8 20 8'/%3E%3Cline x1='16' y1='13' x2='8' y2='13'/%3E%3Cline x1='16' y1='17' x2='8' y2='17'/%3E%3Cpolyline points='10 9 9 9 8 9'/%3E%3C/svg%3E");
        width: 18px;
        height: 18px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 6px;
    }

    .icon-backup {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4'/%3E%3Cpolyline points='17 8 12 3 7 8'/%3E%3Cline x1='12' y1='3' x2='12' y2='15'/%3E%3C/svg%3E");
        width: 18px;
        height: 18px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 6px;
    }

    .icon-profile {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2'/%3E%3Ccircle cx='12' cy='7' r='4'/%3E%3C/svg%3E");
        width: 18px;
        height: 18px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 6px;
    }

    .icon-settings {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Ccircle cx='12' cy='12' r='3'/%3E%3Cpath d='M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z'/%3E%3C/svg%3E");
        width: 18px;
        height: 18px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 6px;
    }

    .icon-logout {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4'/%3E%3Cpolyline points='16 17 21 12 16 7'/%3E%3Cline x1='21' y1='12' x2='9' y2='12'/%3E%3C/svg%3E");
        width: 18px;
        height: 18px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 6px;
    }

    .icon-admin {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'/%3E%3C/svg%3E");
        width: 18px;
        height: 18px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 6px;
    }

    .icon-system {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='2' y='3' width='20' height='14' rx='2' ry='2'/%3E%3Cline x1='8' y1='21' x2='16' y2='21'/%3E%3Cline x1='12' y1='17' x2='12' y2='21'/%3E%3C/svg%3E");
        width: 18px;
        height: 18px;
        display: inline-block;
        vertical-align: middle;
        margin-right: 6px;
    }

    /* Estilos personalizados para el navbar */
    .navbar-custom {
        background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 50%, var(--color-accent) 100%) !important;
        box-shadow: var(--shadow-navbar);
        border-bottom: none;
        padding: 1rem 0;
        font-family: 'Montserrat', sans-serif;
        position: relative;
        z-index: 1000;
        transition: all var(--transition-speed) ease;
    }

    .navbar-brand {
        font-weight: 700 !important;
        font-size: 1.6rem !important;
        color: var(--color-light) !important;
        text-shadow: 2px 2px 4px rgba(89, 25, 2, 0.3);
        transition: all var(--transition-speed) ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .navbar-brand:hover {
        color: var(--color-primary) !important;
        transform: scale(1.05);
    }

    .navbar-nav .nav-link {
        color: var(--color-light) !important;
        font-weight: 600;
        padding: 0.6rem 1.2rem !important;
        margin: 0 0.2rem;
        border-radius: 30px;
        transition: all var(--transition-speed) ease;
        position: relative;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .navbar-nav .nav-link:hover {
        background: rgba(242, 207, 29, 0.15);
        color: var(--color-primary) !important;
        transform: translateY(-2px);
    }

    .navbar-nav .nav-link::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 2px;
        background: var(--color-primary);
        transition: all var(--transition-speed) ease;
        transform: translateX(-50%);
        border-radius: 2px;
    }

    .navbar-nav .nav-link:hover::before {
        width: 70%;
    }

    /* Dropdown */
    .dropdown-toggle {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .dropdown-toggle::after {
        color: var(--color-primary);
        margin-left: 0.3rem;
        border-top: 0.3em solid;
        border-right: 0.3em solid transparent;
        border-left: 0.3em solid transparent;
    }

    .dropdown-menu {
        background: rgba(255, 248, 231, 0.98);
        backdrop-filter: blur(12px);
        border: none;
        border-radius: 15px;
        box-shadow: 0 15px 35px rgba(89, 25, 2, 0.2);
        padding: 0.8rem 0;
        margin-top: 0.8rem;
        border: 1px solid rgba(242, 207, 29, 0.2);
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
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
        padding: 0.8rem 1.5rem;
        font-weight: 500;
        transition: all var(--transition-speed) ease;
        border-radius: 8px;
        margin: 0.2rem 0.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dropdown-item:hover {
        background: linear-gradient(135deg, var(--color-accent), var(--color-dark));
        color: var(--color-light) !important;
        transform: translateX(8px);
        padding-left: 1.8rem;
    }

    .dropdown-divider {
        border-color: rgba(89, 25, 2, 0.15);
        margin: 0.5rem 1rem;
    }

    /* Navbar toggler para móviles */
    .navbar-toggler {
        border: 2px solid var(--color-primary);
        padding: 0.5rem 0.7rem;
        border-radius: 10px;
        background: rgba(242, 207, 29, 0.1);
    }

    .navbar-toggler:focus {
        box-shadow: 0 0 0 0.25rem rgba(242, 207, 29, 0.25);
        outline: none;
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23F2CF1D' stroke-linecap='round' stroke-miterlimit='10' stroke-width='3' d='m4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        width: 1.5em;
        height: 1.5em;
    }

    /* Colores de iconos al hacer hover */
    .navbar-nav .nav-link:hover .icon-home,
    .navbar-nav .nav-link:hover .icon-system {
        filter: brightness(0) saturate(100%) invert(82%) sepia(91%) saturate(471%) hue-rotate(351deg) brightness(104%) contrast(101%);
    }

    .dropdown-item:hover .icon-logs,
    .dropdown-item:hover .icon-backup,
    .dropdown-item:hover .icon-profile,
    .dropdown-item:hover .icon-settings,
    .dropdown-item:hover .icon-logout,
    .dropdown-item:hover .icon-admin {
        filter: brightness(0) saturate(100%) invert(100%) sepia(100%) saturate(0%) hue-rotate(238deg) brightness(105%) contrast(101%);
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        .navbar-nav {
            padding-top: 1rem;
        }

        .navbar-nav .nav-link {
            margin: 0.2rem 0;
            padding: 0.8rem 1rem !important;
        }

        .dropdown-menu {
            background: rgba(255, 248, 231, 0.98);
            border-radius: 10px;
            margin: 0.5rem 0;
            border: 1px solid rgba(242, 140, 15, 0.2);
        }

        .dropdown-item:hover {
            transform: translateX(5px);
        }

        .icon-hotel {
            width: 20px;
            height: 20px;
            margin-right: 6px;
        }
    }

    /* Efecto de brillo sutil en hover */
    .navbar-nav .nav-link:hover,
    .dropdown-item:hover {
        box-shadow: 0 4px 12px rgba(242, 207, 29, 0.2);
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="../superadmin/landig.php">
            <span class="icon-hotel"></span>
            Superadmin Alojate.
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSuperAdmin" aria-controls="navbarSuperAdmin" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSuperAdmin">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../superadmin/landig.php">
                        <span class="icon-home"></span>
                        Inicio
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="gestionDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="icon-system"></span>
                        Gestión del Sistema
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="gestionDropdown">
                        <li>
                            <a class="dropdown-item" href="../superadmin/logs.php">
                                <span class="icon-logs"></span>
                                Registros del Sistema
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="../../backups/generar_backups.php">
                                <span class="icon-backup"></span>
                                Copias de Seguridad
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownSA" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="icon-admin"></span>
                        <?php echo htmlspecialchars($_SESSION['usuario']['nombre']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownSA">
                        <li>
                            <a class="dropdown-item" href="../superadmin/perfil.php">
                                <span class="icon-profile"></span>
                                Mi Perfil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="../superadmin/ajustes.php">
                                <span class="icon-settings"></span>
                                Configuración
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item text-danger fw-bold" href="../../logout.php">
                                <span class="icon-logout"></span>
                                Cerrar Sesión
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>