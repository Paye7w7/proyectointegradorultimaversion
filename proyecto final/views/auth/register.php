<?php
session_start();
if(isset($_SESSION['usuario'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Sistema de Hoteles</title>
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
            padding: 2rem 0;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 80% 20%, rgba(242, 207, 29, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 20% 80%, rgba(217, 111, 50, 0.1) 0%, transparent 50%);
            pointer-events: none;
        }

        .back-button {
            position: fixed;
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
            z-index: 1000;
        }

        .back-button:hover {
            background: var(--color-dark);
            color: white;
            transform: translateX(-5px);
            box-shadow: 0 6px 20px rgba(140, 39, 3, 0.3);
        }

        .register-wrapper {
            position: relative;
            z-index: 5;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .register-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            display: grid;
            grid-template-columns: 400px 1fr;
            min-height: 700px;
        }

        .register-left {
            background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 50%, var(--color-accent) 100%);
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .register-left::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: pulse 15s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1) rotate(0deg); opacity: 0.5; }
            50% { transform: scale(1.1) rotate(180deg); opacity: 0.8; }
        }

        .register-left-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
        }

        .logo-icon {
            font-size: 4rem;
            color: var(--color-primary);
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.3));
        }

        .logo-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            line-height: 1.3;
        }

        .logo-subtitle {
            font-size: 1rem;
            font-weight: 300;
            color: var(--color-light);
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .avatar-section {
            margin-top: 2rem;
        }

        .avatar-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            border: 4px solid var(--color-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
        }

        .avatar-preview:hover {
            transform: scale(1.05);
            border-color: var(--color-secondary);
        }

        .avatar-initials {
            font-size: 3rem;
            font-weight: 700;
            color: white;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .upload-label {
            cursor: pointer;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.7rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .upload-label:hover {
            background: var(--color-primary);
            color: var(--color-darker);
            border-color: var(--color-primary);
            transform: translateY(-2px);
        }

        .register-right {
            padding: 3rem;
            overflow-y: auto;
            max-height: 700px;
        }

        .register-header {
            margin-bottom: 2rem;
        }

        .register-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--color-darker);
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .register-description {
            color: #666;
            font-size: 0.95rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--color-darker);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: var(--color-accent);
            font-size: 1rem;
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
            z-index: 10;
        }

        .toggle-password:hover {
            color: var(--color-secondary);
            transform: translateY(-50%) scale(1.1);
        }

        .strength-section {
            margin-top: 0.8rem;
        }

        #strengthBar {
            height: 8px;
            width: 100%;
            background-color: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }

        #strengthBar div {
            height: 100%;
            width: 0;
            transition: all 0.4s ease;
            border-radius: 10px;
        }

        #strengthText {
            margin-top: 0.5rem;
            font-weight: 700;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-accent) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(242, 140, 15, 0.3);
            margin-top: 1.5rem;
        }

        .btn-register:hover {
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

        .login-link {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e0e0e0;
        }

        .login-link p {
            color: #666;
            font-size: 0.95rem;
            margin: 0;
        }

        .login-link a {
            color: var(--color-secondary);
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            color: var(--color-accent);
            text-decoration: underline;
        }

        .form-section {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            border: 2px solid #e8e8e8;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title i {
            color: var(--color-secondary);
        }

        input[type="file"] {
            display: none;
        }

        /* Scrollbar personalizado */
        .register-right::-webkit-scrollbar {
            width: 8px;
        }

        .register-right::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .register-right::-webkit-scrollbar-thumb {
            background: var(--color-accent);
            border-radius: 10px;
        }

        .register-right::-webkit-scrollbar-thumb:hover {
            background: var(--color-secondary);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .register-container {
                grid-template-columns: 1fr;
            }

            .register-left {
                padding: 2rem;
                min-height: 400px;
            }

            .register-right {
                max-height: none;
            }

            .logo-icon {
                font-size: 3.5rem;
            }

            .logo-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .register-wrapper {
                padding: 1rem;
            }

            .register-right {
                padding: 2rem;
            }

            .register-left {
                min-height: 350px;
            }

            .avatar-preview {
                width: 100px;
                height: 100px;
            }

            .avatar-initials {
                font-size: 2.5rem;
            }

            .back-button {
                top: 1rem;
                left: 1rem;
                padding: 0.6rem 1rem;
                font-size: 0.9rem;
            }

            .form-section {
                padding: 1rem;
            }
        }

        @media (max-width: 576px) {
            .register-title {
                font-size: 1.8rem;
            }

            .logo-title {
                font-size: 1.8rem;
            }

            .logo-icon {
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>
    <a href="../../index.php" class="back-button">
        <i class="bi bi-arrow-left"></i>
        Volver al inicio
    </a>

    <div class="register-wrapper">
        <div class="register-container">
            <!-- Left Side - Avatar & Branding -->
            <div class="register-left">
                <div class="register-left-content">
                    <i class="bi bi-person-circle logo-icon"></i>
                    <h1 class="logo-title">Únete a Nosotros</h1>
                    <p class="logo-subtitle">Crea tu cuenta y comienza tu experiencia</p>
                    
                    <div class="avatar-section">
                        <div class="avatar-preview" id="avatarPreview">
                            <div class="avatar-initials" id="avatarInitials">IN</div>
                        </div>
                        <label for="imagen" class="upload-label">
                            <i class="bi bi-camera-fill"></i>
                            Subir foto
                        </label>
                        <input type="file" id="imagen" name="imagen" accept="image/*">
                    </div>
                </div>
            </div>

            <!-- Right Side - Form -->
            <div class="register-right">
                <div class="register-header">
                    <h2 class="register-title">Crear Cuenta</h2>
                    <p class="register-description">Completa el formulario para registrarte</p>
                </div>

                <?php if(isset($_SESSION['error_registro'])): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span><?php echo $_SESSION['error_registro']; unset($_SESSION['error_registro']); ?></span>
                    </div>
                <?php endif; ?>

                <form action="../../controllers/registerController.php" method="POST" enctype="multipart/form-data">
                    <!-- Información Personal -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="bi bi-person-fill"></i>
                            Información Personal
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="nombre" class="form-label">
                                    <i class="bi bi-person"></i>
                                    Nombre
                                </label>
                                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Tu nombre" required>
                            </div>
                            <div class="col-md-6">
                                <label for="apellido_paterno" class="form-label">
                                    <i class="bi bi-person"></i>
                                    Apellido Paterno
                                </label>
                                <input type="text" class="form-control" id="apellido_paterno" name="apellido_paterno" placeholder="Apellido paterno" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="apellido_materno" class="form-label">
                                <i class="bi bi-person"></i>
                                Apellido Materno
                            </label>
                            <input type="text" class="form-control" id="apellido_materno" name="apellido_materno" placeholder="Apellido materno" required>
                        </div>
                    </div>

                    <!-- Información de Contacto -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="bi bi-envelope-fill"></i>
                            Información de Contacto
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label for="gmail" class="form-label">
                                    <i class="bi bi-at"></i>
                                    Correo Electrónico
                                </label>
                                <input type="email" class="form-control" id="gmail" name="gmail" placeholder="tu@email.com" required>
                            </div>
                            <div class="col-md-6">
                                <label for="telefono" class="form-label">
                                    <i class="bi bi-telephone"></i>
                                    Teléfono
                                </label>
                                <input type="tel" class="form-control" id="telefono" name="telefono" placeholder="+591 00000000">
                            </div>
                        </div>
                    </div>

                    <!-- Seguridad -->
                    <div class="form-section">
                        <div class="section-title">
                            <i class="bi bi-shield-lock-fill"></i>
                            Seguridad
                        </div>
                        <div class="mb-3">
                            <label for="contraseña" class="form-label">
                                <i class="bi bi-key"></i>
                                Contraseña
                            </label>
                            <div class="password-wrapper">
                                <input type="password" class="form-control" id="contraseña" name="contraseña" placeholder="Crea una contraseña segura" required>
                                <button type="button" class="toggle-password" onclick="togglePassword()">
                                    <i class="bi bi-eye-slash" id="icono-ojo"></i>
                                </button>
                            </div>
                            <div class="strength-section">
                                <div id="strengthBar"><div></div></div>
                                <div id="strengthText"></div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-register w-100">
                        <i class="bi bi-person-plus-fill me-2"></i>
                        Crear mi cuenta
                    </button>
                </form>

                <div class="login-link">
                    <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Actualizar iniciales dinámicamente
        document.getElementById('nombre').addEventListener('input', updateInitials);
        document.getElementById('apellido_paterno').addEventListener('input', updateInitials);
        
        function updateInitials() {
            const nombre = document.getElementById('nombre').value;
            const apellido = document.getElementById('apellido_paterno').value;
            let initials = '';
            
            if (nombre.length > 0) initials += nombre[0].toUpperCase();
            if (apellido.length > 0) initials += apellido[0].toUpperCase();
            
            document.getElementById('avatarInitials').textContent = initials || 'IN';
        }
        
        // Vista previa de imagen
        document.getElementById('imagen').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const preview = document.getElementById('avatarPreview');
                    preview.innerHTML = `<img src="${event.target.result}" style="width:100%; height:100%; object-fit:cover;">`;
                };
                reader.readAsDataURL(file);
            }
        });

        // Mostrar/ocultar contraseña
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

        // Barra de fortaleza de contraseña
        const contraseñaInput = document.getElementById('contraseña');
        const strengthBar = document.querySelector('#strengthBar div');
        const strengthText = document.getElementById('strengthText');

        contraseñaInput.addEventListener('input', function() {
            const val = contraseñaInput.value;
            let strength = 0;
            if (val.length >= 8) strength++;
            if (/[A-Z]/.test(val)) strength++;
            if (/[0-9]/.test(val)) strength++;
            if (/[\W]/.test(val)) strength++;

            switch (strength) {
                case 0:
                case 1:
                    strengthBar.style.width = '25%';
                    strengthBar.style.backgroundColor = '#dc3545';
                    strengthText.innerHTML = '<i class="bi bi-exclamation-triangle-fill"></i> Muy débil';
                    strengthText.style.color = '#dc3545';
                    break;
                case 2:
                    strengthBar.style.width = '50%';
                    strengthBar.style.backgroundColor = '#fd7e14';
                    strengthText.innerHTML = '<i class="bi bi-dash-circle-fill"></i> Débil';
                    strengthText.style.color = '#fd7e14';
                    break;
                case 3:
                    strengthBar.style.width = '75%';
                    strengthBar.style.backgroundColor = '#F28C0F';
                    strengthText.innerHTML = '<i class="bi bi-check-circle-fill"></i> Media';
                    strengthText.style.color = '#F28C0F';
                    break;
                case 4:
                    strengthBar.style.width = '100%';
                    strengthBar.style.backgroundColor = '#198754';
                    strengthText.innerHTML = '<i class="bi bi-shield-check"></i> Fuerte';
                    strengthText.style.color = '#198754';
                    break;
            }
        });
    </script>
</body>
</html>