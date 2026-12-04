<?php
require_once __DIR__ . '/_inicio.php';
admin_cabecera('Mensajes', 'mensajes');
$lista = db()->query('SELECT * FROM mensajes ORDER BY id DESC LIMIT 100')->fetchAll();
?>
<section class="seccion">
  <h1>Mensajes de contacto</h1>
  <div style="overflow-x:auto"><table>
    <thead><tr><th>Fecha</th><th>Nombre</th><th>Correo / teléfono</th><th>Mensaje</th></tr></thead><tbody>
    <?php foreach ($lista as $m) echo '<tr><td>' . e($m['creado']) . '</td><td>' . e($m['nombre']) . '</td><td>' . e($m['correo']) . '<br>' . e((string)$m['telefono']) . '</td><td>' . nl2br(e($m['mensaje'])) . '</td></tr>'; ?>
    </tbody></table></div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
