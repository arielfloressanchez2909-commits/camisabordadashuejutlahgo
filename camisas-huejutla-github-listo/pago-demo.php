<?php
// Pago simulado para demostración académica. Nunca se cobran ni almacenan datos bancarios.
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/pedidos.php';

if (PAGO_MODO !== 'demo') { http_response_code(404); exit; }

$u = requiere_login('mis-compras');
$id = (int)($_POST['pedido'] ?? $_GET['pedido'] ?? 0);
$ped = $id ? pedido($id) : null;
if (!$ped || (int)$ped['usuario_id'] !== (int)$u['id']) ir('mis-compras');
if ($ped['estado'] !== 'pendiente') ir('pedido/' . $id);

$errores = [];
$nombre = '';
$numero = '';
$vencimiento = '';
$cvv = '';

function tarjeta_luhn_valida(string $numero): bool {
    $suma = 0;
    $alternar = false;
    for ($i = strlen($numero) - 1; $i >= 0; $i--) {
        $digito = (int)$numero[$i];
        if ($alternar) {
            $digito *= 2;
            if ($digito > 9) $digito -= 9;
        }
        $suma += $digito;
        $alternar = !$alternar;
    }
    return $numero !== '' && $suma % 10 === 0;
}

function vencimiento_valido(string $valor): bool {
    if (!preg_match('/^(0[1-9]|1[0-2])\\/(\\d{2})$/', $valor, $m)) return false;
    $mes = (int)$m[1];
    $anio = 2000 + (int)$m[2];
    $ultimoDia = cal_days_in_month(CAL_GREGORIAN, $mes, $anio);
    $fin = new DateTimeImmutable(sprintf('%04d-%02d-%02d 23:59:59', $anio, $mes, $ultimoDia));
    return $fin >= new DateTimeImmutable('today');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    $nombre = trim((string)($_POST['titular'] ?? ''));
    $numero = preg_replace('/\\D+/', '', (string)($_POST['tarjeta'] ?? ''));
    $vencimiento = trim((string)($_POST['vencimiento'] ?? ''));
    $cvv = preg_replace('/\\D+/', '', (string)($_POST['cvv'] ?? ''));
    $resultado = (string)($_POST['resultado'] ?? '');

    if ($nombre === '' || mb_strlen($nombre) > 100) $errores[] = 'Escribe el nombre del titular.';
    if (!preg_match('/^\\d{13,19}$/', $numero) || !tarjeta_luhn_valida($numero)) $errores[] = 'Escribe un número de tarjeta de prueba válido (13 a 19 dígitos).';
    if (!vencimiento_valido($vencimiento)) $errores[] = 'Escribe una fecha vigente en formato MM/AA.';
    if (!preg_match('/^\\d{3,4}$/', $cvv)) $errores[] = 'El código de seguridad debe tener 3 o 4 dígitos.';
    if (!in_array($resultado, ['aprobado', 'rechazado'], true)) $errores[] = 'Selecciona el resultado de la simulación.';

    if (!$errores) {
        // Los datos de tarjeta solo se validan durante esta solicitud y no se guardan.
        if ($resultado === 'aprobado') {
            pedido_pagado($id, 'DEMO-' . strtoupper(bin2hex(random_bytes(5))));
        } else {
            pedido_cancelar($id, 'rechazado');
        }
        ir('pedido/' . $id);
    }
}

$seo = ['title' => 'Pago simulado | Bordados de Huejutla', 'description' => 'Simulación académica de pago con tarjeta.', 'robots' => 'noindex,nofollow', 'canonical' => url('mis-compras')];
include __DIR__ . '/includes/header.php';
?>
<section class="seccion texto">
  <nav class="migas" aria-label="Ruta"><a href="<?= url('pedido/' . $id) ?>">Pedido #<?= (int)$id ?></a> / Pago</nav>
  <h1>Pago con tarjeta</h1>
  <p class="aviso aviso-ok" role="status">Modo demostración: no se realizará ningún cobro. Utiliza datos ficticios; la información de la tarjeta no se almacena.</p>
  <p class="lead">Pedido #<?= (int)$ped['id'] ?> · Total a pagar: <strong><?= precio((float)$ped['total']) ?></strong></p>

  <?php if ($errores): ?>
    <div class="aviso aviso-error" role="alert"><ul><?php foreach ($errores as $m) echo '<li>' . e($m) . '</li>'; ?></ul></div>
  <?php endif; ?>

  <div class="tarjeta-demo" aria-hidden="true">
    <div class="tarjeta-demo-top"><strong>CAMISAS HUEJUTLA</strong><span>DEMO</span></div>
    <div class="tarjeta-demo-chip"></div>
    <div class="tarjeta-demo-numero">•••• &nbsp; •••• &nbsp; •••• &nbsp; ••••</div>
    <div class="tarjeta-demo-bottom"><span>TARJETA DE PRUEBA</span><strong>VISA / MC</strong></div>
  </div>

  <form method="post" action="<?= url('pago-demo.php') ?>" class="form-pago-demo" autocomplete="off">
    <?= csrf_campo() ?>
    <input type="hidden" name="pedido" value="<?= (int)$ped['id'] ?>">
    <p>
      <label for="titular">Nombre del titular</label>
      <input id="titular" name="titular" type="text" required maxlength="100" autocomplete="cc-name" placeholder="Como aparece en la tarjeta" value="<?= e($nombre) ?>">
    </p>
    <p>
      <label for="tarjeta">Número de tarjeta</label>
      <input id="tarjeta" name="tarjeta" type="text" required inputmode="numeric" maxlength="23" autocomplete="cc-number" placeholder="4111 1111 1111 1111" value="<?= e($numero) ?>" aria-describedby="ayuda-tarjeta">
      <small id="ayuda-tarjeta">Para la demostración puedes usar: 4111 1111 1111 1111</small>
    </p>
    <div class="campos-tarjeta">
      <p>
        <label for="vencimiento">Vencimiento (MM/AA)</label>
        <input id="vencimiento" name="vencimiento" type="text" required inputmode="numeric" maxlength="5" placeholder="12/29" autocomplete="cc-exp" value="<?= e($vencimiento) ?>">
      </p>
      <p>
        <label for="cvv">Código de seguridad (CVV)</label>
        <input id="cvv" name="cvv" type="password" required inputmode="numeric" maxlength="4" pattern="[0-9]{3,4}" placeholder="123" autocomplete="cc-csc">
      </p>
    </div>
    <p class="nota">Estos campos son únicamente para demostrar el flujo de pago. No ingreses datos de una tarjeta real.</p>
    <div class="acciones-pago">
      <button class="boton" type="submit" name="resultado" value="aprobado">Simular pago aprobado</button>
      <button class="boton boton-claro" type="submit" name="resultado" value="rechazado">Simular pago rechazado</button>
    </div>
  </form>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
