<?php
// A esta página regresa Mercado Pago. Los datos de la URL NO se creen: se consulta el pago directo a la API.
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/pagos.php';
$u = requiere_login('mis-compras');
$pagoId = (string)($_GET['payment_id'] ?? $_GET['collection_id'] ?? '');
$destino = 'mis-compras';
if (PAGO_MODO === 'mercadopago' && ctype_digit($pagoId)) {
    try {
        $pid = pago_aplicar(mp_obtener_pago($pagoId));
        $ped = $pid ? pedido($pid) : null;
        if ($ped && (int)$ped['usuario_id'] === (int)$u['id']) $destino = 'pedido/' . $pid;
    } catch (Throwable $e) { error_log('Resultado de pago: ' . $e->getMessage()); }
}
ir($destino);
