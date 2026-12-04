<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/blog.php';
$seo = [
  'title' => 'Blog de bordado huasteco: tallas, cuidados y tradición | Bordados de Huejutla',
  'description' => 'Artículos sobre camisas y blusas bordadas de Huejutla de Reyes: cómo elegir talla, significado de los motivos y cuidados de la prenda.',
  'canonical' => url('blog'),
];
include __DIR__ . '/includes/header.php';
?>
<section class="seccion">
  <nav class="migas" aria-label="Ruta"><a href="<?= url('') ?>">Inicio</a> / Blog</nav>
  <h1>Blog del bordado huasteco</h1>
  <p class="lead">Consejos para elegir, cuidar y conocer las camisas bordadas de la Huasteca hidalguense.</p>
  <div class="rejilla">
    <?php foreach (entradas() as $en): ?>
      <article class="tarjeta">
        <a href="<?= url('blog/' . $en['slug']) ?>" title="<?= e($en['titulo']) ?>">
          <img src="<?= url('assets/img/' . $en['imagen']) ?>" width="800" height="800" loading="lazy"
               alt="<?= e($en['alt_imagen']) ?>" title="<?= e($en['title_imagen']) ?>">
        </a>
        <div class="tarjeta-info">
          <h2 class="h3"><a href="<?= url('blog/' . $en['slug']) ?>"><?= e($en['titulo']) ?></a></h2>
          <p class="tarjeta-motivo"><?= e($en['resumen']) ?></p>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
