<?php
// Endpoint de monitoreo (UptimeRobot y pipeline): estado del sitio y tiempo de respuesta de la base de datos.
require_once __DIR__ . '/includes/db.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');
header('Cache-Control: no-store');
$t0 = microtime(true); $dbOk = false;
try { db()->query('SELECT 1'); $dbOk = true; } catch (Throwable $e) {}
$ms = round((microtime(true) - $t0) * 1000, 1);
http_response_code($dbOk ? 200 : 503);
echo json_encode(['status' => $dbOk ? 'ok' : 'error', 'base_de_datos' => $dbOk ? 'ok' : 'sin conexion',
                  'db_ms' => $ms, 'php' => PHP_VERSION, 'hora' => date('c')]);
