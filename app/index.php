<?php
declare(strict_types=1);

// Identidad del runtime HTTP; no ejecuta comandos ni procesa cargas.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

echo json_encode([
    'laboratorio' => 'PHP2Shell',
    'php_version' => PHP_VERSION,
    'sapi' => PHP_SAPI,
    'memory_limit' => ini_get('memory_limit'),
    'upload_progress_enabled' => ini_get('session.upload_progress.enabled'),
    'nota' => 'Identidad del entorno; no constituye una prueba de explotabilidad.',
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
