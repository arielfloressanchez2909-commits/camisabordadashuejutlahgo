<?php
require_once __DIR__ . '/correo.php';
const ESTADOS_PEDIDO = [
    'pendiente' => 'Pago pendiente', 'pagado' => 'Pagado', 'rechazado' => 'Pago rechazado',
    'cancelado' => 'Cancelado', 'enviado' => 'Enviado', 'revision' => 'En revisión',
];

function pedido(int $id): ?array {
    $st = db()->prepare('SELECT * FROM pedidos WHERE id = ?'); $st->execute([$id]);
    return $st->fetch() ?: null;
}
function pedido_items(int $id): array {
    $st = db()->prepare('SELECT * FROM pedido_items WHERE pedido_id = ? ORDER BY id'); $st->execute([$id]);
    return $st->fetchAll();
}

/** Crea el pedido y RESERVA las piezas (resta existencias) en una sola transacción. */
function crear_pedido(array $u, array $d, array $items, array $tot, string $metodo): int {
    $pdo = db(); $pdo->beginTransaction();
    try {
        $res = $pdo->prepare('UPDATE producto_tallas SET stock = stock - ? WHERE producto_id = ? AND talla = ? AND stock >= ?');
        foreach ($items as $it) {
            $res->execute([$it['cantidad'], $it['id'], $it['talla'], $it['cantidad']]);
            if ($res->rowCount() !== 1) throw new RuntimeException('Ya no hay existencias de ' . $it['nombre'] . ' en talla ' . $it['talla'] . '. Actualiza tu carrito.');
        }
        $st = $pdo->prepare('INSERT INTO pedidos (usuario_id, subtotal, envio, total, nombre_envio, telefono, calle, colonia, ciudad, entidad, cp, referencias, metodo)
                             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $st->execute([$u['id'], $tot['subtotal'], $tot['envio'], $tot['total'], $d['nombre'], $d['telefono'], $d['calle'],
                      $d['colonia'], $d['ciudad'], $d['entidad'], $d['cp'], $d['referencias'] ?: null, $metodo]);
        $id = (int)$pdo->lastInsertId();
        $si = $pdo->prepare('INSERT INTO pedido_items (pedido_id, producto_id, nombre, talla, cantidad, precio_unitario) VALUES (?,?,?,?,?,?)');
        foreach ($items as $it) $si->execute([$id, $it['id'], $it['nombre'], $it['talla'], $it['cantidad'], $it['precio']]);
        $pdo->commit();
        return $id;
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
}

/** Cancela (o marca rechazado) un pedido PENDIENTE y devuelve las piezas al inventario. */
function pedido_cancelar(int $id, string $nuevo = 'cancelado'): bool {
    $pdo = db(); $pdo->beginTransaction();
    try {
        $st = $pdo->prepare('SELECT estado FROM pedidos WHERE id = ? FOR UPDATE'); $st->execute([$id]);
        if ($st->fetchColumn() !== 'pendiente') { $pdo->rollBack(); return false; }
        $rep = $pdo->prepare('UPDATE producto_tallas SET stock = stock + ? WHERE producto_id = ? AND talla = ?');
        foreach (pedido_items($id) as $it) $rep->execute([$it['cantidad'], $it['producto_id'], $it['talla']]);
        $pdo->prepare('UPDATE pedidos SET estado = ? WHERE id = ?')->execute([$nuevo, $id]);
        $pdo->commit(); return true;
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
}

/** Marca como pagado. Si el pedido ya se había liberado, intenta reservar de nuevo; si no alcanza, queda "en revisión" (reembolso manual). */
function pedido_pagado(int $id, string $paymentId): void {
    $pdo = db(); $pdo->beginTransaction();
    try {
        $st = $pdo->prepare('SELECT estado FROM pedidos WHERE id = ? FOR UPDATE'); $st->execute([$id]);
        $estado = $st->fetchColumn();
        if ($estado === false || in_array($estado, ['pagado', 'enviado', 'revision'], true)) { $pdo->rollBack(); return; }
        $nuevo = 'pagado';
        if ($estado !== 'pendiente') {   // cancelado o rechazado: las piezas ya volvieron al inventario
            $res = $pdo->prepare('UPDATE producto_tallas SET stock = stock - ? WHERE producto_id = ? AND talla = ? AND stock >= ?');
            foreach (pedido_items($id) as $it) {
                $res->execute([$it['cantidad'], $it['producto_id'], $it['talla'], $it['cantidad']]);
                if ($res->rowCount() !== 1) { $nuevo = 'revision'; break; }
            }
            if ($nuevo === 'revision') { $pdo->rollBack(); $pdo->beginTransaction(); }
        }
        $pdo->prepare('UPDATE pedidos SET estado = ?, mp_payment_id = ?, pagado_en = NOW() WHERE id = ?')->execute([$nuevo, $paymentId, $id]);
        $pdo->commit();
        correo_pedido($id, $nuevo);
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
}

/** Libera las piezas de pedidos pendientes que superaron el tiempo para pagar. */
function pedidos_expirar(): void {
    $st = db()->prepare('SELECT id FROM pedidos WHERE estado = \'pendiente\' AND creado < (NOW() - INTERVAL ' . (int)PEDIDO_MINUTOS . ' MINUTE)');
    $st->execute();
    foreach ($st->fetchAll(PDO::FETCH_COLUMN) as $id) pedido_cancelar((int)$id, 'cancelado');
}
