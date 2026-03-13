<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Hoteles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --color-primary: #F2CF1D;
            --color-secondary: #F28C0F;
            --color-accent: #D96F32;
            --color-dark: #8C2703;
            --color-darker: #591902;
            --color-light: #FFF8E7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 50%, rgba(242, 207, 29, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(217, 111, 50, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .back-button {
            position: absolute;
            top: 2rem;
            left: 2rem;
            background: white;
            color: var(--color-dark);
            border: 2px solid var(--color-dark);
            border-radius: 12px;
            padding: 0.8rem 1.5rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            z-index: 10;
        }

        .back-button:hover {
            background: var(--color-dark);
            color: white;
            transform: translateX(-5px);
            box-shadow: 0 6px 20px rgba(140, 39, 3, 0.3);
        }

        .login-wrapper {
            position: relative;
            z-index: 5;
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }

        .login-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 600px;
        }

        .login-left {
            background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 50%, var(--color-accent) 100%);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        .login-left-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }

        .logo-icon {
            font-size: 5rem;
            color: var(--color-primary);
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.3));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        .logo-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .logo-subtitle {
            font-size: 1.1rem;
            font-weight: 300;
            color: var(--color-light);
            line-height: 1.6;
        }

        .login-right {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            margin-bottom: 2.5rem;
        }

        .login-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--color-darker);
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .login-description {
            color: #666;
            font-size: 0.95rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--color-darker);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 0.9rem 1rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control:focus {
            border-color: var(--color-secondary);
            box-shadow: 0 0 0 4px rgba(242, 140, 15, 0.1);
            background: white;
            outline: none;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 3rem;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 1rem;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
            color: var(--color-accent);
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .toggle-password:hover {
            color: var(--color-secondary);
            transform: translateY(-50%) scale(1.1);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-accent) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(242, 140, 15, 0.3);
            margin-top: 1rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(242, 140, 15, 0.4);
            background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-dark) 100%);
        }

        .alert {
            border-radius: 12px;
            border: none;
            padding: 1rem 1.2rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-size: 0.9rem;
        }

        .alert-danger {
            background: #ffe5e5;
            color: #c62828;
        }

        .alert i {
            font-size: 1.2rem;
        }

        .register-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e0e0e0;
        }

        .register-link p {
            color: #666;
            font-size: 0.95rem;
            margin: 0;
        }

        .register-link a {
            color: var(--color-secondary);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .register-link a:hover {
            color: var(--color-accent);
            text-decoration: underline;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--color-accent);
            font-size: 1.1rem;
        }

        .input-with-icon {
            padding-left: 3rem !important;
        }

        .input-group-custom {
            position: relative;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-left {
                padding: 2rem;
                min-height: 300px;
            }

            .logo-icon {
                font-size: 3.5rem;
            }

            .logo-title {
                font-size: 2rem;
            }

            .login-right {
                padding: 2rem;
            }

            .back-button {
                top: 1rem;
                left: 1rem;
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }

            .login-wrapper {
                padding: 1rem;
            }
        }

        @media (max-width: 576px) {
            .login-left {
                min-height: 250px;
            }

            .logo-icon {
                font-size: 3rem;
            }

            .logo-title {
                font-size: 1.8rem;
            }

            .logo-subtitle {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <a href="../../index.php" class="back-button">
        <i class="bi bi-arrow-left"></i>
        Volver al inicio
    </a>

    <div class="login-wrapper">
        <div class="login-container">
            <!-- Left Side - Branding -->
            <div class="login-left">
                <div class="login-left-content">
                    <i class="bi bi-building logo-icon"></i>
                    <h1 class="logo-title">Alojate.</h1>
                    <p class="logo-subtitle">Tu próxima experiencia inolvidable comienza aquí</p>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="login-right">
                <div class="login-header">
                    <h2 class="login-title">Bienvenido de nuevo</h2>
                    <p class="login-description">Ingresa tus credenciales para continuar</p>
                </div>

                <?php if (isset($_SESSION['error_login'])): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span><?php echo $_SESSION['error_login']; unset($_SESSION['error_login']); ?></span>
                    </div>
                <?php endif; ?>

                <form action="../../controllers/loginController.php" method="POST">
                    <div class="mb-3">
                        <label for="gmail" class="form-label">Correo electrónico</label>
                        <div class="input-group-custom">
                            <i class="bi bi-envelope-fill input-icon"></i>
                            <input type="email" class="form-control input-with-icon" id="gmail" name="gmail" placeholder="tu@email.com" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="contraseña" class="form-label">Contraseña</label>
                        <div class="password-wrapper">
                            <div class="input-group-custom">
                                <i class="bi bi-lock-fill input-icon"></i>
                                <input type="password" class="form-control input-with-icon" id="contraseña" name="contraseña" placeholder="Ingresa tu contraseña" required>
                                <button type="button" class="toggle-password" onclick="togglePassword()">
                                    <i class="bi bi-eye-slash" id="icono-ojo"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-login w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Iniciar Sesión
                    </button>
                </form>

                <div class="register-link">
                    <p>¿No tienes una cuenta? <a href="register.php">Regístrate aquí</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const input = document.getElementById('contraseña');
            const icono = document.getElementById('icono-ojo');
            if (input.type === "password") {
                input.type = "text";
                icono.classList.remove('bi-eye-slash');
                icono.classList.add('bi-eye');
            } else {
                input.type = "password";
                icono.classList.remove('bi-eye');
                icono.classList.add('bi-eye-slash');
            }
        }
    </script>
</body>

</html>