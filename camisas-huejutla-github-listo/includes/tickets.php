<?php
const TICKET_ESTADOS = ['abierto' => 'Abierto', 'en_proceso' => 'En proceso', 'resuelto' => 'Resuelto', 'cerrado' => 'Cerrado'];
const TICKET_CATEGORIAS = ['pedido' => 'Mi pedido', 'pago' => 'Pago', 'cuenta' => 'Mi cuenta', 'sitio' => 'Falla del sitio web', 'producto' => 'Producto o talla', 'otro' => 'Otro'];
// Tiempos objetivo de atención (SLA) en horas, por prioridad. Se documentan en docs/itil.md
const TICKET_SLA_HORAS = ['alta' => 4, 'media' => 24, 'baja' => 72];

function ticket_crear(array $d): string {
    $folio = 'T' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    db()->prepare('INSERT INTO tickets (folio, tipo, categoria, prioridad, nombre, correo, pedido_id, asunto, descripcion) VALUES (?,?,?,?,?,?,?,?,?)')
        ->execute([$folio, $d['tipo'], $d['categoria'], $d['prioridad'], $d['nombre'], $d['correo'], $d['pedido_id'] ?: null, $d['asunto'], $d['descripcion']]);
    $sla = TICKET_SLA_HORAS[$d['prioridad']];
    enviar_correo($d['correo'], "Recibimos tu $d[tipo] $folio",
        "Hola {$d['nombre']},\n\nRegistramos tu {$d['tipo']} con folio $folio.\nAsunto: {$d['asunto']}\nPrioridad: {$d['prioridad']} (respuesta objetivo: $sla horas).\n\nPuedes consultar su estado en " . SITE_URL . "/soporte con tu folio y correo.");
    enviar_correo(CORREO_TIENDA, "Nuevo ticket $folio ($d[prioridad])", "{$d['tipo']} de {$d['nombre']} <{$d['correo']}>: {$d['asunto']}\n\n{$d['descripcion']}");
    return $folio;
}
function ticket_buscar(string $folio, string $correo): ?array {
    $st = db()->prepare('SELECT * FROM tickets WHERE folio = ? AND correo = ?'); $st->execute([strtoupper(trim($folio)), trim($correo)]);
    return $st->fetch() ?: null;
}
