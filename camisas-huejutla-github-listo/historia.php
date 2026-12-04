<?php
require_once __DIR__ . '/includes/sesion.php';
$seo = [
  'title' => 'Historia del bordado huasteco en Huejutla de Reyes | Bordados de Huejutla',
  'description' => 'Conoce el bordado en punto de cruz de la Huasteca hidalguense: motivos, colores y cómo cuidar tus camisas bordadas a mano.',
  'canonical' => url('historia'),
  'type' => 'article',
];
include __DIR__ . '/includes/header.php';
?>
<article class="seccion texto">
  <h1>El bordado huasteco en Huejutla de Reyes</h1>
  <p class="lead">El punto de cruz de la Huasteca hidalguense convierte flores, aves y grecas en ropa de uso diario y de fiesta.</p>

  <h2>Motivos que verás en las camisas</h2>
  <h3>Flores</h3>
  <p>Cempasúchil, rosas y flores de campo llenan canesús, mangas y ruedos. Cada bordadora combina colores a su manera.</p>
  <h3>Aves y animales</h3>
  <p>Colibríes, palomas y otras aves de la región se repiten en hileras o se bordan como figura central.</p>
  <h3>Grecas y diamantes</h3>
  <p>Son bandas de figuras geométricas que enmarcan el cuello, las mangas y el borde inferior de la prenda.</p>

  <h2>Cómo se hace una camisa bordada</h2>
  <p>Se elige la manta, se marca la cuadrícula y se rellena con cruces de hilo, una por una. Una prenda con bordado extenso puede llevar muchas horas de trabajo.</p>

  <h2>Cómo cuidar tu camisa bordada</h2>
  <ul>
    <li>Lávala a mano con jabón neutro y agua fría.</li>
    <li>Sécala a la sombra, del revés, para conservar los colores.</li>
    <li>Plánchala por el revés con temperatura media.</li>
  </ul>
  <p><a class="boton" href="<?= url('catalogo') ?>">Ver camisas bordadas</a></p>
</article>
<?php include __DIR__ . '/includes/footer.php'; ?>
