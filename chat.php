<?php
// chat.php
header('Content-Type: application/json; charset=utf-8');

// permitir apenas POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Use POST']);
    exit;
}

require_once __DIR__ . '/config.php';

// lê JSON do body
$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['message'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Mensagem não fornecida']);
    exit;
}

$userMessage = trim($input['message']);

// validações básicas
if (strlen($userMessage) === 0) {
    echo json_encode(['error' => 'Mensagem vazia']);
    exit;
}

// preparar payload conforme a API do Gemini — ESTE É UM EXEMPLO GENÉRICO
$payload = [
    // Dependendo da API do Gemini, o campo pode ser "prompt", "input", "messages" etc.
    // Ajuste aqui conforme a spec oficial.
    'prompt' => $userMessage,
    'max_tokens' => 512,
    // coloque outros parâmetros conforme necessário: temperature, top_p, stop, etc.
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, GEMINI_API_URL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . GEMINI_API_KEY
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);

if ($response === false) {
    $err = curl_error($ch);
    curl_close($ch);
    http_response_code(500);
    echo json_encode(['error' => 'Falha cURL: ' . $err]);
    exit;
}

$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// tenta decodificar
$resp_json = json_decode($response, true);

// se status não OK, repassa erro
if ($http_code < 200 || $http_code >= 300) {
    $msg = isset($resp_json['error']) ? $resp_json['error'] : ('HTTP ' . $http_code);
    http_response_code(502);
    echo json_encode(['error' => 'API retornou erro: ' . $msg]);
    exit;
}

// AQUI: adaptar parsing conforme o formato de resposta do Gemini.
// Exemplo genérico — tenta várias chaves comuns:
$replyText = null;
if (is_array($resp_json)) {
    // tentativas comuns:
    if (isset($resp_json['output']) && isset($resp_json['output'][0]['content'])) {
        $replyText = $resp_json['output'][0]['content'];
    } elseif (isset($resp_json['candidates']) && isset($resp_json['candidates'][0]['content'])) {
        $replyText = $resp_json['candidates'][0]['content'];
    } elseif (isset($resp_json['text'])) {
        $replyText = $resp_json['text'];
    } elseif (isset($resp_json['reply'])) {
        $replyText = $resp_json['reply'];
    } else {
        // fallback: stringify whole response (útil pra debug)
        $replyText = json_encode($resp_json);
    }
} else {
    $replyText = (string)$response;
}

echo json_encode(['reply' => $replyText]);
exit;
