<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/tickets.php';
$seo = [
  'title' => 'Catálogo de servicios y soporte | Bordados de Huejutla',
  'description' => 'Servicios de la tienda en línea de camisas bordadas: compra, envío, pagos, atención al cliente y tiempos de respuesta de la mesa de ayuda.',
  'canonical' => url('servicios'),
];
include __DIR__ . '/includes/header.php';
$servicios = [
  ['Venta en línea', 'Catálogo, carrito, cuenta de usuario y compra con pago con tarjeta.', 'Disponible 24/7', 'Responsable de tienda'],
  ['Envío a domicilio', 'Entrega en todo México. Envío gratis desde ' . precio(ENVIO_GRATIS_DESDE) . '.', 'Salida en 2 a 3 días hábiles', 'Responsable de logística'],
  ['Pagos', 'Pago con tarjeta (en este proyecto, simulado). Confirmación por correo.', 'Confirmación inmediata', 'Responsable de tienda'],
  ['Atención y soporte', 'Mesa de ayuda para incidentes y solicitudes, más WhatsApp y videollamada.', 'Según prioridad (tabla de abajo)', 'Mesa de ayuda'],
  ['Contenido y blog', 'Guías de tallas, cuidados e historia del bordado.', 'Nueva entrada cada mes', 'Responsable de contenido'],
];
?>
<section class="seccion texto">
  <h1>Catálogo de servicios</h1>
  <p class="lead">Lo que ofrece esta plataforma y en qué tiempo lo atendemos.</p>
  <h2>Servicios ofrecidos</h2>
  <div style="overflow-x:auto"><table>
    <thead><tr><th>Servicio</th><th>Descripción</th><th>Nivel de servicio</th><th>Responsable</th></tr></thead>
    <tbody><?php foreach ($servicios as $s) echo '<tr><td>' . e($s[0]) . '</td><td>' . e($s[1]) . '</td><td>' . e($s[2]) . '</td><td>' . e($s[3]) . '</td></tr>'; ?></tbody>
  </table></div>
  <h2>Tiempos de atención de la mesa de ayuda</h2>
  <table>
    <thead><tr><th>Prioridad</th><th>Ejemplo</th><th>Respuesta objetivo</th></tr></thead>
    <tbody>
      <tr><td>Alta</td><td>No puedo pagar o el sitio no abre</td><td><?= TICKET_SLA_HORAS['alta'] ?> horas</td></tr>
      <tr><td>Media</td><td>Mi pedido no ha llegado</td><td><?= TICKET_SLA_HORAS['media'] ?> horas</td></tr>
      <tr><td>Baja</td><td>Pregunta sobre tallas o cambios</td><td><?= TICKET_SLA_HORAS['baja'] ?> horas</td></tr>
    </tbody>
  </table>
  <p><a class="boton" href="<?= url('soporte') ?>">Abrir un ticket</a>
     <a class="boton boton-claro" href="<?= e(URL_VIDEOCONFERENCIA) ?>" rel="noopener" target="_blank" title="Atención por videollamada">Videollamada</a></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
