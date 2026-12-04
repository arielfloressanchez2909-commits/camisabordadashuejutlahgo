<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/pedidos.php';
$u = requiere_login('mis-compras');
$id = (int)($_GET['id'] ?? 0);
$p = $id ? pedido($id) : null;
if (!$p || (int)$p['usuario_id'] !== (int)$u['id']) { http_response_code(404); include __DIR__ . '/404.php'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    if (($_POST['accion'] ?? '') === 'cancelar') {
        $_SESSION['flash'] = pedido_cancelar($id, 'cancelado') ? 'Pedido cancelado. Las piezas volvieron al catálogo.' : 'Este pedido ya no se puede cancelar.';
    }
    ir('pedido/' . $id);
}
$items = pedido_items($id);
$seo = ['title' => 'Pedido #' . $id . ' | Bordados de Huejutla', 'description' => 'Detalle de tu pedido.', 'robots' => 'noindex,nofollow', 'canonical' => url('pedido/' . $id)];
include __DIR__ . '/includes/header.php';
?>
<section class="seccion">
  <nav class="migas" aria-label="Ruta"><a href="<?= url('mis-compras') ?>">Mis compras</a> / Pedido #<?= (int)$id ?></nav>
  <h1>Pedido #<?= (int)$id ?> <span class="estado estado-<?= e($p['estado']) ?>"><?= e(ESTADOS_PEDIDO[$p['estado']] ?? $p['estado']) ?></span></h1>
  <?php if ($p['estado'] === 'pagado'): ?><p class="aviso aviso-ok" role="status">Pago recibido. Preparamos tu pedido y te avisaremos cuando salga.</p>
  <?php elseif ($p['estado'] === 'revision'): ?><p class="aviso aviso-error">Recibimos tu pago, pero ya no había existencias. Te contactaremos para devolverte el dinero o cambiar la pieza.</p>
  <?php elseif ($p['estado'] === 'rechazado'): ?><p class="aviso aviso-error">El pago fue rechazado. Puedes volver a elegir tus camisas y probar con otra tarjeta.</p><?php endif; ?>

  <div class="compra">
    <div>
      <h2>Productos</h2>
      <ul class="mini">
        <?php foreach ($items as $it): ?><li><?= (int)$it['cantidad'] ?> × <?= e($it['nombre']) ?> (talla <?= e($it['talla']) ?>) <span><?= precio((float)$it['precio_unitario'] * (int)$it['cantidad']) ?></span></li><?php endforeach; ?>
      </ul>
      <h2>Envío a</h2>
      <p><?= e($p['nombre_envio']) ?> · Tel. <?= e($p['telefono']) ?><br><?= e($p['calle']) ?>, <?= e($p['colonia']) ?><br><?= e($p['ciudad']) ?>, <?= e($p['entidad']) ?>, C.P. <?= e($p['cp']) ?><?= $p['referencias'] ? '<br>Referencias: ' . e($p['referencias']) : '' ?></p>
    </div>
    <aside class="resumen">
      <h2>Pago</h2>
      <dl>
        <dt>Productos</dt><dd><?= precio((float)$p['subtotal']) ?></dd>
        <dt>Envío</dt><dd><?= (float)$p['envio'] > 0 ? precio((float)$p['envio']) : 'Gratis' ?></dd>
        <dt class="total">Total</dt><dd class="total"><?= precio((float)$p['total']) ?></dd>
      </dl>
      <?php if ($p['estado'] === 'pendiente'): ?>
        <form method="post" action="<?= url('pagar.php') ?>"><?= csrf_campo() ?><input type="hidden" name="pedido" value="<?= (int)$id ?>"><button class="boton" type="submit">Pagar ahora</button></form>
        <form method="post" action="<?= url('pedido/' . $id) ?>"><?= csrf_campo() ?><input type="hidden" name="accion" value="cancelar"><button class="boton boton-claro" type="submit">Cancelar pedido</button></form>
        <p class="nota">Si no pagas en <?= (int)PEDIDO_MINUTOS ?> minutos, el pedido se cancela solo.</p>
      <?php endif; ?>
    </aside>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
