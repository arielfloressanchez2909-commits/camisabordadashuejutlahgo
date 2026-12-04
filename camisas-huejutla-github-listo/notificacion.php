<?php
// Webhook de Mercado Pago (necesita URL pública https). No confía en lo que llega: vuelve a consultar el pago con nuestro token.
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/pagos.php';
$cuerpo = json_decode(file_get_contents('php://input') ?: '', true) ?: [];
$tipo = (string)($_GET['type'] ?? $_GET['topic'] ?? $cuerpo['type'] ?? '');
$id = (string)($_GET['data_id'] ?? $_GET['id'] ?? ($cuerpo['data']['id'] ?? ''));   // PHP convierte "data.id" en "data_id"
if ($tipo === 'payment' && ctype_digit($id)) {
    try { pago_aplicar(mp_obtener_pago($id)); }
    catch (Throwable $e) { error_log('Webhook: ' . $e->getMessage()); http_response_code(500); exit; }
}
http_response_code(200);
echo 'ok';
