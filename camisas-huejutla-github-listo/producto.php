<?php
require_once __DIR__ . '/includes/sesion.php';
$p = producto($_GET['slug'] ?? '');
if (!$p) { http_response_code(404); include __DIR__ . '/404.php'; exit; }
require_once __DIR__ . '/includes/pedidos.php';
pedidos_expirar();
$st = db()->prepare('SELECT talla, stock FROM producto_tallas WHERE producto_id = ? ORDER BY orden');
$st->execute([$p['id']]);
$tallas = $st->fetchAll();
$hayStock = (bool)array_filter($tallas, fn($t) => (int)$t['stock'] > 0);
$esNino = $p['cat_slug'] === 'camisas-ninos';

$seo = [
  'title' => $p['meta_title'],
  'description' => $p['meta_description'],
  'canonical' => url('camisa/' . $p['slug']),
  'image' => 'assets/img/' . $p['imagen'],
  'type' => 'product',
  'schema' => [
    '@context' => 'https://schema.org', '@type' => 'Product',
    'name' => $p['nombre'], 'image' => SITE_URL . '/assets/img/' . $p['imagen'],
    'description' => $p['meta_description'], 'material' => $p['tela'],
    'brand' => ['@type' => 'Brand', 'name' => SITE_NAME],
    'offers' => ['@type' => 'Offer', 'priceCurrency' => 'MXN', 'price' => number_format((float)$p['precio'], 2, '.', ''),
                 'availability' => $hayStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                 'url' => SITE_URL . '/camisa/' . $p['slug']],
  ],
];
include __DIR__ . '/includes/header.php';
$wa = 'https://wa.me/' . WHATSAPP . '?text=' . rawurlencode('Hola, tengo una duda sobre: ' . $p['nombre']);
$relacionados = array_filter(productos($p['cat_slug']), fn($r) => $r['id'] != $p['id']);
?>
<section class="seccion ficha">
  <nav class="migas" aria-label="Ruta"><a href="<?= url('') ?>">Inicio</a> / <a href="<?= url('categoria/' . $p['cat_slug']) ?>"><?= e($p['categoria']) ?></a> / <?= e($p['nombre']) ?></nav>
  <img src="<?= url('assets/img/' . $p['imagen']) ?>" width="800" height="800" alt="<?= e($p['alt_imagen']) ?>" title="<?= e($p['title_imagen']) ?>">
  <div>
    <h1><?= e($p['nombre']) ?></h1>
    <p class="tarjeta-precio"><?= precio((float)$p['precio']) ?></p>
    <p class="nota"><?= ((float)$p['precio'] >= ENVIO_GRATIS_DESDE) ? 'Envío gratis.' : 'Envío gratis en compras desde ' . precio(ENVIO_GRATIS_DESDE) . '.' ?></p>
    <p><?= e($p['descripcion']) ?></p>

    <?php if ($hayStock): ?>
    <form method="post" action="<?= url('carrito') ?>" class="comprar">
      <?= csrf_campo() ?>
      <input type="hidden" name="producto" value="<?= (int)$p['id'] ?>">
      <input type="hidden" name="slug" value="<?= e($p['slug']) ?>">
      <fieldset class="tallas">
        <legend><?= $esNino ? 'Talla (edad aproximada)' : 'Talla' ?></legend>
        <?php foreach ($tallas as $t): $s = (int)$t['stock']; ?>
          <label class="talla<?= $s < 1 ? ' agotada' : '' ?>">
            <input type="radio" name="talla" value="<?= e($t['talla']) ?>" required <?= $s < 1 ? 'disabled' : '' ?>>
            <span><?= e($t['talla']) ?></span>
            <?php if ($s < 1): ?><small>Agotada</small><?php elseif ($s <= 3): ?><small>Quedan <?= $s ?></small><?php endif; ?>
          </label>
        <?php endforeach; ?>
      </fieldset>
      <p><label for="cantidad">Cantidad</label><input class="cant" id="cantidad" name="cantidad" type="number" value="1" min="1" max="10"></p>
      <button class="boton" type="submit" name="accion" value="comprar">Comprar ahora</button>
      <button class="boton boton-claro" type="submit" name="accion" value="agregar">Agregar al carrito</button>
    </form>
    <?php else: ?>
      <p class="aviso aviso-error">Este modelo está agotado por ahora. <a href="<?= url('contacto?producto=' . $p['id']) ?>">Pregúntanos cuándo vuelve</a>.</p>
    <?php endif; ?>

    <h2>Detalles de la prenda</h2>
    <ul class="detalles">
      <li><strong>Motivo bordado:</strong> <?= e($p['motivo']) ?></li>
      <li><strong>Tela:</strong> <?= e($p['tela']) ?></li>
      <li><strong>Técnica:</strong> punto de cruz hecho a mano</li>
      <li><strong>Origen:</strong> Huejutla de Reyes, Hidalgo</li>
    </ul>
    <p><a href="<?= e($wa) ?>" target="_blank" rel="noopener">¿Dudas con la talla? Escríbenos por WhatsApp</a></p>
  </div>
</section>
<?php if ($relacionados): ?>
<section class="seccion">
  <h2>Más de <?= e(mb_strtolower($p['categoria'])) ?></h2>
  <div class="rejilla">
    <?php foreach (array_slice($relacionados, 0, 4) as $r) { $p2 = $p; $p = $r; include __DIR__ . '/includes/tarjeta.php'; $p = $p2; } ?>
  </div>
</section>
<?php endif; include __DIR__ . '/includes/footer.php'; ?>
