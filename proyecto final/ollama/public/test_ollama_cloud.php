<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: text/plain; charset=utf-8');

echo "=== PRUEBA ESPECÍFICA OLLAMA CLOUD ===\n\n";

// Probar la API key primero
echo "1. Verificando API Key...\n";
echo "   API Key: " . substr(Config::OLLAMA_API_KEY, 0, 10) . "...\n";
echo "   URL: " . Config::OLLAMA_URL . "\n";
echo "   Modelo: " . Config::OLLAMA_MODEL . "\n\n";

// Probar conexión a Ollama Cloud
echo "2. Probando conexión a Ollama Cloud...\n";

$data = [
    'model' => Config::OLLAMA_MODEL,
    'messages' => [
        [
            'role' => 'user',
            'content' => 'Responde con "OK" si estás funcionando correctamente.'
        ]
    ],
    'stream' => false
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, Config::OLLAMA_URL);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . Config::OLLAMA_API_KEY
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);

echo "   HTTP Code: $httpCode\n";

if ($response === false) {
    echo "   ❌ Error CURL: " . $curlError . "\n";
} else {
    echo "   ✅ Respuesta recibida\n";
    echo "   Respuesta completa: " . $response . "\n";
    
    $result = json_decode($response, true);
    if (isset($result['message']['content'])) {
        echo "   ✅ Contenido: " . $result['message']['content'] . "\n";
    } else {
        echo "   ❌ Estructura inesperada: " . json_encode($result) . "\n";
    }
}

curl_close($ch);

echo "\n=== PRUEBA COMPLETADA ===\n";