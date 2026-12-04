<?php /* Uso: $p = producto; include 'tarjeta.php' */ ?>
<article class="tarjeta" data-nombre="<?= e(mb_strtolower($p['nombre'] . ' ' . $p['motivo'])) ?>">
  <a href="<?= url('camisa/' . $p['slug']) ?>" title="Ver <?= e($p['nombre']) ?>">
    <img src="<?= url('assets/img/' . $p['imagen']) ?>" width="800" height="800" loading="lazy"
         alt="<?= e($p['alt_imagen']) ?>" title="<?= e($p['title_imagen']) ?>">
  </a>
  <div class="tarjeta-info">
    <h3><a href="<?= url('camisa/' . $p['slug']) ?>"><?= e($p['nombre']) ?></a></h3>
    <p class="tarjeta-motivo">Motivo: <?= e($p['motivo']) ?></p>
    <p class="tarjeta-precio"><?= precio((float)$p['precio']) ?></p>
  </div>
</article>
