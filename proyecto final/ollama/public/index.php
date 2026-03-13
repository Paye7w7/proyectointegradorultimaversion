<?php
session_start();

// Si no hay usuario en sesión, mostrar un navbar genérico
$usuarioLogueado = isset($_SESSION['usuario']);
// Si hay usuario logueado, obtener sus datos
if ($usuarioLogueado) {
    $usuario = $_SESSION['usuario'];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Importar tipografía Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>Asistente Virtual - Sistema de Hoteles</title>
    <style>
        :root {
            --color-primary: #F2CF1D;
            --color-secondary: #F28C0F;
            --color-accent: #D96F32;
            --color-dark: #8C2703;
            --color-darker: #591902;
            --color-light: #FFF8E7;
            --transition-speed: 0.3s;
            --shadow-light: 0 8px 25px rgba(89, 25, 2, 0.08);
            --shadow-medium: 0 12px 30px rgba(89, 25, 2, 0.15);
            --shadow-heavy: 0 15px 35px rgba(89, 25, 2, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: linear-gradient(135deg, var(--color-light) 0%, #F8F0E3 100%);
            min-height: 100vh;
            padding: 0px;
            color: var(--color-darker);
        }

        .chat-container {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            border-radius: 25px;
            box-shadow: var(--shadow-heavy);
            overflow: hidden;
            border: 1px solid rgba(242, 207, 29, 0.1);
        }

        .chat-header {
            background: linear-gradient(135deg, var(--color-darker) 0%, var(--color-dark) 50%, var(--color-accent) 100%);
            color: var(--color-light);
            padding: 25px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .chat-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23f2cf1d' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.1;
        }

        .chat-header h1 {
            font-size: 1.8em;
            margin-bottom: 8px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .chat-header p {
            opacity: 0.9;
            font-size: 0.95em;
            font-weight: 300;
            position: relative;
            z-index: 1;
        }

        .chat-box {
            height: 550px;
            padding: 25px;
            overflow-y: auto;
            background: linear-gradient(to bottom, #FFF8E7 0%, #ffffff 100%);
            position: relative;
        }

        .chat-box::-webkit-scrollbar {
            width: 8px;
        }

        .chat-box::-webkit-scrollbar-track {
            background: rgba(242, 207, 29, 0.1);
            border-radius: 10px;
        }

        .chat-box::-webkit-scrollbar-thumb {
            background: var(--color-primary);
            border-radius: 10px;
        }

        .message {
            margin: 18px 0;
            padding: 16px 22px;
            border-radius: 20px;
            max-width: 85%;
            line-height: 1.5;
            position: relative;
            animation: fadeIn 0.3s ease;
            font-size: 0.95rem;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .user-message {
            background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-dark) 100%);
            color: var(--color-light);
            margin-left: auto;
            border-bottom-right-radius: 5px;
            box-shadow: 0 4px 15px rgba(140, 39, 3, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .bot-message {
            background: white;
            color: var(--color-darker);
            border: 1px solid rgba(242, 207, 29, 0.2);
            margin-right: auto;
            border-bottom-left-radius: 5px;
            box-shadow: var(--shadow-light);
        }

        .input-container {
            display: flex;
            padding: 25px;
            background: white;
            border-top: 1px solid rgba(242, 207, 29, 0.2);
            position: relative;
        }

        input[type="text"] {
            flex: 1;
            padding: 16px 20px;
            border: 2px solid rgba(242, 207, 29, 0.3);
            border-radius: 30px;
            outline: none;
            font-size: 16px;
            font-family: 'Montserrat', sans-serif;
            color: var(--color-darker);
            background: var(--color-light);
            transition: all var(--transition-speed) ease;
        }

        input[type="text"]:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(242, 207, 29, 0.2);
        }

        input[type="text"]::placeholder {
            color: var(--color-accent);
            opacity: 0.6;
        }

        button {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: var(--color-darker);
            border: none;
            padding: 16px 30px;
            margin-left: 15px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            transition: all var(--transition-speed) ease;
            box-shadow: 0 4px 15px rgba(242, 207, 29, 0.3);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(242, 207, 29, 0.4);
        }

        button:disabled {
            background: linear-gradient(135deg, #cccccc 0%, #999999 100%);
            color: #666;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .typing-indicator {
            display: none;
            padding: 16px 22px;
            background: white;
            border: 1px solid rgba(242, 207, 29, 0.2);
            border-radius: 20px;
            margin: 18px 0;
            max-width: 100px;
            border-bottom-left-radius: 5px;
            box-shadow: var(--shadow-light);
        }

        .typing-dots {
            display: flex;
            gap: 6px;
        }

        .typing-dot {
            width: 10px;
            height: 10px;
            background: var(--color-primary);
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-dot:nth-child(2) {
            animation-delay: 0.2s;
            background: var(--color-secondary);
        }

        .typing-dot:nth-child(3) {
            animation-delay: 0.4s;
            background: var(--color-accent);
        }

        @keyframes typing {
            0%, 60%, 100% {
                transform: translateY(0);
            }
            30% {
                transform: translateY(-8px);
            }
        }

        .suggestions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            padding: 0 25px 25px;
            background: white;
            border-top: 1px solid rgba(242, 207, 29, 0.1);
        }

        .suggestion-btn {
            background: linear-gradient(135deg, var(--color-light) 0%, #FFF8E7 100%);
            border: 1px solid rgba(242, 207, 29, 0.3);
            padding: 10px 18px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all var(--transition-speed) ease;
            color: var(--color-darker);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .suggestion-btn:hover {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: var(--color-darker);
            border-color: var(--color-primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(242, 207, 29, 0.3);
        }

        .suggestion-btn i {
            font-size: 16px;
        }

        .chat-image {
            max-width: 220px;
            max-height: 165px;
            border-radius: 12px;
            margin: 8px 0;
            border: 2px solid rgba(242, 207, 29, 0.3);
            cursor: pointer;
            transition: transform var(--transition-speed) ease, box-shadow var(--transition-speed) ease;
            object-fit: cover;
        }

        .chat-image:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(89, 25, 2, 0.2);
        }

        .image-gallery {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 12px 0;
        }

        .image-modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(89, 25, 2, 0.95);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 90%;
            margin-top: 3%;
            border-radius: 15px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            animation: zoomIn 0.3s ease;
        }

        @keyframes zoomIn {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .close-modal {
            position: absolute;
            top: 25px;
            right: 45px;
            color: var(--color-light);
            font-size: 45px;
            font-weight: bold;
            cursor: pointer;
            transition: color var(--transition-speed) ease;
        }

        .close-modal:hover {
            color: var(--color-primary);
        }

        /* Estilos para el carrusel */
        .carousel-container {
            width: 100%;
            overflow-x: auto;
            padding: 20px 0;
            margin: 15px 0;
            scroll-behavior: smooth;
            position: relative;
        }

        .carousel-container::-webkit-scrollbar {
            height: 8px;
        }

        .carousel-container::-webkit-scrollbar-track {
            background: rgba(242, 207, 29, 0.1);
            border-radius: 10px;
        }

        .carousel-container::-webkit-scrollbar-thumb {
            background: var(--color-primary);
            border-radius: 10px;
        }

        .carousel {
            display: flex;
            gap: 20px;
            padding: 0 15px;
        }

        .carousel-item {
            min-width: 320px;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            transition: all var(--transition-speed) ease;
            cursor: pointer;
            border: 1px solid rgba(242, 207, 29, 0.1);
        }

        .carousel-item:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-medium);
            border-color: rgba(242, 207, 29, 0.3);
        }

        .carousel-image {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-bottom: 1px solid rgba(242, 207, 29, 0.1);
        }

        .carousel-content {
            padding: 20px;
        }

        .carousel-hotel-name {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 6px;
            color: var(--color-darker);
            line-height: 1.2;
        }

        .carousel-hotel-location {
            color: var(--color-accent);
            font-size: 14px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .carousel-hotel-info {
            font-size: 13px;
            color: var(--color-dark);
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .carousel-nav {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 15px;
        }

        .carousel-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(242, 207, 29, 0.3);
            cursor: pointer;
            transition: all var(--transition-speed) ease;
        }

        .carousel-dot.active {
            background: var(--color-primary);
            transform: scale(1.2);
        }

        .carousel-hotel-rating {
            color: var(--color-primary);
            font-size: 13px;
            margin: 8px 0;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .carousel-hotel-price {
            color: var(--color-accent);
            font-weight: 700;
            font-size: 16px;
            margin-top: 12px;
            padding: 8px 12px;
            background: rgba(242, 207, 29, 0.1);
            border-radius: 10px;
            display: inline-block;
        }

        /* Estilos para carrusel de habitaciones */
        .carousel-item.habitacion-item {
            min-width: 300px;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            transition: all var(--transition-speed) ease;
            cursor: pointer;
            border: 1px solid rgba(242, 207, 29, 0.1);
        }

        .carousel-habitacion-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .carousel-habitacion-icon {
            font-size: 22px;
            color: var(--color-primary);
        }

        .carousel-habitacion-numero {
            font-weight: 700;
            font-size: 18px;
            color: var(--color-darker);
        }

        .carousel-habitacion-hotel {
            font-size: 13px;
            color: var(--color-accent);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .carousel-habitacion-tipo {
            font-weight: 600;
            color: var(--color-dark);
            font-size: 16px;
            margin-bottom: 8px;
        }

        .carousel-habitacion-precio {
            font-weight: 700;
            color: var(--color-accent);
            font-size: 18px;
            margin: 12px 0;
            padding: 8px 12px;
            background: rgba(242, 207, 29, 0.1);
            border-radius: 10px;
        }

        .carousel-habitacion-estado {
            font-size: 13px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 15px;
            display: inline-block;
        }

        .estado-libre {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border: 1px solid rgba(21, 87, 36, 0.2);
        }

        .estado-ocupada {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border: 1px solid rgba(114, 28, 36, 0.2);
        }

        /* Estilos para carrusel de servicios */
        .carousel-item.servicio-item {
            min-width: 220px;
            background: linear-gradient(135deg, var(--color-light) 0%, #FFF8E7 100%);
            color: var(--color-darker);
            border-radius: 20px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            transition: all var(--transition-speed) ease;
            cursor: pointer;
            text-align: center;
            padding: 25px 20px;
            border: 1px solid rgba(242, 207, 29, 0.2);
        }

        .carousel-item.servicio-item:hover {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: var(--color-darker);
        }

        .servicio-icon {
            font-size: 42px;
            margin-bottom: 15px;
            color: var(--color-primary);
        }

        .carousel-servicio-nombre {
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 8px;
        }

        .carousel-servicio-estado {
            font-size: 13px;
            opacity: 0.9;
        }

        /* Estilos para carrusel de normas */
        .carousel-item.norma-item {
            min-width: 320px;
            background: var(--color-light);
            border-radius: 20px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            transition: all var(--transition-speed) ease;
            cursor: pointer;
            border-left: 5px solid var(--color-primary);
        }

        .norma-icon {
            font-size: 28px;
            text-align: center;
            margin: 20px 0 15px 0;
            color: var(--color-primary);
        }

        .carousel-norma-descripcion {
            font-size: 14px;
            color: var(--color-darker);
            line-height: 1.5;
            text-align: center;
            padding: 0 15px 20px 15px;
        }

        /* Estilos para carrusel de reservas */
        .carousel-item.reserva-item {
            min-width: 340px;
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow-light);
            overflow: hidden;
            transition: all var(--transition-speed) ease;
            cursor: pointer;
            border: 1px solid rgba(242, 207, 29, 0.1);
            border-left: 5px solid var(--color-accent);
        }

        .reserva-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .carousel-reserva-id {
            font-weight: 700;
            color: var(--color-darker);
            font-size: 16px;
        }

        .carousel-reserva-estado {
            font-size: 13px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 15px;
            display: inline-block;
        }

        .estado-realizada {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border: 1px solid rgba(21, 87, 36, 0.2);
        }

        .estado-cancelada {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border: 1px solid rgba(114, 28, 36, 0.2);
        }

        .carousel-reserva-fechas {
            font-size: 13px;
            color: var(--color-accent);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .carousel-reserva-monto {
            font-weight: 700;
            color: var(--color-accent);
            font-size: 18px;
            margin: 15px 0;
            padding: 10px 15px;
            background: rgba(242, 207, 29, 0.1);
            border-radius: 12px;
        }

        .carousel-reserva-pago {
            font-size: 13px;
            color: var(--color-dark);
            font-weight: 600;
            padding: 6px 12px;
            background: rgba(217, 111, 50, 0.1);
            border-radius: 12px;
            display: inline-block;
        }

        /* Estilos para iconos */
        .icon-hotel::before { content: "\f236"; font-family: "bootstrap-icons"; }
        .icon-room::before { content: "\f468"; font-family: "bootstrap-icons"; }
        .icon-service::before { content: "\f4c1"; font-family: "bootstrap-icons"; }
        .icon-rule::before { content: "\f270"; font-family: "bootstrap-icons"; }
        .icon-calendar::before { content: "\f272"; font-family: "bootstrap-icons"; }
        .icon-price::before { content: "\f53c"; font-family: "bootstrap-icons"; }
        .icon-location::before { content: "\f620"; font-family: "bootstrap-icons"; }
        .icon-user::before { content: "\f4e1"; font-family: "bootstrap-icons"; }

        /* Responsive */
        @media (max-width: 768px) {
            .chat-container {
                margin: 15px;
                border-radius: 20px;
            }
            
            .chat-header {
                padding: 20px;
            }
            
            .chat-header h1 {
                font-size: 1.5em;
            }
            
            .chat-box {
                height: 450px;
                padding: 20px;
            }
            
            .carousel-item {
                min-width: 280px;
            }
            
            .carousel-item.servicio-item {
                min-width: 180px;
                padding: 20px 15px;
            }
            
            .carousel-item.norma-item {
                min-width: 280px;
            }
            
            .carousel-item.reserva-item {
                min-width: 300px;
            }
            
            .input-container {
                padding: 20px;
            }
            
            input[type="text"] {
                padding: 14px 18px;
            }
            
            button {
                padding: 14px 25px;
            }
        }
    </style>
</head>

<body>

    <?php include __DIR__ . '/../../views/partials/navbar.php'; ?>

    <div class="chat-container">
        <div class="chat-header">
            <h1><i class="bi bi-building me-2"></i>Asistente Virtual Alojate.</h1>
            <p>Tu guía personal para encontrar el alojamiento perfecto</p>
        </div>

        <div class="chat-box" id="chatBox">
            <div class="message bot-message">
                <?php
                $saludo = "¡Hola!";
                if ($usuarioLogueado) {
                    $saludo = "¡Hola " . htmlspecialchars($_SESSION['usuario']['nombre']) . "!";
                }
                ?>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--color-darker);">
                        <i class="bi bi-person-circle" style="font-size: 20px;"></i>
                    </div>
                    <div>
                        <strong><?php echo $saludo; ?></strong>
                    </div>
                </div>
                <p style="margin-bottom: 5px;">Soy tu asistente virtual especializado en hoteles.</p>
                <p>Puedo ayudarte a encontrar hoteles, consultar disponibilidad de habitaciones, ver precios y mucho más.</p>
                <p style="margin-top: 10px; color: var(--color-accent); font-weight: 500;">
                    <i class="bi bi-lightbulb me-1"></i> ¿En qué puedo ayudarte hoy?
                </p>
            </div>
        </div>

        <!--div class="suggestions">
            <button class="suggestion-btn" onclick="sugerirConsulta(this)">
                <i class="bi bi-building"></i> Hoteles disponibles
            </button>
            <button class="suggestion-btn" onclick="sugerirConsulta(this)">
                <i class="bi bi-door-closed"></i> Habitaciones
            </button>
            <button class="suggestion-btn" onclick="sugerirConsulta(this)">
                <i class="bi bi-wifi"></i> Servicios
            </button>
            <button class="suggestion-btn" onclick="sugerirConsulta(this)">
                <i class="bi bi-journal-text"></i> Normas
            </button>
            <button class="suggestion-btn" onclick="sugerirConsulta(this)">
                <i class="bi bi-cash-stack"></i> Precios
            </button>
        </div-->

        <div class="input-container">
            <input type="text" id="mensajeInput" placeholder="Escribe tu pregunta..." onkeypress="manejarEnter(event)">
            <button id="enviarBtn" onclick="enviarMensaje()">
                <i class="bi bi-send me-2"></i> Enviar
            </button>
        </div>
    </div>

    <div class="typing-indicator" id="typingIndicator">
        <div class="typing-dots">
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
            <div class="typing-dot"></div>
        </div>
    </div>

    <div id="imageModal" class="image-modal">
        <span class="close-modal">&times;</span>
        <img class="modal-content" id="modalImage">
    </div>

    <script>
        // Configuración inicial
        const chatBox = document.getElementById('chatBox');
        const mensajeInput = document.getElementById('mensajeInput');
        const enviarBtn = document.getElementById('enviarBtn');
        const typingIndicator = document.getElementById('typingIndicator');

        // Función para acortar texto
        function acortarTexto(texto, maxLength) {
            if (texto.length <= maxLength) return texto;
            return texto.substring(0, maxLength) + '...';
        }

        // Función mejorada para agregar mensajes
        function agregarMensaje(texto, tipo, datosCarrusel = null) {
            const mensajeDiv = document.createElement('div');
            mensajeDiv.className = `message ${tipo}-message`;

            // Si hay datos de carrusel, mostrarlos según el tipo
            if (datosCarrusel) {
                // Texto del mensaje
                const textoDiv = document.createElement('div');
                textoDiv.innerHTML = texto.replace(/\n/g, '<br>');
                mensajeDiv.appendChild(textoDiv);

                // Crear carrusel según el tipo
                let carruselDiv = null;
                switch (datosCarrusel.tipo) {
                    case 'hoteles':
                        carruselDiv = crearCarruselHotelesMejorado(datosCarrusel.hoteles);
                        break;
                    case 'habitaciones':
                        carruselDiv = crearCarruselHabitaciones(
                            datosCarrusel.habitaciones, {
                                hotel_id: datosCarrusel.hotel_id,
                                hotel_nombre: datosCarrusel.hotel_nombre
                            }
                        );
                        break;
                    case 'servicios':
                        carruselDiv = crearCarruselServicios(
                            datosCarrusel.servicios,
                            datosCarrusel.hotel_nombre
                        );
                        break;
                    case 'normas':
                        carruselDiv = crearCarruselNormas(
                            datosCarrusel.normas,
                            datosCarrusel.hotel_nombre
                        );
                        break;
                    case 'reservas':
                        carruselDiv = crearCarruselReservas(datosCarrusel.reservas);
                        break;
                }

                if (carruselDiv) {
                    mensajeDiv.appendChild(carruselDiv);
                }
            } else {
                // Mensaje normal con imágenes
                procesarMensajeConImagenes(texto, tipo, mensajeDiv);
            }

            chatBox.appendChild(mensajeDiv);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // Carrusel mejorado de hoteles
        function crearCarruselHotelesMejorado(hotelesData) {
            const carruselContainer = document.createElement('div');
            carruselContainer.className = 'carousel-container';
            carruselContainer.style.marginTop = '15px';

            const carrusel = document.createElement('div');
            carrusel.className = 'carousel';

            hotelesData.forEach((hotel, index) => {
                const carruselItem = document.createElement('div');
                carruselItem.className = 'carousel-item';
                carruselItem.onclick = () => seleccionarHotel(hotel);

                // Generar estrellas con iconos
                const estrellas = Array(3 + Math.floor(Math.random() * 2)).fill('').map(() => 
                    '<i class="bi bi-star-fill" style="color: var(--color-primary);"></i>'
                ).join('');

                carruselItem.innerHTML = `
                <img src="${hotel.imagen || '/assets/images/default-hotel.jpg'}" 
                     alt="${hotel.nombre}" 
                     class="carousel-image"
                     onerror="this.src='/assets/images/default-hotel.jpg'">
                <div class="carousel-content">
                    <div class="carousel-hotel-name">${hotel.nombre}</div>
                    <div class="carousel-hotel-location">
                        <i class="bi bi-geo-alt"></i> ${hotel.comunidad}
                    </div>
                    <div class="carousel-hotel-rating">
                        ${estrellas}
                    </div>
                    <div class="carousel-hotel-info">${acortarTexto(hotel.informacion || hotel.tipo_hotel || 'Hotel de calidad', 80)}</div>
                    <div class="carousel-hotel-price">
                        <i class="bi bi-cash"></i> Desde ${hotel.precio_desde_usd || 'Consultar'} / ${hotel.precio_desde_bob || 'Consultar'}
                    </div>
                </div>
            `;

                carrusel.appendChild(carruselItem);
            });

            carruselContainer.appendChild(carrusel);

            // Indicadores
            const indicadoresDiv = document.createElement('div');
            indicadoresDiv.className = 'carousel-nav';
            indicadoresDiv.style.marginTop = '10px';
            indicadoresDiv.innerHTML = `
                <div style="font-size: 12px; color: var(--color-accent); text-align: center;">
                    <i class="bi bi-info-circle me-1"></i> Haz clic en un hotel para ver sus habitaciones
                </div>
            `;

            carruselContainer.appendChild(indicadoresDiv);
            return carruselContainer;
        }

        // Carrusel de habitaciones
        function crearCarruselHabitaciones(habitacionesData, hotelInfo = null) {
            const carruselContainer = document.createElement('div');
            carruselContainer.className = 'carousel-container';
            carruselContainer.style.marginTop = '15px';

            const carrusel = document.createElement('div');
            carrusel.className = 'carousel';

            // Agregar información del hotel si está disponible
            if (hotelInfo && hotelInfo.hotel_nombre) {
                const hotelHeader = document.createElement('div');
                hotelHeader.style.cssText = 'font-weight: bold; color: var(--color-darker); margin-bottom: 12px; font-size: 16px; display: flex; align-items: center; gap: 8px;';
                hotelHeader.innerHTML = `<i class="bi bi-building"></i> ${hotelInfo.hotel_nombre}`;
                carruselContainer.appendChild(hotelHeader);
            }

            habitacionesData.forEach((habitacion, index) => {
                const carruselItem = document.createElement('div');
                carruselItem.className = 'carousel-item habitacion-item';
                carruselItem.onclick = () => seleccionarHabitacion(habitacion);

                const iconosTipo = {
                    'Simple': 'bi-door-closed',
                    'Doble': 'bi-door-closed-fill',
                    'Matrimonial': 'bi-heart',
                    'Triple': 'bi-people',
                    'Cuádruple': 'bi-people-fill'
                };

                const iconoClase = iconosTipo[habitacion.tipo] || 'bi-door-closed';

                const mostrarNombreHotel = !(hotelInfo && hotelInfo.hotel_nombre);

                carruselItem.innerHTML = `
            <img src="${habitacion.imagen || '/assets/images/default-room.jpg'}" 
                 alt="Habitación ${habitacion.numero}" 
                 class="carousel-image"
                 onerror="this.src='/assets/images/default-room.jpg'">
            <div class="carousel-content">
                <div class="carousel-habitacion-header">
                    <i class="bi ${iconoClase} carousel-habitacion-icon"></i>
                    <span class="carousel-habitacion-numero">Habitación ${habitacion.numero}</span>
                </div>
                ${mostrarNombreHotel ? `<div class="carousel-habitacion-hotel"><i class="bi bi-building"></i> ${habitacion.hotel_nombre}</div>` : ''}
                <div class="carousel-habitacion-tipo">${habitacion.tipo}</div>
                <div class="carousel-habitacion-precio">
                    <i class="bi bi-cash-stack"></i> $${habitacion.precio_usd} / Bs${habitacion.precio_bob}
                </div>
                <div class="carousel-habitacion-estado ${habitacion.estado === 'libre' ? 'estado-libre' : 'estado-ocupada'}">
                    ${habitacion.estado === 'libre' ? '<i class="bi bi-check-circle me-1"></i> Disponible' : '<i class="bi bi-x-circle me-1"></i> Ocupada'}
                </div>
            </div>
        `;

                carrusel.appendChild(carruselItem);
            });

            carruselContainer.appendChild(carrusel);

            const indicadoresDiv = document.createElement('div');
            indicadoresDiv.className = 'carousel-nav';
            indicadoresDiv.style.marginTop = '10px';
            indicadoresDiv.innerHTML = `
                <div style="font-size: 12px; color: var(--color-accent); text-align: center;">
                    <i class="bi bi-mouse me-1"></i> Haz clic en una habitación para obtener más información
                </div>
            `;

            carruselContainer.appendChild(indicadoresDiv);
            return carruselContainer;
        }

        // Carrusel de servicios
        function crearCarruselServicios(serviciosData, hotelNombre = null) {
            const carruselContainer = document.createElement('div');
            carruselContainer.className = 'carousel-container';
            carruselContainer.style.marginTop = '15px';

            if (hotelNombre) {
                const hotelHeader = document.createElement('div');
                hotelHeader.style.cssText = 'font-weight: bold; color: var(--color-darker); margin-bottom: 12px; font-size: 16px; display: flex; align-items: center; gap: 8px;';
                hotelHeader.innerHTML = `<i class="bi bi-building"></i> Servicios de ${hotelNombre}`;
                carruselContainer.appendChild(hotelHeader);
            }

            const carrusel = document.createElement('div');
            carrusel.className = 'carousel servicios-carousel';

            serviciosData.forEach((servicio, index) => {
                const carruselItem = document.createElement('div');
                carruselItem.className = 'carousel-item servicio-item';

                const iconosServicios = {
                    'wifi': 'bi-wifi',
                    'desayuno': 'bi-cup-hot',
                    'piscina': 'bi-water',
                    'estacionamiento': 'bi-p-square',
                    'spa': 'bi-spa',
                    'gimnasio': 'bi-person-arms-up',
                    'restaurante': 'bi-egg-fried',
                    'bar': 'bi-cup-straw',
                    'room service': 'bi-bell',
                    'lavandería': 'bi-basket',
                    'aire acondicionado': 'bi-snow',
                    'tv': 'bi-tv',
                    'baño privado': 'bi-droplet',
                    'vista': 'bi-binoculars'
                };

                const nombreLower = servicio.nombre.toLowerCase();
                let iconoClase = 'bi-check-circle';

                for (const [key, value] of Object.entries(iconosServicios)) {
                    if (nombreLower.includes(key)) {
                        iconoClase = value;
                        break;
                    }
                }

                carruselItem.innerHTML = `
                <div class="servicio-icon">
                    <i class="bi ${iconoClase}"></i>
                </div>
                <div class="carousel-content">
                    <div class="carousel-servicio-nombre">${servicio.nombre}</div>
                    <div class="carousel-servicio-estado">
                        <i class="bi bi-check-circle me-1"></i> Incluido
                    </div>
                </div>
            `;

                carrusel.appendChild(carruselItem);
            });

            carruselContainer.appendChild(carrusel);

            const indicadoresDiv = document.createElement('div');
            indicadoresDiv.className = 'carousel-nav';
            indicadoresDiv.style.marginTop = '10px';
            indicadoresDiv.innerHTML = `
                <div style="font-size: 12px; color: var(--color-accent); text-align: center;">
                    <i class="bi bi-emoji-smile me-1"></i> Servicios disponibles para tu comodidad
                </div>
            `;

            carruselContainer.appendChild(indicadoresDiv);
            return carruselContainer;
        }

        // Carrusel de normas
        function crearCarruselNormas(normasData, hotelNombre = null) {
            const carruselContainer = document.createElement('div');
            carruselContainer.className = 'carousel-container';
            carruselContainer.style.marginTop = '15px';

            if (hotelNombre) {
                const hotelHeader = document.createElement('div');
                hotelHeader.style.cssText = 'font-weight: bold; color: var(--color-darker); margin-bottom: 12px; font-size: 16px; display: flex; align-items: center; gap: 8px;';
                hotelHeader.innerHTML = `<i class="bi bi-building"></i> Normas de ${hotelNombre}`;
                carruselContainer.appendChild(hotelHeader);
            }

            const carrusel = document.createElement('div');
            carrusel.className = 'carousel normas-carousel';

            normasData.forEach((norma, index) => {
                const carruselItem = document.createElement('div');
                carruselItem.className = 'carousel-item norma-item';

                carruselItem.innerHTML = `
                <div class="norma-icon">
                    <i class="bi bi-journal-text"></i>
                </div>
                <div class="carousel-content">
                    <div class="carousel-norma-descripcion">${acortarTexto(norma.descripcion, 120)}</div>
                </div>
            `;

                carrusel.appendChild(carruselItem);
            });

            carruselContainer.appendChild(carrusel);

            const indicadoresDiv = document.createElement('div');
            indicadoresDiv.className = 'carousel-nav';
            indicadoresDiv.style.marginTop = '10px';
            indicadoresDiv.innerHTML = `
                <div style="font-size: 12px; color: var(--color-accent); text-align: center;">
                    <i class="bi bi-lightbulb me-1"></i> Normas para una estancia agradable
                </div>
            `;

            carruselContainer.appendChild(indicadoresDiv);
            return carruselContainer;
        }

        // Función cuando se selecciona un hotel del carrusel
        function seleccionarHotel(hotel) {
            const mensaje = `Mostrar habitaciones del ${hotel.nombre}`;
            mensajeInput.value = mensaje;
            enviarMensaje();
        }

        // Función cuando se selecciona una habitación
        function seleccionarHabitacion(habitacion) {
            const mensaje = `Me interesa la habitación ${habitacion.numero} (${habitacion.tipo}) en ${habitacion.hotel_nombre}. ¿Puedo reservarla?`;
            mensajeInput.value = mensaje;
            enviarMensaje();
        }

        // Función de envío mejorada
        function enviarMensaje() {
            const mensaje = mensajeInput.value.trim();

            if (!mensaje) return;

            // Agregar mensaje del usuario
            agregarMensaje(mensaje, 'user');
            mensajeInput.value = '';
            enviarBtn.disabled = true;

            // Mostrar indicador de typing
            mostrarTyping();

            // Enviar al servidor
            fetch('chat_interface.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'action=chat&mensaje=' + encodeURIComponent(mensaje)
                })
                .then(response => response.json())
                .then(data => {
                    ocultarTyping();
                    enviarBtn.disabled = false;

                    if (data.success) {
                        if (data.tipo === 'estructurado' && data.carrusel) {
                            // Mostrar mensaje con carrusel
                            agregarMensaje(data.respuesta, 'bot', data.carrusel);
                        } else {
                            // Mostrar mensaje normal
                            agregarMensaje(data.respuesta, 'bot');
                        }
                    } else {
                        agregarMensaje('<i class="bi bi-exclamation-triangle me-1"></i> Lo siento, hubo un error: ' + data.error, 'bot');
                    }
                })
                .catch(error => {
                    ocultarTyping();
                    enviarBtn.disabled = false;
                    agregarMensaje('<i class="bi bi-exclamation-triangle me-1"></i> Error de conexión con el servidor', 'bot');
                });
        }

        function sugerirConsulta(boton) {
            mensajeInput.value = boton.textContent.replace(/[^\w\s]/gi, '').replace(/\s+/g, ' ').trim();
            enviarMensaje();
        }

        function manejarEnter(event) {
            if (event.key === 'Enter') {
                enviarMensaje();
            }
        }

        function mostrarTyping() {
            typingIndicator.style.display = 'block';
            chatBox.appendChild(typingIndicator);
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        function ocultarTyping() {
            typingIndicator.style.display = 'none';
        }

        // Enfocar el input al cargar la página
        mensajeInput.focus();

        // Función para procesar mensajes y mostrar imágenes
        function procesarMensajeConImagenes(texto, tipo, mensajeDiv = null) {
            if (!mensajeDiv) {
                mensajeDiv = document.createElement('div');
                mensajeDiv.className = `message ${tipo}-message`;
            }

            // Buscar URLs de imágenes en el texto
            const imageUrls = extraerUrlsImagenes(texto);

            if (imageUrls.length > 0) {
                // Mostrar texto sin las URLs crudas
                const textoLimpio = limpiarUrlsImagenes(texto);
                const textoDiv = document.createElement('div');
                textoDiv.textContent = textoLimpio;
                mensajeDiv.appendChild(textoDiv);

                // Mostrar galería de imágenes
                const galeriaDiv = document.createElement('div');
                galeriaDiv.className = 'image-gallery';

                imageUrls.forEach(url => {
                    const img = document.createElement('img');
                    img.src = url;
                    img.alt = 'Imagen del hotel';
                    img.className = 'chat-image';
                    img.onclick = () => abrirModal(url);
                    galeriaDiv.appendChild(img);
                });

                mensajeDiv.appendChild(galeriaDiv);
            } else {
                // Mensaje normal sin imágenes
                mensajeDiv.innerHTML = texto;
            }

            if (!mensajeDiv.parentNode) {
                chatBox.appendChild(mensajeDiv);
            }
            chatBox.scrollTop = chatBox.scrollHeight;
        }

        // Función para extraer URLs de imágenes del texto
        function extraerUrlsImagenes(texto) {
            const regex = /(\/img\/[^\s]+\.(jpg|jpeg|png|gif))/gi;
            const matches = texto.match(regex);
            return matches ? matches : [];
        }

        // Función para limpiar URLs del texto mostrado
        function limpiarUrlsImagenes(texto) {
            return texto.replace(/(\/img\/[^\s]+\.(jpg|jpeg|png|gif))/gi, '');
        }

        // Funciones para el modal de imágenes
        function abrirModal(url) {
            const modal = document.getElementById('imageModal');
            const modalImg = document.getElementById('modalImage');
            modal.style.display = 'block';
            modalImg.src = url;
        }

        function cerrarModal() {
            const modal = document.getElementById('imageModal');
            modal.style.display = 'none';
        }

        // Event listeners para el modal
        document.querySelector('.close-modal').onclick = cerrarModal;
        document.getElementById('imageModal').onclick = function(e) {
            if (e.target === this) cerrarModal();
        }

        // Carrusel de reservas
        function crearCarruselReservas(reservasData) {
            const carruselContainer = document.createElement('div');
            carruselContainer.className = 'carousel-container';
            carruselContainer.style.marginTop = '15px';

            const carrusel = document.createElement('div');
            carrusel.className = 'carousel';

            reservasData.forEach((reserva, index) => {
                const carruselItem = document.createElement('div');
                carruselItem.className = 'carousel-item reserva-item';

                const fechaInicio = new Date(reserva.fecha_inicio).toLocaleDateString('es-ES');
                const fechaFin = new Date(reserva.fecha_fin).toLocaleDateString('es-ES');

                carruselItem.innerHTML = `
            <div class="carousel-content">
                <div class="reserva-header">
                    <div class="carousel-reserva-id">
                        <i class="bi bi-journal-text me-1"></i> Reserva #${reserva.id_reservas}
                    </div>
                    <div class="carousel-reserva-estado ${reserva.estado === 'realizada' ? 'estado-realizada' : 'estado-cancelada'}">
                        ${reserva.estado === 'realizada' ? '<i class="bi bi-check-circle me-1"></i> Confirmada' : '<i class="bi bi-x-circle me-1"></i> Cancelada'}
                    </div>
                </div>
                <div class="carousel-reserva-fechas">
                    <i class="bi bi-calendar-range me-1"></i> ${fechaInicio} → ${fechaFin}
                </div>
                <div class="carousel-reserva-monto">
                    <i class="bi bi-cash-stack me-1"></i> $${reserva.monto_total} / Bs${reserva.monto_total_bob}
                </div>
                <div class="carousel-reserva-pago">
                    ${reserva.estado_pago === 'pagado' ? '<i class="bi bi-check-circle me-1"></i> Pago confirmado' : '<i class="bi bi-clock me-1"></i> Pago pendiente'}
                </div>
            </div>
        `;

                carrusel.appendChild(carruselItem);
            });

            carruselContainer.appendChild(carrusel);

            const indicadoresDiv = document.createElement('div');
            indicadoresDiv.className = 'carousel-nav';
            indicadoresDiv.style.marginTop = '10px';
            indicadoresDiv.innerHTML = `
                <div style="font-size: 12px; color: var(--color-accent); text-align: center;">
                    <i class="bi bi-clock-history me-1"></i> Tus reservas activas y pasadas
                </div>
            `;

            carruselContainer.appendChild(indicadoresDiv);
            return carruselContainer;
        }
    </script>
</body>
</html>