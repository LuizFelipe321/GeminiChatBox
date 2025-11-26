<?php
// config.php
// NÃO comite este arquivo em repositórios públicos — mantenha sua chave segura.

// 1) URL do endpoint da API do Gemini (substitua pela URL correta)
// Exemplo genérico: https://api.gemini.example/v1/generate
define('GEMINI_API_URL', getenv('GEMINI_API_URL') ?: 'https://GEMINI_API_URL_AQUI');

// 2) Sua chave (use variável de ambiente preferencialmente)
define('GEMINI_API_KEY', getenv('GEMINI_API_KEY') ?: '');
