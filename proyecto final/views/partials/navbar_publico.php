<style>
/* Tipografías */
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;700&display=swap');

/* Variables de color */
:root {
    --color-primary: #F2CF1D;
    --color-secondary: #F28C0F;
    --color-accent: #D96F32;
    --color-dark: #8C2703;
    --color-darker: #591902;
    --color-light: #FFF8E7;
}

/* Estilos personalizados para el navbar */
.navbar-custom {
    background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 50%, var(--color-accent) 100%) !important;
    box-shadow: 0 6px 25px rgba(89, 25, 2, 0.25);
    border-bottom: none;
    padding: 1rem 0;
    font-family: 'Montserrat', sans-serif;
    position: relative;
    z-index: 1000;
}

.navbar-custom::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    
}

.navbar-brand {
    font-family: 'Playfair Display', serif !important;
    font-weight: 700 !important;
    font-size: 1.6rem !important;
    color: #ffffff !important;
    text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.4);
    transition: all 0.4s ease;
    display: flex;
    align-items: center;
    gap: 0.7rem;
    letter-spacing: 0.5px;
}

.navbar-brand i {
    font-size: 1.8rem;
    color: var(--color-primary);
    filter: drop-shadow(2px 2px 4px rgba(0, 0, 0, 0.3));
}

.navbar-brand:hover {
    color: var(--color-primary) !important;
    transform: translateY(-2px);
}

.navbar-brand:hover i {
    transform: rotate(10deg) scale(1.1);
    transition: all 0.3s ease;
}

.navbar-nav .nav-link {
    color: rgba(255, 255, 255, 0.95) !important;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 0.6rem 1.2rem !important;
    margin: 0 0.3rem;
    border-radius: 12px;
    transition: all 0.3s ease;
    position: relative;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.navbar-nav .nav-link i {
    font-size: 1.1rem;
    transition: all 0.3s ease;
}

.navbar-nav .nav-link:hover {
    background: rgba(255, 255, 255, 0.15);
    color: var(--color-primary) !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(242, 207, 29, 0.2);
}

.navbar-nav .nav-link:hover i {
    transform: scale(1.2);
    color: var(--color-primary);
}

.navbar-nav .nav-link::after {
    content: '';
    position: absolute;
    bottom: 5px;
    left: 50%;
    width: 0;
    height: 2px;
    background: var(--color-primary);
    transition: all 0.3s ease;
    transform: translateX(-50%);
    border-radius: 2px;
}

.navbar-nav .nav-link:hover::after {
    width: 70%;
}

/* Botones de acción */
.btn-login {
    background: transparent !important;
    color: white !important;
    border: 2px solid var(--color-primary) !important;
    font-weight: 600;
    padding: 0.6rem 1.5rem !important;
    border-radius: 12px;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.95rem;
}

.btn-login:hover {
    background: var(--color-primary) !important;
    color: var(--color-darker) !important;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(242, 207, 29, 0.4);
}

.btn-register {
    background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%) !important;
    color: var(--color-darker) !important;
    border: none !important;
    font-weight: 700;
    padding: 0.6rem 1.8rem !important;
    border-radius: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(242, 207, 29, 0.3);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.95rem;
}

.btn-register:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(242, 207, 29, 0.5);
    background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-accent) 100%) !important;
}

.navbar-toggler {
    border: 2px solid var(--color-primary);
    padding: 0.5rem 0.7rem;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
}

.navbar-toggler:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: var(--color-secondary);
    transform: scale(1.05);
}

.navbar-toggler:focus {
    box-shadow: 0 0 0 0.25rem rgba(242, 207, 29, 0.3);
}

.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23F2CF1D' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2.5' d='m4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    width: 1.8rem;
    height: 1.8rem;
}

/* Separador visual */
.nav-divider {
    width: 1px;
    height: 30px;
    background: rgba(255, 255, 255, 0.2);
    margin: 0 1rem;
}

/* Responsive improvements */
@media (max-width: 991.98px) {
    .navbar-nav {
        padding: 1.5rem 0;
    }

    .navbar-nav .nav-link {
        margin: 0.3rem 0;
        text-align: left;
        justify-content: flex-start;
    }

    .btn-login,
    .btn-register {
        width: 100%;
        justify-content: center;
        margin: 0.3rem 0;
    }

    .nav-divider {
        display: none;
    }

    .navbar-custom {
        padding: 0.8rem 0;
    }
}

@media (min-width: 992px) {
    .navbar-nav.ms-auto {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
}

/* Animación suave al cargar */
@keyframes slideDown {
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
    animation: slideDown 0.5s ease-out;
}
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="../../index.php">
            <i class="bi bi-building"></i>
            Alojate.
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublico" aria-controls="navbarPublico" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarPublico">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../../index.php">
                        <i class="bi bi-house-door-fill"></i>
                        Inicio
                    </a>
                </li>
            </ul>
            
            <ul class="navbar-nav ms-auto">
                <li class="nav-item me-2">
                    <a class="nav-link btn-login" href="/views/auth/login.php">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Iniciar sesión
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-register" href="/views/auth/register.php">
                        <i class="bi bi-person-plus-fill"></i>
                        Regístrate
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>