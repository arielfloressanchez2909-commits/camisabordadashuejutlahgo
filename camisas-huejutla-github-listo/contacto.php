<?php
require_once __DIR__ . '/includes/sesion.php';
$seo = [
  'title' => 'Contacto y pedidos | Bordados de Huejutla',
  'description' => 'Escríbenos para pedir camisas bordadas, cotizar pedidos por mayoreo o resolver dudas sobre tallas y envíos.',
  'canonical' => url('contacto'),
];
include __DIR__ . '/includes/header.php';

$ok = false; $errores = [];
$v = ['nombre' => '', 'correo' => '', 'telefono' => '', 'mensaje' => '', 'producto' => (int)($_GET['producto'] ?? 0)];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nombre', 'correo', 'telefono', 'mensaje'] as $k) $v[$k] = trim($_POST[$k] ?? '');
    $v['producto'] = (int)($_POST['producto'] ?? 0);
    if ($v['nombre'] === '' || mb_strlen($v['nombre']) > 100) $errores[] = 'Escribe tu nombre (máximo 100 caracteres).';
    if (!filter_var($v['correo'], FILTER_VALIDATE_EMAIL)) $errores[] = 'Escribe un correo válido, por ejemplo nombre@correo.com.';
    if ($v['telefono'] !== '' && !preg_match('/^[0-9 +()-]{7,20}$/', $v['telefono'])) $errores[] = 'El teléfono solo puede tener números, espacios y los signos + ( ) -.';
    if (mb_strlen($v['mensaje']) < 10) $errores[] = 'Cuéntanos qué necesitas (mínimo 10 caracteres).';
    if (!empty($_POST['sitio_web'])) $errores[] = 'No se pudo enviar el mensaje.';   // honeypot anti-spam
    if (!$errores) {
        $st = db()->prepare('INSERT INTO mensajes (nombre, correo, telefono, producto_id, mensaje) VALUES (?,?,?,?,?)');
        $st->execute([$v['nombre'], $v['correo'], $v['telefono'] ?: null, $v['producto'] ?: null, $v['mensaje']]);
        $ok = true;
    }
}
?>
<section class="seccion contacto">
  <h1>Contacto y pedidos</h1>
  <?php if ($ok): ?>
    <p class="aviso aviso-ok" role="status">Mensaje enviado. Te responderemos al correo que escribiste.</p>
  <?php else: ?>
    <p class="lead">Cuéntanos qué camisa te interesa, la talla y tu ciudad. También atendemos pedidos por mayoreo.</p>
    <?php if ($errores): ?>
      <div class="aviso aviso-error" role="alert"><ul><?php foreach ($errores as $m) echo '<li>' . e($m) . '</li>'; ?></ul></div>
    <?php endif; ?>
    <form method="post" action="<?= url('contacto') ?>" novalidate>
      <input type="hidden" name="producto" value="<?= (int)$v['producto'] ?>">
      <p class="oculto"><label>No llenar <input name="sitio_web" tabindex="-1" autocomplete="off"></label></p>
      <p><label for="nombre">Nombre</label><input id="nombre" name="nombre" required maxlength="100" value="<?= e($v['nombre']) ?>"></p>
      <p><label for="correo">Correo electrónico</label><input id="correo" name="correo" type="email" required value="<?= e($v['correo']) ?>"></p>
      <p><label for="telefono">Teléfono (opcional)</label><input id="telefono" name="telefono" type="tel" value="<?= e($v['telefono']) ?>"></p>
      <p><label for="mensaje">Mensaje</label><textarea id="mensaje" name="mensaje" rows="5" required><?= e($v['mensaje']) ?></textarea></p>
      <button class="boton" type="submit">Enviar mensaje</button>
    </form>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
