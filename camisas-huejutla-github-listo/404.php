<?php
http_response_code(404);   // Search Console debe recibir un 404 real, no un 200
require_once __DIR__ . '/includes/sesion.php';
$seo = ['title' => 'Página no encontrada | Bordados de Huejutla', 'description' => 'La página que buscas no existe.', 'robots' => 'noindex,follow', 'canonical' => url('')];
include __DIR__ . '/includes/header.php';
?>
<section class="seccion">
  <h1>No encontramos esa página</h1>
  <p class="lead">Puede que el enlace haya cambiado. Prueba con el catálogo.</p>
  <p><a class="boton" href="<?= url('catalogo') ?>">Ir al catálogo</a></p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
