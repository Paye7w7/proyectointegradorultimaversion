<?php
class Config {
    // Configuración para Ollama Cloud CORREGIDA
    const OLLAMA_API_KEY = '00058f373a534b7b9d9e3de9837f74ba.7bQrq80giLiySBoKUyiYRdGw';
    const OLLAMA_URL = 'https://ollama.com/api/chat';
    const OLLAMA_MODEL = 'qwen3-coder:480b'; // MODELO DISPONIBLE
    
    // Configuración de base de datos
    const DB_HOST = '127.0.0.1';
    const DB_PORT = 3306;
    const DB_NAME = 'sistema_hoteles';
    const DB_USER = 'root';
    const DB_PASS = '13760584';
    
    private function __construct() {}
}