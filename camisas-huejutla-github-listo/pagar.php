<?php
// Reintentar el pago de un pedido pendiente
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/pagos.php';
$u = requiere_login('mis-compras');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') ir('mis-compras');
post_valido();
$id = (int)($_POST['pedido'] ?? 0);
$ped = $id ? pedido($id) : null;
if (!$ped || (int)$ped['usuario_id'] !== (int)$u['id'] || $ped['estado'] !== 'pendiente') ir('mis-compras');
try {
    header('Location: ' . iniciar_pago($ped, pedido_items($id), $u)); exit;
} catch (Throwable $e) {
    error_log('Pago: ' . $e->getMessage());
    $_SESSION['flash'] = 'No pudimos iniciar el pago. Intenta de nuevo en unos minutos.';
    ir('pedido/' . $id);
}
