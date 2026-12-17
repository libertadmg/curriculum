<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/ViewHelper.php';

use App\ViewHelper;

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Método no permitido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$cv = require dirname(__DIR__) . '/data/cv.php';

// Verificación CSRF
$csrfToken = $_POST['csrf_token'] ?? null;
if (!ViewHelper::verifyCsrf(is_string($csrfToken) ? $csrfToken : null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Sesión expirada. Recarga la página e intenta nuevamente.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Honeypot anti-spam
$honeypot = trim((string) ($_POST['website'] ?? ''));
if ($honeypot !== '') {
    echo json_encode(['ok' => true, 'message' => 'Gracias por tu mensaje.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Rate limit básico por sesión (30 segundos entre envíos)
$now = time();
$lastSent = (int) ($_SESSION['last_contact_ts'] ?? 0);
if ($now - $lastSent < 30) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'message' => 'Por favor espera unos segundos antes de enviar otro mensaje.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$nombre  = trim((string) ($_POST['nombre'] ?? ''));
$email   = trim((string) ($_POST['email'] ?? ''));
$asunto  = trim((string) ($_POST['asunto'] ?? ''));
$mensaje = trim((string) ($_POST['mensaje'] ?? ''));

// Sanitizar saltos de línea en encabezados
$nombreClean = preg_replace('/[\r\n]+/', ' ', $nombre) ?? '';
$asuntoClean = preg_replace('/[\r\n]+/', ' ', $asunto) ?? '';

if (mb_strlen($nombreClean) < 2 || mb_strlen($nombreClean) > 120) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Ingresa un nombre válido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Ingresa un correo electrónico válido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (mb_strlen($asuntoClean) < 3 || mb_strlen($asuntoClean) > 160) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Ingresa un asunto válido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if (mb_strlen($mensaje) < 10 || mb_strlen($mensaje) > 2500) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'El mensaje debe contener entre 10 y 2500 caracteres.'], JSON_UNESCAPED_UNICODE);
    exit;
}

// Respaldo estructurado en storage/messages.jsonl
$storageDir = dirname(__DIR__) . '/storage';
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0750, true);
}

$record = [
    'timestamp' => date('c'),
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
    'nombre' => $nombreClean,
    'email' => $email,
    'asunto' => $asuntoClean,
    'mensaje' => $mensaje,
];

@file_put_contents(
    $storageDir . '/messages.jsonl',
    json_encode($record, JSON_UNESCAPED_UNICODE) . PHP_EOL,
    FILE_APPEND | LOCK_EX
);

// Envío vía mail() del servidor (opcional si hay MTA/sendmail configurado)
$to = $cv['contacto']['email'];
$subject = '[Sitio Web] ' . $asuntoClean;
$body = "Nuevo mensaje desde el sitio web profesional:\n\n"
    . "Nombre: {$nombreClean}\n"
    . "Correo: {$email}\n"
    . "Asunto: {$asuntoClean}\n\n"
    . "Mensaje:\n{$mensaje}\n";

$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'From: Sitio Web <no-reply@' . ($_SERVER['SERVER_NAME'] ?? 'localhost') . '>',
    'Reply-To: ' . $email,
];

@mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));

$_SESSION['last_contact_ts'] = $now;

echo json_encode([
    'ok' => true,
    'message' => 'Tu mensaje fue enviado correctamente. Gracias por ponerte en contacto.',
], JSON_UNESCAPED_UNICODE);
