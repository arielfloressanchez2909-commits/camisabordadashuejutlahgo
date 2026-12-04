<?php
require_once __DIR__ . '/includes/sesion.php';
if (usuario()) ir('mis-compras');
$v = ['nombre' => '', 'correo' => '', 'telefono' => ''];
$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    foreach ($v as $k => $_) $v[$k] = trim((string)($_POST[$k] ?? ''));
    $v['telefono'] = preg_replace('/\D/', '', $v['telefono']);
    $p1 = (string)($_POST['password'] ?? ''); $p2 = (string)($_POST['password2'] ?? '');
    if ($v['nombre'] === '' || mb_strlen($v['nombre']) > 100) $errores[] = 'Escribe tu nombre.';
    if (!filter_var($v['correo'], FILTER_VALIDATE_EMAIL) || mb_strlen($v['correo']) > 120) $errores[] = 'Escribe un correo válido.';
    if ($v['telefono'] !== '' && !preg_match('/^\d{10}$/', $v['telefono'])) $errores[] = 'El teléfono debe tener 10 dígitos.';
    if (strlen($p1) < 8) $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
    if ($p1 !== $p2) $errores[] = 'Las contraseñas no coinciden.';
    if (!$errores) {
        $st = db()->prepare('SELECT id FROM usuarios WHERE correo = ?'); $st->execute([$v['correo']]);
        if ($st->fetch()) $errores[] = 'Ya existe una cuenta con ese correo. Inicia sesión.';
    }
    if (!$errores) {
        db()->prepare('INSERT INTO usuarios (nombre, correo, telefono, password_hash) VALUES (?,?,?,?)')
            ->execute([$v['nombre'], $v['correo'], $v['telefono'] ?: null, password_hash($p1, PASSWORD_DEFAULT)]);
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)db()->lastInsertId();
        require_once __DIR__ . '/includes/correo.php';
        correo_bienvenida($v['nombre'], $v['correo']);
        $volver = $_SESSION['volver'] ?? 'catalogo'; unset($_SESSION['volver']);
        ir($volver);
    }
}
$seo = ['title' => 'Crear cuenta | Bordados de Huejutla', 'description' => 'Crea tu cuenta para comprar camisas bordadas.', 'robots' => 'noindex,nofollow', 'canonical' => url('registro')];
include __DIR__ . '/includes/header.php';
?>
<section class="seccion contacto">
  <h1>Crear cuenta</h1>
  <?php if ($errores): ?><div class="aviso aviso-error" role="alert"><ul><?php foreach ($errores as $m) echo '<li>' . e($m) . '</li>'; ?></ul></div><?php endif; ?>
  <form method="post" action="<?= url('registro') ?>">
    <?= csrf_campo() ?>
    <p><label for="nombre">Nombre</label><input id="nombre" name="nombre" required maxlength="100" value="<?= e($v['nombre']) ?>" autocomplete="name"></p>
    <p><label for="correo">Correo electrónico</label><input id="correo" name="correo" type="email" required value="<?= e($v['correo']) ?>" autocomplete="email"></p>
    <p><label for="telefono">Teléfono (opcional, 10 dígitos)</label><input id="telefono" name="telefono" type="tel" value="<?= e($v['telefono']) ?>" autocomplete="tel-national"></p>
    <p><label for="password">Contraseña (mínimo 8 caracteres)</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"></p>
    <p><label for="password2">Repite la contraseña</label><input id="password2" name="password2" type="password" required minlength="8" autocomplete="new-password"></p>
    <button class="boton" type="submit">Crear cuenta</button>
  </form>
  <p>¿Ya tienes cuenta? <a href="<?= url('ingresar') ?>">Inicia sesión</a></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
