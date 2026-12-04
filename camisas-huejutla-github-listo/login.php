<?php
require_once __DIR__ . '/includes/sesion.php';
if (usuario()) ir('mis-compras');
$correo = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    $correo = trim((string)($_POST['correo'] ?? ''));
    $pass = (string)($_POST['password'] ?? '');
    $st = db()->prepare('SELECT id, password_hash FROM usuarios WHERE correo = ?'); $st->execute([$correo]);
    $r = $st->fetch();
    // password_verify siempre se ejecuta para no revelar si el correo existe
    $hash = $r['password_hash'] ?? password_hash('relleno', PASSWORD_DEFAULT);
    if ($r && password_verify($pass, $hash)) {
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$r['id'];
        $volver = $_SESSION['volver'] ?? 'catalogo'; unset($_SESSION['volver']);
        ir($volver);
    }
    $error = 'Correo o contraseña incorrectos.';
    usleep(400000);
}
$seo = ['title' => 'Ingresar | Bordados de Huejutla', 'description' => 'Inicia sesión para comprar y ver tus pedidos.', 'robots' => 'noindex,nofollow', 'canonical' => url('ingresar')];
include __DIR__ . '/includes/header.php';
?>
<section class="seccion contacto">
  <h1>Ingresar</h1>
  <?php if ($error): ?><div class="aviso aviso-error" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= url('ingresar') ?>">
    <?= csrf_campo() ?>
    <p><label for="correo">Correo electrónico</label><input id="correo" name="correo" type="email" required value="<?= e($correo) ?>" autocomplete="email"></p>
    <p><label for="password">Contraseña</label><input id="password" name="password" type="password" required autocomplete="current-password"></p>
    <button class="boton" type="submit">Ingresar</button>
  </form>
  <p>¿Primera vez aquí? <a href="<?= url('registro') ?>">Crea tu cuenta</a></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
