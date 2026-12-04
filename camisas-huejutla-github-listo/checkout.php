<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/carrito_fn.php';
require_once __DIR__ . '/includes/pagos.php';

$u = requiere_login('checkout');
pedidos_expirar();
$items = carrito_items();
if (!$items) ir('carrito');
$tot = carrito_totales($items);

$ENTIDADES = ['Aguascalientes','Baja California','Baja California Sur','Campeche','Chiapas','Chihuahua','Ciudad de México','Coahuila','Colima','Durango','Estado de México','Guanajuato','Guerrero','Hidalgo','Jalisco','Michoacán','Morelos','Nayarit','Nuevo León','Oaxaca','Puebla','Querétaro','Quintana Roo','San Luis Potosí','Sinaloa','Sonora','Tabasco','Tamaulipas','Tlaxcala','Veracruz','Yucatán','Zacatecas'];
$v = ['nombre' => $u['nombre'], 'telefono' => $u['telefono'] ?? '', 'calle' => '', 'colonia' => '', 'ciudad' => '', 'entidad' => 'Hidalgo', 'cp' => '', 'referencias' => ''];
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    foreach ($v as $k => $_) $v[$k] = trim((string)($_POST[$k] ?? ''));
    $v['telefono'] = preg_replace('/\D/', '', $v['telefono']);
    if ($v['nombre'] === '' || mb_strlen($v['nombre']) > 100) $errores[] = 'Escribe el nombre de quien recibe.';
    if (!preg_match('/^\d{10}$/', $v['telefono'])) $errores[] = 'El teléfono debe tener 10 dígitos.';
    if ($v['calle'] === '' || mb_strlen($v['calle']) > 150) $errores[] = 'Escribe la calle y el número.';
    if ($v['colonia'] === '') $errores[] = 'Escribe la colonia.';
    if ($v['ciudad'] === '') $errores[] = 'Escribe la ciudad o municipio.';
    if (!in_array($v['entidad'], $ENTIDADES, true)) $errores[] = 'Elige un estado de la lista.';
    if (!preg_match('/^\d{5}$/', $v['cp'])) $errores[] = 'El código postal debe tener 5 dígitos.';
    $v['referencias'] = mb_substr($v['referencias'], 0, 200);

    if (!$errores) {
        $id = null;
        try { $id = crear_pedido($u, $v, $items, $tot, PAGO_MODO); }
        catch (RuntimeException $e) { $errores[] = $e->getMessage(); }
        if ($id) {
            try {
                $destino = iniciar_pago(pedido($id), pedido_items($id), $u);
                $_SESSION['carrito'] = [];
                header('Location: ' . $destino); exit;
            } catch (Throwable $e) {
                error_log('Pago: ' . $e->getMessage());
                pedido_cancelar($id, 'cancelado');   // devuelve las piezas al inventario
                $errores[] = 'No pudimos iniciar el pago. Tu carrito sigue guardado; intenta de nuevo en unos minutos.';
            }
        }
    }
}

$seo = ['title' => 'Datos de envío y pago | Bordados de Huejutla', 'description' => 'Confirma tu dirección y paga con tarjeta.', 'robots' => 'noindex,nofollow', 'canonical' => url('checkout')];
include __DIR__ . '/includes/header.php';
?>
<section class="seccion">
  <h1>Envío y pago</h1>
  <?php if ($errores): ?><div class="aviso aviso-error" role="alert"><ul><?php foreach ($errores as $m) echo '<li>' . e($m) . '</li>'; ?></ul></div><?php endif; ?>
  <div class="compra">
    <form method="post" action="<?= url('checkout') ?>" class="datos">
      <?= csrf_campo() ?>
      <h2>¿Dónde recibes tu pedido?</h2>
      <p><label for="nombre">Nombre de quien recibe</label><input id="nombre" name="nombre" required maxlength="100" value="<?= e($v['nombre']) ?>" autocomplete="name"></p>
      <p><label for="telefono">Teléfono (10 dígitos)</label><input id="telefono" name="telefono" type="tel" required value="<?= e($v['telefono']) ?>" autocomplete="tel-national"></p>
      <p><label for="calle">Calle y número</label><input id="calle" name="calle" required maxlength="150" value="<?= e($v['calle']) ?>" autocomplete="address-line1"></p>
      <p><label for="colonia">Colonia</label><input id="colonia" name="colonia" required maxlength="100" value="<?= e($v['colonia']) ?>"></p>
      <p><label for="ciudad">Ciudad o municipio</label><input id="ciudad" name="ciudad" required maxlength="100" value="<?= e($v['ciudad']) ?>" autocomplete="address-level2"></p>
      <p><label for="entidad">Estado</label>
        <select id="entidad" name="entidad"><?php foreach ($ENTIDADES as $en) echo '<option' . ($en === $v['entidad'] ? ' selected' : '') . '>' . e($en) . '</option>'; ?></select></p>
      <p><label for="cp">Código postal</label><input id="cp" name="cp" required inputmode="numeric" maxlength="5" value="<?= e($v['cp']) ?>" autocomplete="postal-code"></p>
      <p><label for="referencias">Referencias (opcional)</label><input id="referencias" name="referencias" maxlength="200" value="<?= e($v['referencias']) ?>"></p>
      <button class="boton" type="submit"><?= PAGO_MODO === 'mercadopago' ? 'Pagar con tarjeta' : 'Continuar al pago (demo)' ?></button>
      <p class="nota"><?= PAGO_MODO === 'demo' ? 'Al continuar podrás probar un pago simulado con datos ficticios. No se realizará ningún cobro.' : 'El pago se procesa en la página segura de Mercado Pago.' ?></p>
    </form>
    <aside class="resumen">
      <h2>Tu pedido</h2>
      <ul class="mini">
        <?php foreach ($items as $it): ?><li><?= (int)$it['cantidad'] ?> × <?= e($it['nombre']) ?> (talla <?= e($it['talla']) ?>) <span><?= precio($it['subtotal']) ?></span></li><?php endforeach; ?>
      </ul>
      <dl>
        <dt>Productos</dt><dd><?= precio($tot['subtotal']) ?></dd>
        <dt>Envío</dt><dd><?= $tot['envio'] > 0 ? precio($tot['envio']) : 'Gratis' ?></dd>
        <dt class="total">Total</dt><dd class="total"><?= precio($tot['total']) ?></dd>
      </dl>
      <p class="nota">Apartamos tus piezas por <?= (int)PEDIDO_MINUTOS ?> minutos para que completes el pago.</p>
    </aside>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
