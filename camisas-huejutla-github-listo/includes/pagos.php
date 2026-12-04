<?php
require_once __DIR__ . '/pedidos.php';

function pagos_https(): bool { return stripos(SITE_URL, 'https://') === 0; }

/** Llamada a la API de Mercado Pago (cURL). */
function mp_api(string $metodo, string $ruta, ?array $cuerpo = null): array {
    if (MP_ACCESS_TOKEN === '') throw new RuntimeException('Falta MP_ACCESS_TOKEN en includes/config.php');
    $h = ['Authorization: Bearer ' . MP_ACCESS_TOKEN, 'Content-Type: application/json'];
    if ($metodo === 'POST') $h[] = 'X-Idempotency-Key: ' . bin2hex(random_bytes(16));
    $ch = curl_init('https://api.mercadopago.com' . $ruta);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CUSTOMREQUEST => $metodo, CURLOPT_HTTPHEADER => $h, CURLOPT_TIMEOUT => 20]);
    if ($cuerpo !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($cuerpo, JSON_UNESCAPED_UNICODE));
    $r = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
    if ($r === false) throw new RuntimeException('No se pudo conectar con Mercado Pago: ' . $err);
    $j = json_decode($r, true) ?: [];
    if ($code >= 400) throw new RuntimeException('Mercado Pago respondió ' . $code . ': ' . ($j['message'] ?? 'error'));
    return $j;
}

/** Crea la preferencia de Checkout Pro y devuelve la URL de pago (init_point). */
function mp_crear_preferencia(array $ped, array $items, array $u): string {
    $lineas = [];
    foreach ($items as $it) {
        $lineas[] = ['id' => (string)$it['producto_id'], 'title' => $it['nombre'] . ' (talla ' . $it['talla'] . ')',
                     'quantity' => (int)$it['cantidad'], 'currency_id' => 'MXN', 'unit_price' => (float)$it['precio_unitario']];
    }
    if ((float)$ped['envio'] > 0) $lineas[] = ['id' => 'envio', 'title' => 'Envío', 'quantity' => 1, 'currency_id' => 'MXN', 'unit_price' => (float)$ped['envio']];

    $cuerpo = [
        'items' => $lineas,
        'payer' => ['name' => $u['nombre'], 'email' => $u['correo']],
        'external_reference' => (string)$ped['id'],
        'statement_descriptor' => 'BORDADOS HUEJUTLA',
        'expires' => true,
        'expiration_date_from' => date('Y-m-d\TH:i:s.000P'),
        'expiration_date_to'   => date('Y-m-d\TH:i:s.000P', time() + PEDIDO_MINUTOS * 60),
    ];
    if (SOLO_TARJETA) {
        $cuerpo['payment_methods'] = ['excluded_payment_types' => [['id' => 'ticket'], ['id' => 'atm'], ['id' => 'bank_transfer']]];
    }
    // Mercado Pago descarta URLs http: back_urls y webhook solo funcionan con https (por ejemplo, con ngrok).
    if (pagos_https()) {
        $volver = SITE_URL . '/pago-resultado';
        $cuerpo['back_urls'] = ['success' => $volver, 'pending' => $volver, 'failure' => $volver];
        $cuerpo['auto_return'] = 'approved';
        $cuerpo['notification_url'] = SITE_URL . '/notificacion.php';
    }
    $j = mp_api('POST', '/checkout/preferences', $cuerpo);
    if (empty($j['init_point'])) throw new RuntimeException('Mercado Pago no devolvió la URL de pago.');
    db()->prepare('UPDATE pedidos SET mp_preference_id = ? WHERE id = ?')->execute([$j['id'] ?? null, $ped['id']]);
    return $j['init_point'];
}

function mp_obtener_pago(string $id): array { return mp_api('GET', '/v1/payments/' . rawurlencode($id)); }

/** Aplica el estado de un pago (ya consultado directamente a Mercado Pago) al pedido. */
function pago_aplicar(array $pago): ?int {
    $pid = (int)($pago['external_reference'] ?? 0);
    $ped = $pid ? pedido($pid) : null;
    if (!$ped) return null;
    // El monto pagado debe coincidir con el total del pedido guardado en NUESTRA base de datos.
    if (abs((float)($pago['transaction_amount'] ?? 0) - (float)$ped['total']) > 0.01) { error_log('Pago ' . ($pago['id'] ?? '?') . ' con monto distinto al pedido ' . $pid); return $pid; }
    $estado = $pago['status'] ?? '';
    if ($estado === 'approved') pedido_pagado($pid, (string)$pago['id']);
    elseif ($estado === 'rejected' || $estado === 'cancelled') pedido_cancelar($pid, 'rechazado');
    return $pid;   // pending / in_process: se queda pendiente
}

/** Devuelve la URL a la que se manda al comprador para pagar. */
function iniciar_pago(array $ped, array $items, array $u): string {
    if (PAGO_MODO === 'mercadopago') return mp_crear_preferencia($ped, $items, $u);
    return url('pago-demo.php?pedido=' . (int)$ped['id']);
}
