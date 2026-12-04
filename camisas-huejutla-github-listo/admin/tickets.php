<?php
require_once __DIR__ . '/_inicio.php';
require_once __DIR__ . '/../includes/correo.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    $id = (int)($_POST['id'] ?? 0); $estado = (string)($_POST['estado'] ?? ''); $sol = trim((string)($_POST['solucion'] ?? ''));
    $st = db()->prepare('SELECT * FROM tickets WHERE id = ?'); $st->execute([$id]); $t = $st->fetch();
    if ($t && array_key_exists($estado, TICKET_ESTADOS)) {
        $cierra = in_array($estado, ['resuelto', 'cerrado'], true);
        db()->prepare('UPDATE tickets SET estado = ?, solucion = ?, resuelto_en = ? WHERE id = ?')
            ->execute([$estado, $sol !== '' ? $sol : null, $cierra ? ($t['resuelto_en'] ?: date('Y-m-d H:i:s')) : null, $id]);
        if ($estado !== $t['estado'])
            enviar_correo($t['correo'], 'Tu ticket ' . $t['folio'] . ' ahora está: ' . TICKET_ESTADOS[$estado],
                "Hola {$t['nombre']},\n\nTu ticket {$t['folio']} ({$t['asunto']}) cambió a: " . TICKET_ESTADOS[$estado] . ($sol !== '' ? "\n\nRespuesta:\n$sol" : ''));
        admin_volver('tickets.php', 'Ticket ' . $t['folio'] . ' actualizado.');
    }
}
admin_cabecera('Tickets', 'tickets');
$lista = db()->query("SELECT * FROM tickets ORDER BY FIELD(estado,'abierto','en_proceso','resuelto','cerrado'), FIELD(prioridad,'alta','media','baja'), creado")->fetchAll();
?>
<section class="seccion">
  <h1>Mesa de ayuda</h1>
  <?php admin_flash(); ?>
  <div style="overflow-x:auto"><table class="tabla-admin">
    <thead><tr><th>Folio</th><th>Tipo / prioridad</th><th>Solicitante</th><th>Asunto y descripción</th><th>Atención</th></tr></thead><tbody>
    <?php foreach ($lista as $t):
        $limite = strtotime($t['creado']) + TICKET_SLA_HORAS[$t['prioridad']] * 3600;
        $fin = $t['resuelto_en'] ? strtotime($t['resuelto_en']) : time();
        $vencido = $fin > $limite; ?>
      <tr>
        <td><?= e($t['folio']) ?><br><small><?= e($t['creado']) ?></small></td>
        <td><?= e($t['tipo']) ?><br><strong><?= e($t['prioridad']) ?></strong><br><small><?= $vencido ? 'fuera de SLA' : 'dentro de SLA' ?></small></td>
        <td><?= e($t['nombre']) ?><br><small><?= e($t['correo']) ?></small><?= $t['pedido_id'] ? '<br><small>Pedido #' . (int)$t['pedido_id'] . '</small>' : '' ?></td>
        <td><strong><?= e($t['asunto']) ?></strong><br><?= nl2br(e($t['descripcion'])) ?></td>
        <td><form method="post" action="<?= e(url('admin/tickets.php')) ?>"><?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
          <select name="estado" aria-label="Estado del ticket <?= e($t['folio']) ?>"><?php foreach (TICKET_ESTADOS as $k => $n) echo '<option value="' . e($k) . '"' . ($t['estado'] === $k ? ' selected' : '') . '>' . e($n) . '</option>'; ?></select>
          <textarea name="solucion" rows="3" placeholder="Respuesta o solución" aria-label="Solución del ticket <?= e($t['folio']) ?>"><?= e((string)$t['solucion']) ?></textarea>
          <button class="boton" type="submit">Guardar</button></form></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
