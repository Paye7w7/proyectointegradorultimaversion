<?php
require_once __DIR__ . '/../config/config.php';

class OllamaClient {
    private $apiKey;
    private $apiUrl;
    private $model;
    
    public function __construct() {
        $this->apiKey = Config::OLLAMA_API_KEY;
        $this->apiUrl = Config::OLLAMA_URL;
        $this->model = Config::OLLAMA_MODEL;
    }
    
    public function query($prompt, $context = "", $idioma = 'es') {
        $fullPrompt = $this->construirPrompt($prompt, $context, $idioma);
        
        $data = [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $fullPrompt
                ]
            ],
            'stream' => false
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);
        
        if ($response === false) {
            return $this->getErrorMessage($curlError, $idioma);
        }
        
        if ($httpCode !== 200) {
            return $this->getErrorMessage("HTTP $httpCode: " . $response, $idioma);
        }
        
        $result = json_decode($response, true);
        
        if (isset($result['message']['content'])) {
            return $this->limpiarFormatoMarkdown($result['message']['content']);
        } elseif (isset($result['response'])) {
            return $this->limpiarFormatoMarkdown($result['response']);
        } else {
            return $this->getErrorMessage('No response from model', $idioma);
        }
    }
    
    private function construirPrompt($pregunta, $contexto, $idioma) {
        $instruccionesEspanol = "Eres un asistente virtual especializado en hoteles. Responde en español de manera amable y profesional.

CONTEXTO Y DATOS ACTUALES DEL SISTEMA:
{$contexto}

PREGUNTA DEL USUARIO: {$pregunta}

INSTRUCCIONES:
- Responde basándote EXCLUSIVAMENTE en los datos proporcionados
- Sé específico con precios, disponibilidad y características
- Si no hay datos relevantes, sugiere alternativas amablemente
- Mantén un tono profesional pero cercano
- Proporciona información útil y práctica
- Responde siempre en español
- NO uses formato markdown como **asteriscos** para negritas
- NO uses numerales ### para títulos o encabezados
- Usa emojis apropiados pero evita el formato de texto especial
- Para listas, usa saltos de línea y emojis en lugar de numerales";

        $instruccionesIngles = "You are a virtual assistant specialized in hotels. Respond in English in a friendly and professional manner.

CONTEXT AND CURRENT SYSTEM DATA:
{$contexto}

USER QUESTION: {$pregunta}

INSTRUCTIONS:
- Respond based EXCLUSIVELY on the provided data
- Be specific with prices, availability and features
- If there is no relevant data, suggest alternatives kindly
- Maintain a professional but friendly tone
- Provide useful and practical information
- Always respond in English
- DO NOT use markdown format like **asterisks** for bold
- DO NOT use ### for titles or headers
- Use appropriate emojis but avoid special text formatting
- For lists, use line breaks and emojis instead of numbers";

        $instruccionesBilingue = "You are a virtual assistant specialized in hotels. Detect the user's language and respond in the same language (Spanish or English).

CONTEXT AND CURRENT SYSTEM DATA:
{$contexto}

USER QUESTION: {$pregunta}

INSTRUCTIONS:
- Detect if the user is writing in Spanish or English and respond in the same language
- Respond based EXCLUSIVELY on the provided data
- Be specific with prices, availability and features
- If there is no relevant data, suggest alternatives kindly
- Maintain a professional but friendly tone
- Provide useful and practical information
- DO NOT use markdown format like **asterisks** for bold
- DO NOT use ### for titles or headers
- Use appropriate emojis but avoid special text formatting
- For lists, use line breaks and emojis instead of numbers";

        // Usar instrucciones bilingües para que el modelo detecte automáticamente
        return $instruccionesBilingue;
    }
    
    private function getErrorMessage($error, $idioma) {
        if ($idioma === 'en') {
            return "Sorry, there was an error connecting to Ollama Cloud: " . $error;
        }
        return "Lo siento, hubo un error de conexión con Ollama Cloud: " . $error;
    }
    
    private function limpiarFormatoMarkdown($texto) {
        // Eliminar markdown de encabezados ### texto
        $texto = preg_replace('/#{1,6}\s+/', '', $texto);
        
        // Eliminar markdown de negrita **texto**
        $texto = preg_replace('/\*\*(.*?)\*\*/', '$1', $texto);
        
        // Eliminar markdown de cursiva *texto* o _texto_
        $texto = preg_replace('/\*(.*?)\*/', '$1', $texto);
        $texto = preg_replace('/_(.*?)_/', '$1', $texto);
        
        // Eliminar numerales al inicio de línea (como "1. ", "2. ", etc.)
        $texto = preg_replace('/^\d+\.\s+/m', '', $texto);
        
        return $texto;
    }

    // NUEVO: Método para detectar idioma
    public function detectarIdioma($texto) {
        $texto = strtolower(trim($texto));
        
        // Palabras comunes en inglés
        $palabrasIngles = ['the', 'and', 'is', 'in', 'to', 'of', 'a', 'for', 'on', 'with', 'hotel', 'room', 'booking', 'reservation', 'available', 'price', 'hello', 'hi', 'thanks', 'please'];
        
        // Palabras comunes en español
        $palabrasEspanol = ['el', 'la', 'los', 'las', 'de', 'en', 'y', 'que', 'del', 'hotel', 'habitación', 'reserva', 'disponible', 'precio', 'hola', 'gracias', 'por favor'];
        
        $contadorIngles = 0;
        $contadorEspanol = 0;
        
        foreach ($palabrasIngles as $palabra) {
            if (strpos($texto, $palabra) !== false) {
                $contadorIngles++;
            }
        }
        
        foreach ($palabrasEspanol as $palabra) {
            if (strpos($texto, $palabra) !== false) {
                $contadorEspanol++;
            }
        }
        
        // Si hay más palabras en inglés que en español, devolver inglés
        if ($contadorIngles > $contadorEspanol) {
            return 'en';
        }
        
        // Por defecto español
        return 'es';
    }
}