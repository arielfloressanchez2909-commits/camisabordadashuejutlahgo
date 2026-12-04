<?php
require_once __DIR__ . '/includes/sesion.php';
$seo = [
  'title' => 'Camisas bordadas de Huejutla de Reyes, Hidalgo | Bordados de Huejutla',
  'description' => 'Camisas y blusas bordadas a mano en punto de cruz, tradición de la Huasteca hidalguense. Hombre, mujer y niños. Envíos a todo México.',
  'schema' => [
    '@context' => 'https://schema.org',
    '@graph' => [
      ['@type' => 'Store', 'name' => SITE_NAME, 'url' => SITE_URL . '/',
       'image' => SITE_URL . '/assets/img/og-camisas-bordadas.webp',
       'description' => 'Tienda de camisas y blusas bordadas a mano en Huejutla de Reyes, Hidalgo.',
       'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Huejutla de Reyes', 'addressRegion' => 'Hidalgo', 'addressCountry' => 'MX']],
      ['@type' => 'VideoObject', 'name' => 'Cómo se borda una camisa en punto de cruz',
       'description' => 'Proceso de bordado a mano de una camisa tradicional de la Huasteca hidalguense.',
       'thumbnailUrl' => SITE_URL . '/assets/img/video-poster.webp',
       'uploadDate' => '2026-11-26', 'duration' => 'PT1M30S',
       'contentUrl' => SITE_URL . '/assets/video/proceso-bordado.mp4'],
    ],
  ],
];
$hayVideo = is_file(__DIR__ . '/assets/video/proceso-bordado.mp4');
if (!$hayVideo) array_pop($seo['schema']['@graph']);   // sin archivo de video no se declara VideoObject
include __DIR__ . '/includes/header.php';
$destacados = productos(null, 4, true);
?>
<section class="hero">
  <div class="hero-texto">
    <h1>Camisas bordadas a mano en Huejutla de Reyes</h1>
    <p>Cada flor, colibrí y greca se borda puntada por puntada en manta de algodón. Tradición de la Huasteca hidalguense, lista para vestir.</p>
    <p><a class="boton" href="<?= url('catalogo') ?>">Ver el catálogo</a>
       <a class="boton boton-claro" href="<?= url('historia') ?>">Conocer el bordado</a></p>
  </div>
  <img class="hero-img" src="<?= url('assets/img/camisa-colibri-huasteco.webp') ?>" width="800" height="800"
       alt="Camisa negra con colibríes bordados en punto de cruz" title="Camisa Colibrí Huasteco">
</section>

<section class="seccion">
  <h2>Camisas más buscadas</h2>
  <div class="rejilla">
    <?php foreach ($destacados as $p) include __DIR__ . '/includes/tarjeta.php'; ?>
  </div>
</section>

<section class="seccion cinta">
  <div><h2>Compra en línea</h2><p>Paga con tarjeta de crédito o débito en la página segura de Mercado Pago.</p></div>
  <div><h2>Envío a todo México</h2><p>Gratis en compras desde <?= precio(ENVIO_GRATIS_DESDE) ?>.</p></div>
  <div><h2>Elige tu talla</h2><p>Hombre, mujer y niños. Si dudas, escríbenos por WhatsApp.</p></div>
</section>

<section class="seccion seccion-cat">
  <h2>Compra por categoría</h2>
  <div class="cats">
    <?php foreach (categorias() as $c): ?>
      <a class="cat" href="<?= url('categoria/' . $c['slug']) ?>" title="<?= e($c['nombre']) ?> bordadas">
        <h3><?= e($c['nombre']) ?></h3>
        <p><?= e($c['descripcion']) ?></p>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<?php if ($hayVideo): ?>
<section class="seccion video">
  <h2>Así se borda una camisa</h2>
  <video controls preload="none" width="1280" height="720" poster="<?= url('assets/img/video-poster.webp') ?>"
         title="Cómo se borda una camisa en punto de cruz">
    <source src="<?= url('assets/video/proceso-bordado.mp4') ?>" type="video/mp4">
    Tu navegador no puede reproducir este video.
  </video>
  <p class="nota">Proceso de bordado en punto de cruz: se traza la cuadrícula sobre la manta y se rellena con hilo de colores.</p>
</section>
<?php endif; ?>

<section class="seccion texto">
  <h2>¿Por qué comprar una camisa bordada de la Huasteca?</h2>
  <h3>Hecha por manos de la región</h3>
  <p>Cada prenda requiere horas de trabajo manual. Comprar directo apoya a las bordadoras y mantiene viva una técnica que se transmite de generación en generación.</p>
  <h3>Para usarla todos los días o en fiestas</h3>
  <p>La manta de algodón es fresca y resistente. Hay camisas para ferias, bodas y fiestas patronales, y también piezas sencillas para el diario.</p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
