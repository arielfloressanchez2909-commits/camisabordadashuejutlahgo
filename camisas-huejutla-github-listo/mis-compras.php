<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/pedidos.php';
$u = requiere_login('mis-compras');
pedidos_expirar();
$st = db()->prepare('SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY id DESC'); $st->execute([$u['id']]);
$lista = $st->fetchAll();
$seo = ['title' => 'Mis compras | Bordados de Huejutla', 'description' => 'Consulta el estado de tus pedidos.', 'robots' => 'noindex,nofollow', 'canonical' => url('mis-compras')];
include __DIR__ . '/includes/header.php';
?>
<section class="seccion">
  <h1>Mis compras</h1>
  <p class="lead">Hola, <?= e($u['nombre']) ?>.</p>
  <?php if (!$lista): ?>
    <p>Aún no tienes pedidos.</p><p><a class="boton" href="<?= url('catalogo') ?>">Ver el catálogo</a></p>
  <?php else: ?>
    <div class="pedidos">
    <?php foreach ($lista as $p): ?>
      <a class="pedido-fila" href="<?= url('pedido/' . $p['id']) ?>">
        <strong>Pedido #<?= (int)$p['id'] ?></strong>
        <span><?= e(date('d/m/Y H:i', strtotime($p['creado']))) ?></span>
        <span><?= precio((float)$p['total']) ?></span>
        <span class="estado estado-<?= e($p['estado']) ?>"><?= e(ESTADOS_PEDIDO[$p['estado']] ?? $p['estado']) ?></span>
      </a>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>
  <form method="post" action="<?= url('salir') ?>"><?= csrf_campo() ?><button class="boton boton-claro" type="submit">Cerrar sesión</button></form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
