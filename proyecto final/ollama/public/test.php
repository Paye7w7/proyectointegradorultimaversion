<?php
// Test de conexiones básicas
header('Content-Type: text/plain; charset=utf-8');

echo "=== TEST DE CONEXIONES ===\n\n";

// 1. Test de configuración
try {
    require_once __DIR__ . '/../config/config.php';
    echo "✅ Config.php cargado correctamente\n";
    
    echo "  - OLLAMA_URL: " . Config::OLLAMA_URL . "\n";
    echo "  - OLLAMA_MODEL: " . Config::OLLAMA_MODEL . "\n";
    echo "  - DB_HOST: " . Config::DB_HOST . "\n";
    echo "  - DB_NAME: " . Config::DB_NAME . "\n";
} catch (Exception $e) {
    echo "❌ Error cargando config.php: " . $e->getMessage() . "\n";
}

echo "\n";

// 2. Test de base de datos
try {
    require_once __DIR__ . '/../database/database.php';
    $db = Database::getConnection();
    
    if ($db->connect_error) {
        echo "❌ Error de conexión a MySQL: " . $db->connect_error . "\n";
    } else {
        echo "✅ Conexión a MySQL exitosa\n";
        
        // Test simple de consulta
        $result = $db->query("SELECT COUNT(*) as total FROM hoteles WHERE activo = 1");
        if ($result) {
            $row = $result->fetch_assoc();
            echo "  - Hostales activos: " . $row['total'] . "\n";
        } else {
            echo "  - No se pudo ejecutar consulta: " . $db->error . "\n";
        }
    }
} catch (Exception $e) {
    echo "❌ Error de base de datos: " . $e->getMessage() . "\n";
}

echo "\n";

// 3. Test de Ollama
try {
    require_once __DIR__ . '/../models/OllamaClient.php';
    $ollama = new OllamaClient();
    echo "✅ OllamaClient instanciado correctamente\n";
    
    // Test simple de conexión
    $data = [
        'model' => Config::OLLAMA_MODEL,
        'messages' => [
            [
                'role' => 'user',
                'content' => 'Hola, responde solo con "TEST OK"'
            ]
        ],
        'stream' => false
    ];
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => Config::OLLAMA_URL,
        CURLOPT_POST => 1,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . Config::OLLAMA_API_KEY
        ],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_VERBOSE => true // Para debug
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    
    if ($response === false) {
        echo "❌ Error CURL: " . $curlError . "\n";
    } else {
        echo "✅ Ollama respondió con HTTP Code: " . $httpCode . "\n";
        if ($httpCode === 200) {
            echo "  - Respuesta recibida\n";
        } else {
            echo "  - Respuesta: " . substr($response, 0, 200) . "...\n";
        }
    }
} catch (Exception $e) {
    echo "❌ Error Ollama: " . $e->getMessage() . "\n";
}

echo "\n=== TEST COMPLETADO ===\n";