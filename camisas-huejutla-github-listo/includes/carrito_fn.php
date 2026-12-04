<?php
// El carrito vive en la sesión: clave "idProducto|talla" => cantidad.
// Los precios NUNCA vienen del navegador: siempre se leen de la base de datos.
function carrito(): array { return $_SESSION['carrito'] ?? []; }
function carrito_cantidad(): int { return (int)array_sum(carrito()); }

function carrito_agregar(int $pid, string $talla, int $cant): ?string {
    $cant = max(1, min(10, $cant));
    $st = db()->prepare('SELECT stock FROM producto_tallas WHERE producto_id = ? AND talla = ?');
    $st->execute([$pid, $talla]);
    $stock = $st->fetchColumn();
    if ($stock === false) return 'Elige una talla disponible.';
    $stock = (int)$stock;
    $k = $pid . '|' . $talla;
    $actual = $_SESSION['carrito'][$k] ?? 0;
    if ($stock < 1) return 'La talla ' . $talla . ' está agotada.';
    if ($actual + $cant > $stock) return 'Solo quedan ' . $stock . ' piezas en talla ' . $talla . '.';
    $_SESSION['carrito'][$k] = $actual + $cant;
    return null;
}

function carrito_items(): array {
    $items = [];
    $st = db()->prepare('SELECT p.id, p.nombre, p.slug, p.imagen, p.alt_imagen, p.title_imagen, p.precio, t.stock
                         FROM productos p JOIN producto_tallas t ON t.producto_id = p.id AND t.talla = ? WHERE p.id = ?');
    foreach (carrito() as $k => $cant) {
        [$pid, $talla] = array_pad(explode('|', (string)$k, 2), 2, '');
        $st->execute([$talla, (int)$pid]);
        $r = $st->fetch();
        $cant = $r ? min((int)$cant, (int)$r['stock']) : 0;
        if ($cant < 1) { unset($_SESSION['carrito'][$k]); continue; }
        $_SESSION['carrito'][$k] = $cant;
        $r['clave'] = $k; $r['talla'] = $talla; $r['cantidad'] = $cant;
        $r['precio'] = round((float)$r['precio'], 2);
        $r['subtotal'] = round($r['precio'] * $cant, 2);
        $items[] = $r;
    }
    return $items;
}

function carrito_totales(array $items): array {
    $sub = round(array_sum(array_column($items, 'subtotal')), 2);
    $envio = ($sub <= 0 || $sub >= ENVIO_GRATIS_DESDE) ? 0.00 : ENVIO_COSTO;
    return ['subtotal' => $sub, 'envio' => $envio, 'total' => round($sub + $envio, 2)];
}
