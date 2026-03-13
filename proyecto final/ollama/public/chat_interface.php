<?php
require_once __DIR__ . '/../agents/chat_agent.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'chat') {
    try {
        $mensaje = trim($_POST['mensaje']);
        
        if (empty($mensaje)) {
            throw new Exception("El mensaje no puede estar vacío");
        }
        
        // Obtener ID de usuario de la sesión (si existe)
        session_start();
        $idUsuario = isset($_SESSION['usuario']['id_usuario']) ? $_SESSION['usuario']['id_usuario'] : null;
        
        $agent = new ChatAgent();
        $respuesta = $agent->procesarConsulta($mensaje, $idUsuario);
        
        // Verificar si la respuesta es JSON (carrusel) o texto plano
        $respuestaData = json_decode($respuesta, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            // Es una respuesta estructurada con carrusel
            echo json_encode([
                'success' => true,
                'respuesta' => $respuestaData['texto'],
                'carrusel' => $respuestaData['carrusel'],
                'tipo' => 'estructurado',
                'timestamp' => date('Y-m-d H:i:s')
            ]);
        } else {
            // Es una respuesta de texto normal
            echo json_encode([
                'success' => true,
                'respuesta' => $respuesta,
                'tipo' => 'texto',
                'timestamp' => date('Y-m-d H:i:s')
            ]);
        }
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'error' => $e->getMessage(),
            'timestamp' => date('Y-m-d H:i:s')
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Método no permitido'
    ]);
}