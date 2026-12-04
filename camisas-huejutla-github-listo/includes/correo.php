<?php
// Envío de correos. Siempre deja copia en storage/correos.log (útil en XAMPP, donde mail() normalmente no está configurado).
function enviar_correo(string $para, string $asunto, string $texto): bool {
    $para   = trim(str_replace(["\r", "\n"], '', $para));
    $asunto = trim(str_replace(["\r", "\n"], ' ', $asunto));
    if (!filter_var($para, FILTER_VALIDATE_EMAIL)) return false;
    $ok = false;
    if (CORREOS_ACTIVOS) {
        $cab = "From: " . SITE_NAME . " <" . CORREO_TIENDA . ">\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        $ok = @mail($para, '=?UTF-8?B?' . base64_encode($asunto) . '?=', $texto, $cab);
    }
    $dir = __DIR__ . '/../storage';
    if (is_dir($dir) && is_writable($dir)) {
        @file_put_contents($dir . '/correos.log',
            '[' . date('Y-m-d H:i:s') . '] ' . ($ok ? 'ENVIADO' : 'REGISTRADO') . " a $para | $asunto\n$texto\n----\n", FILE_APPEND | LOCK_EX);
    }
    return $ok;
}

function correo_bienvenida(string $nombre, string $correo): void {
    enviar_correo($correo, '¡Bienvenido a ' . SITE_NAME . '!',
        "Hola $nombre,\n\nTu cuenta quedó creada. Ya puedes comprar camisas y blusas bordadas a mano en " . SITE_URL . "/catalogo\n\nGracias por apoyar a las bordadoras de Huejutla.");
}

/** Confirmación al cliente cuando el pedido queda pagado (o en revisión). */
function correo_pedido(int $pedidoId, string $estado): void {
    try {
        $st = db()->prepare('SELECT p.*, u.correo, u.nombre FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id WHERE p.id = ?');
        $st->execute([$pedidoId]); $p = $st->fetch();
        if (!$p) return;
        $it = db()->prepare('SELECT nombre, talla, cantidad, precio_unitario FROM pedido_items WHERE pedido_id = ?');
        $it->execute([$pedidoId]);
        $lineas = '';
        foreach ($it->fetchAll() as $i) $lineas .= '- ' . $i['cantidad'] . ' x ' . $i['nombre'] . ' (talla ' . $i['talla'] . ') $' . number_format((float)$i['precio_unitario'], 2) . "\n";
        $msg = $estado === 'pagado'
            ? "Hola {$p['nombre']},\n\nRecibimos tu pago del pedido #$pedidoId.\n\n$lineas\nTotal: $" . number_format((float)$p['total'], 2) . " MXN\nEnvío a: {$p['calle']}, {$p['colonia']}, {$p['ciudad']}, {$p['entidad']} CP {$p['cp']}\n\nSigue tu pedido en " . SITE_URL . "/pedido/$pedidoId"
            : "Hola {$p['nombre']},\n\nTu pago del pedido #$pedidoId llegó, pero alguna pieza ya no estaba disponible. Lo estamos revisando y te contactaremos para resolverlo (cambio o reembolso).";
        enviar_correo($p['correo'], ($estado === 'pagado' ? 'Pago confirmado' : 'Pedido en revisión') . " - pedido #$pedidoId", $msg);
        enviar_correo(CORREO_TIENDA, "Nuevo pedido #$pedidoId ($estado)", "Pedido #$pedidoId de {$p['nombre']} por $" . number_format((float)$p['total'], 2) . " MXN. Estado: $estado.");
    } catch (Throwable $e) { /* el correo nunca debe romper el pago */ }
}

function correo_pedido_enviado(int $pedidoId): void {
    try {
        $st = db()->prepare('SELECT u.correo, u.nombre FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id WHERE p.id = ?');
        $st->execute([$pedidoId]); $p = $st->fetch();
        if ($p) enviar_correo($p['correo'], "Tu pedido #$pedidoId va en camino", "Hola {$p['nombre']},\n\nTu pedido #$pedidoId ya fue enviado. Detalle: " . SITE_URL . "/pedido/$pedidoId");
    } catch (Throwable $e) {}
}
