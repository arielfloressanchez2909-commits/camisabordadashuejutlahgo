<?php
require_once __DIR__ . '/includes/sesion.php';
require_once __DIR__ . '/includes/blog.php';
$en = entrada((string)($_GET['slug'] ?? ''));
if (!$en) { http_response_code(404); include __DIR__ . '/404.php'; exit; }
$abs = SITE_URL . '/blog/' . $en['slug'];
$seo = [
  'title' => $en['titulo'] . ' | Bordados de Huejutla',
  'description' => $en['meta_description'],
  'canonical' => url('blog/' . $en['slug']),
  'image' => 'assets/img/' . $en['imagen'],
  'type' => 'article',
  'schema' => ['@context' => 'https://schema.org', '@type' => 'BlogPosting',
    'headline' => $en['titulo'], 'description' => $en['meta_description'],
    'image' => SITE_URL . '/assets/img/' . $en['imagen'],
    'datePublished' => substr($en['creado'], 0, 10), 'dateModified' => substr($en['actualizado'], 0, 10),
    'author' => ['@type' => 'Organization', 'name' => SITE_NAME],
    'mainEntityOfPage' => $abs],
];
include __DIR__ . '/includes/header.php';
?>
<article class="seccion texto">
  <nav class="migas" aria-label="Ruta"><a href="<?= url('') ?>">Inicio</a> / <a href="<?= url('blog') ?>">Blog</a> / <?= e($en['titulo']) ?></nav>
  <h1><?= e($en['titulo']) ?></h1>
  <p class="nota">Publicado el <?= e(substr($en['creado'], 0, 10)) ?></p>
  <img class="hero-img" src="<?= url('assets/img/' . $en['imagen']) ?>" width="800" height="800"
       alt="<?= e($en['alt_imagen']) ?>" title="<?= e($en['title_imagen']) ?>">
  <?= $en['contenido'] /* HTML escrito por el administrador desde el panel */ ?>
  <?= botones_compartir($abs, $en['titulo']) ?>
  <p><a class="boton" href="<?= url('catalogo') ?>">Ver camisas bordadas</a></p>
</article>
<?php include __DIR__ . '/includes/footer.php'; ?>
