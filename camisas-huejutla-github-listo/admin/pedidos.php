<?php
require_once __DIR__ . '/_inicio.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    $id = (int)($_POST['id'] ?? 0); $estado = (string)($_POST['estado'] ?? '');
    if ($id && array_key_exists($estado, ESTADOS_PEDIDO)) {
        $ped = pedido($id);
        if ($ped && $estado === 'cancelado' && $ped['estado'] === 'pendiente') {
            pedido_cancelar($id, 'cancelado');                         // devuelve las piezas al inventario
        } elseif ($ped) {
            db()->prepare('UPDATE pedidos SET estado = ? WHERE id = ?')->execute([$estado, $id]);
            if ($estado === 'enviado' && $ped['estado'] !== 'enviado') correo_pedido_enviado($id);
        }
        admin_volver('pedidos.php', "Pedido #$id actualizado.");
    }
}
admin_cabecera('Pedidos', 'pedidos');
$lista = db()->query('SELECT p.*, u.correo FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id ORDER BY p.id DESC LIMIT 100')->fetchAll();
?>
<section class="seccion">
  <h1>Pedidos</h1>
  <?php admin_flash(); ?>
  <div style="overflow-x:auto"><table class="tabla-admin">
    <thead><tr><th>#</th><th>Fecha</th><th>Cliente</th><th>Total</th><th>Envío a</th><th>Estado</th></tr></thead><tbody>
    <?php foreach ($lista as $p): ?>
      <tr>
        <td><?= (int)$p['id'] ?></td><td><?= e($p['creado']) ?></td>
        <td><?= e($p['nombre_envio']) ?><br><small><?= e($p['correo']) ?></small></td>
        <td><?= e(precio((float)$p['total'])) ?></td>
        <td><?= e($p['ciudad'] . ', ' . $p['entidad']) ?></td>
        <td><form method="post" action="<?= e(url('admin/pedidos.php')) ?>"><?= csrf_campo() ?>
          <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
          <select name="estado" aria-label="Estado del pedido <?= (int)$p['id'] ?>"><?php foreach (ESTADOS_PEDIDO as $k => $n) echo '<option value="' . e($k) . '"' . ($p['estado'] === $k ? ' selected' : '') . '>' . e($n) . '</option>'; ?></select>
          <button class="boton" type="submit">Guardar</button></form></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
