<?php
// probabilidades_api.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=UTF-8');

// 1) Leer y validar parámetro
$estudiante_id = filter_input(INPUT_GET, 'estudiante_id', FILTER_VALIDATE_INT);
if (!$estudiante_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Parámetro estudiante_id inválido']);
    exit;
}

// 2) Llamar al endpoint de Django
$url = "http://127.0.0.1:8000/api/tutoria/{$estudiante_id}/";
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Accept: application/json'],
    CURLOPT_FAILONERROR    => false,
]);
$response = curl_exec($ch);
$curlErrNo  = curl_errno($ch);
$curlErrMsg = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($curlErrNo) {
    http_response_code(500);
    echo json_encode([
        'error' => "cURL error ({$curlErrNo}): {$curlErrMsg}"
    ]);
    exit;
}

// 3) Propagar código y cuerpo
if ($httpCode !== 200) {
    http_response_code($httpCode);
    echo $response;
    exit;
}

// 4) Devolver el JSON tal cual vino
echo $response;
?>