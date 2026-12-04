<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/correo.php';
require_once __DIR__ . '/includes/tickets.php';
$seo = [
  'title' => 'Mesa de ayuda: reporta un problema o haz una solicitud | Bordados de Huejutla',
  'description' => 'Registra un incidente o una solicitud sobre tu pedido, pago o cuenta y consulta su estado con tu folio.',
  'canonical' => url('soporte'),
];
$u = usuario();
$v = ['tipo' => 'incidente', 'categoria' => 'pedido', 'prioridad' => 'media', 'nombre' => $u['nombre'] ?? '', 'correo' => $u['correo'] ?? '',
      'pedido_id' => '', 'asunto' => '', 'descripcion' => ''];
$errores = []; $folioNuevo = null; $consulta = null; $consultaError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    if (($_POST['accion'] ?? '') === 'consultar') {
        $consulta = ticket_buscar((string)($_POST['folio'] ?? ''), (string)($_POST['correo_consulta'] ?? ''));
        if (!$consulta) $consultaError = 'No encontramos un ticket con ese folio y correo.';
    } else {
        foreach (['nombre', 'correo', 'asunto', 'descripcion'] as $k) $v[$k] = trim((string)($_POST[$k] ?? ''));
        $v['tipo'] = in_array($_POST['tipo'] ?? '', ['incidente', 'solicitud'], true) ? $_POST['tipo'] : 'incidente';
        $v['categoria'] = array_key_exists($_POST['categoria'] ?? '', TICKET_CATEGORIAS) ? $_POST['categoria'] : 'otro';
        $v['prioridad'] = in_array($_POST['prioridad'] ?? '', ['baja', 'media', 'alta'], true) ? $_POST['prioridad'] : 'media';
        $v['pedido_id'] = (int)($_POST['pedido_id'] ?? 0) ?: '';
        if ($v['nombre'] === '' || mb_strlen($v['nombre']) > 100) $errores[] = 'Escribe tu nombre.';
        if (!filter_var($v['correo'], FILTER_VALIDATE_EMAIL)) $errores[] = 'Escribe un correo válido.';
        if ($v['asunto'] === '' || mb_strlen($v['asunto']) > 120) $errores[] = 'Escribe un asunto (máximo 120 caracteres).';
        if (mb_strlen($v['descripcion']) < 15) $errores[] = 'Describe el problema con al menos 15 caracteres.';
        if (!empty($_POST['sitio_web'])) $errores[] = 'No se pudo enviar la solicitud.';
        if (!$errores) $folioNuevo = ticket_crear($v);
    }
}
include __DIR__ . '/includes/header.php';
?>
<section class="seccion contacto">
  <h1>Mesa de ayuda</h1>
  <?php if ($folioNuevo): ?>
    <p class="aviso aviso-ok" role="status">Registramos tu <?= e($v['tipo']) ?>. Tu folio es <strong><?= e($folioNuevo) ?></strong>. Te enviamos una copia por correo; guárdalo para consultar el estado.</p>
  <?php else: ?>
    <p class="lead">Reporta un problema (incidente) o pide algo (solicitud), por ejemplo cambio de talla o factura. Mira los <a href="<?= url('servicios') ?>">tiempos de atención</a>.</p>
    <?php if ($errores): ?><div class="aviso aviso-error" role="alert"><ul><?php foreach ($errores as $m) echo '<li>' . e($m) . '</li>'; ?></ul></div><?php endif; ?>
    <form method="post" action="<?= url('soporte') ?>" novalidate>
      <?= csrf_campo() ?><input type="hidden" name="accion" value="crear">
      <p class="oculto"><label>No llenar <input name="sitio_web" tabindex="-1" autocomplete="off"></label></p>
      <p><label for="tipo">Tipo</label><select id="tipo" name="tipo">
        <option value="incidente" <?= $v['tipo'] === 'incidente' ? 'selected' : '' ?>>Incidente (algo no funciona)</option>
        <option value="solicitud" <?= $v['tipo'] === 'solicitud' ? 'selected' : '' ?>>Solicitud (necesito algo)</option></select></p>
      <p><label for="categoria">Categoría</label><select id="categoria" name="categoria"><?php foreach (TICKET_CATEGORIAS as $k => $n) echo '<option value="' . e($k) . '"' . ($v['categoria'] === $k ? ' selected' : '') . '>' . e($n) . '</option>'; ?></select></p>
      <p><label for="prioridad">Prioridad</label><select id="prioridad" name="prioridad">
        <option value="alta" <?= $v['prioridad'] === 'alta' ? 'selected' : '' ?>>Alta (no puedo comprar o pagar)</option>
        <option value="media" <?= $v['prioridad'] === 'media' ? 'selected' : '' ?>>Media</option>
        <option value="baja" <?= $v['prioridad'] === 'baja' ? 'selected' : '' ?>>Baja (duda general)</option></select></p>
      <p><label for="nombre">Nombre</label><input id="nombre" name="nombre" required maxlength="100" value="<?= e($v['nombre']) ?>"></p>
      <p><label for="correo">Correo electrónico</label><input id="correo" name="correo" type="email" required value="<?= e($v['correo']) ?>"></p>
      <p><label for="pedido_id">Número de pedido (opcional)</label><input id="pedido_id" name="pedido_id" inputmode="numeric" value="<?= e((string)$v['pedido_id']) ?>"></p>
      <p><label for="asunto">Asunto</label><input id="asunto" name="asunto" required maxlength="120" value="<?= e($v['asunto']) ?>"></p>
      <p><label for="descripcion">Descripción</label><textarea id="descripcion" name="descripcion" rows="5" required><?= e($v['descripcion']) ?></textarea></p>
      <button class="boton" type="submit">Registrar ticket</button>
    </form>
  <?php endif; ?>

  <h2>Consultar un ticket</h2>
  <?php if ($consultaError): ?><p class="aviso aviso-error" role="alert"><?= e($consultaError) ?></p><?php endif; ?>
  <?php if ($consulta): ?>
    <div class="aviso aviso-ok" role="status">
      <p><strong><?= e($consulta['folio']) ?></strong> — <?= e($consulta['asunto']) ?></p>
      <p>Estado: <strong><?= e(TICKET_ESTADOS[$consulta['estado']]) ?></strong> · Prioridad: <?= e($consulta['prioridad']) ?> · Creado: <?= e($consulta['creado']) ?></p>
      <?php if ($consulta['solucion']): ?><p>Respuesta: <?= nl2br(e($consulta['solucion'])) ?></p><?php endif; ?>
    </div>
  <?php endif; ?>
  <form method="post" action="<?= url('soporte') ?>">
    <?= csrf_campo() ?><input type="hidden" name="accion" value="consultar">
    <p><label for="folio">Folio</label><input id="folio" name="folio" required maxlength="14" placeholder="T261201-AB12CD"></p>
    <p><label for="correo_consulta">Correo usado en el ticket</label><input id="correo_consulta" name="correo_consulta" type="email" required></p>
    <button class="boton boton-claro" type="submit">Consultar</button>
  </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
