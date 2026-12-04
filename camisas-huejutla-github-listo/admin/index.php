<?php
require_once __DIR__ . '/_inicio.php';
admin_cabecera('Resumen', 'index');
$n = fn(string $sql) => (int)db()->query($sql)->fetchColumn();
$ventas = (float)db()->query("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE estado IN ('pagado','enviado')")->fetchColumn();
$bajo = db()->query("SELECT p.nombre, t.talla, t.stock FROM producto_tallas t JOIN productos p ON p.id = t.producto_id WHERE t.stock <= 2 ORDER BY t.stock, p.nombre LIMIT 15")->fetchAll();
?>
<section class="seccion">
  <h1>Panel de administración</h1>
  <?php admin_flash(); ?>
  <div>
    <p class="tarjeta-resumen"><strong><?= $n("SELECT COUNT(*) FROM pedidos WHERE estado = 'pagado'") ?></strong>Pedidos por enviar</p>
    <p class="tarjeta-resumen"><strong><?= $n("SELECT COUNT(*) FROM tickets WHERE estado IN ('abierto','en_proceso')") ?></strong>Tickets abiertos</p>
    <p class="tarjeta-resumen"><strong><?= $n("SELECT COUNT(*) FROM mensajes") ?></strong>Mensajes</p>
    <p class="tarjeta-resumen"><strong><?= e(precio($ventas)) ?></strong>Ventas (simuladas)</p>
  </div>
  <h2>Existencias bajas (2 piezas o menos)</h2>
  <?php if (!$bajo): ?><p>No hay tallas con poca existencia.</p><?php else: ?>
  <table><thead><tr><th>Producto</th><th>Talla</th><th>Existencia</th></tr></thead><tbody>
    <?php foreach ($bajo as $b) echo '<tr><td>' . e($b['nombre']) . '</td><td>' . e($b['talla']) . '</td><td>' . (int)$b['stock'] . '</td></tr>'; ?>
  </tbody></table><?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
