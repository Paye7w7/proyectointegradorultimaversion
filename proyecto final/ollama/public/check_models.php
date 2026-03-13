<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: text/plain; charset=utf-8');

echo "=== VERIFICANDO MODELOS DISPONIBLES EN OLLAMA CLOUD ===\n\n";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://ollama.com/api/tags');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . Config::OLLAMA_API_KEY
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

echo "HTTP Code: $httpCode\n\n";

if ($response && $httpCode === 200) {
    $models = json_decode($response, true);
    if (isset($models['models'])) {
        echo "Modelos disponibles:\n";
        foreach ($models['models'] as $model) {
            echo "  - " . $model['name'] . "\n";
        }
    } else {
        echo "Estructura de respuesta: " . $response . "\n";
    }
} else {
    echo "Error: " . $response . "\n";
}

curl_close($ch);