<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/carrito_fn.php';
require_once __DIR__ . '/includes/pedidos.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    $acc = $_POST['accion'] ?? '';
    if ($acc === 'agregar' || $acc === 'comprar') {
        $err = carrito_agregar((int)($_POST['producto'] ?? 0), (string)($_POST['talla'] ?? ''), (int)($_POST['cantidad'] ?? 1));
        if ($err) {
            $_SESSION['flash'] = $err;
            $slug = preg_replace('/[^a-z0-9-]/', '', (string)($_POST['slug'] ?? ''));
            ir($slug ? 'camisa/' . $slug : 'catalogo');
        }
        ir($acc === 'comprar' ? 'checkout' : 'carrito');
    }
    if ($acc === 'actualizar' && is_array($_POST['cant'] ?? null)) {
        foreach ($_POST['cant'] as $k => $n) {
            if (!isset($_SESSION['carrito'][$k]) || !is_scalar($n)) continue;
            $n = (int)$n;
            if ($n <= 0) unset($_SESSION['carrito'][$k]); else $_SESSION['carrito'][$k] = min($n, 10);
        }
        ir('carrito');
    }
    if ($acc === 'quitar') { unset($_SESSION['carrito'][(string)($_POST['clave'] ?? '')]); ir('carrito'); }
    ir('carrito');
}

pedidos_expirar();
$seo = ['title' => 'Carrito de compras | Bordados de Huejutla', 'description' => 'Revisa las camisas bordadas de tu carrito.', 'robots' => 'noindex,nofollow', 'canonical' => url('carrito')];
include __DIR__ . '/includes/header.php';
$items = carrito_items();
$tot = carrito_totales($items);
?>
<section class="seccion">
  <h1>Tu carrito</h1>
  <?php if (!$items): ?>
    <p class="lead">Tu carrito está vacío. Elige una camisa del catálogo.</p>
    <p><a class="boton" href="<?= url('catalogo') ?>">Ver el catálogo</a></p>
  <?php else: ?>
  <div class="compra">
    <form method="post" action="<?= url('carrito') ?>" class="lineas">
      <?= csrf_campo() ?><input type="hidden" name="accion" value="actualizar">
      <?php foreach ($items as $it): ?>
      <div class="linea">
        <a href="<?= url('camisa/' . $it['slug']) ?>"><img src="<?= url('assets/img/' . $it['imagen']) ?>" width="96" height="96" alt="<?= e($it['alt_imagen']) ?>" title="<?= e($it['title_imagen']) ?>"></a>
        <div>
          <h2 class="linea-nombre"><a href="<?= url('camisa/' . $it['slug']) ?>"><?= e($it['nombre']) ?></a></h2>
          <p class="nota">Talla <?= e($it['talla']) ?> · <?= precio($it['precio']) ?> c/u</p>
          <label>Cantidad
            <input class="cant" type="number" name="cant[<?= e($it['clave']) ?>]" value="<?= (int)$it['cantidad'] ?>" min="0" max="<?= min(10, (int)$it['stock']) ?>">
          </label>
        </div>
        <div class="linea-precio"><?= precio($it['subtotal']) ?>
          <button class="enlace" type="submit" form="quitar-<?= md5($it['clave']) ?>">Quitar</button></div>
      </div>
      <?php endforeach; ?>
      <button class="boton boton-claro" type="submit">Actualizar cantidades</button>
    </form>
    <?php foreach ($items as $it): ?>
      <form id="quitar-<?= md5($it['clave']) ?>" method="post" action="<?= url('carrito') ?>" hidden>
        <?= csrf_campo() ?><input type="hidden" name="accion" value="quitar"><input type="hidden" name="clave" value="<?= e($it['clave']) ?>">
      </form>
    <?php endforeach; ?>
    <aside class="resumen">
      <h2>Resumen</h2>
      <dl>
        <dt>Productos</dt><dd><?= precio($tot['subtotal']) ?></dd>
        <dt>Envío</dt><dd><?= $tot['envio'] > 0 ? precio($tot['envio']) : 'Gratis' ?></dd>
        <dt class="total">Total</dt><dd class="total"><?= precio($tot['total']) ?></dd>
      </dl>
      <?php if ($tot['envio'] > 0): ?><p class="nota">Envío gratis desde <?= precio(ENVIO_GRATIS_DESDE) ?>.</p><?php endif; ?>
      <a class="boton" href="<?= url('checkout') ?>">Continuar compra</a>
    </aside>
  </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
