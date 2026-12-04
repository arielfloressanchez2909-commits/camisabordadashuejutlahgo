<?php
require_once __DIR__ . '/includes/sesion.php';
$slug = $_GET['cat'] ?? null;
$cat = null;
foreach (categorias() as $c) { if ($c['slug'] === $slug) $cat = $c; }
if ($slug && !$cat) { http_response_code(404); include __DIR__ . '/404.php'; exit; }

$seo = $cat ? [
  'title' => $cat['nombre'] . ' bordadas | Huejutla de Reyes, Hidalgo',
  'description' => $cat['meta_description'],
  'canonical' => url('categoria/' . $cat['slug']),
] : [
  'title' => 'Catálogo de camisas y blusas bordadas | Bordados de Huejutla',
  'description' => 'Catálogo completo de camisas y blusas bordadas a mano en punto de cruz: hombre, mujer y niños. Artesanía de Huejutla de Reyes, Hidalgo.',
  'canonical' => url('catalogo'),
];
include __DIR__ . '/includes/header.php';
$lista = productos($cat['slug'] ?? null);
?>
<section class="seccion">
  <nav class="migas" aria-label="Ruta"><a href="<?= url('') ?>">Inicio</a> / <a href="<?= url('catalogo') ?>">Catálogo</a><?= $cat ? ' / ' . e($cat['nombre']) : '' ?></nav>
  <h1><?= $cat ? e($cat['nombre']) . ' bordadas' : 'Catálogo de camisas bordadas' ?></h1>
  <p class="lead"><?= $cat ? e($cat['descripcion']) : 'Todas las piezas bordadas a mano en punto de cruz. Elige por categoría o busca por motivo.' ?></p>

  <div class="filtros">
    <label for="buscar">Buscar por nombre o motivo</label>
    <input type="search" id="buscar" placeholder="Ejemplo: colibrí, flores, greca">
    <p class="chips">
      <a href="<?= url('catalogo') ?>" <?= !$cat ? 'aria-current="page"' : '' ?>>Todas</a>
      <?php foreach (categorias() as $c): ?>
        <a href="<?= url('categoria/' . $c['slug']) ?>" <?= ($cat && $cat['id'] == $c['id']) ? 'aria-current="page"' : '' ?>><?= e($c['nombre']) ?></a>
      <?php endforeach; ?>
    </p>
  </div>

  <div class="rejilla" id="lista">
    <?php foreach ($lista as $p) include __DIR__ . '/includes/tarjeta.php'; ?>
  </div>
  <p id="sin-resultados" class="nota" hidden>No hay camisas con esa búsqueda. Prueba con otra palabra, como “flores” o “aves”.</p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
