<?php
require_once __DIR__ . '/_inicio.php';
$errores = [];
function slugify_b(string $t): string {
    $t = strtr(mb_strtolower(trim($t)), ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n']);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $t), '-');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    if (($_POST['accion'] ?? '') === 'borrar') {
        db()->prepare('UPDATE entradas SET publicado = 0 WHERE id = ?')->execute([(int)($_POST['id'] ?? 0)]);
        admin_volver('blog.php', 'Entrada despublicada.');
    }
    $f = []; foreach (['titulo','resumen','meta_description','contenido','imagen','alt_imagen','title_imagen'] as $k) $f[$k] = trim((string)($_POST[$k] ?? ''));
    foreach ($f as $k => $v) if ($v === '') $errores[] = "Falta el campo $k.";
    if (mb_strlen($f['meta_description']) > 160) $errores[] = 'meta_description máximo 160 caracteres.';
    if (!preg_match('/^[a-z0-9-]+\.webp$/', $f['imagen'])) $errores[] = 'La imagen debe ser un .webp que ya esté en assets/img.';
    if (!$errores) {
        try {
            db()->prepare('INSERT INTO entradas (titulo,slug,resumen,meta_description,contenido,imagen,alt_imagen,title_imagen) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$f['titulo'], slugify_b($f['titulo']), $f['resumen'], $f['meta_description'], $f['contenido'], $f['imagen'], $f['alt_imagen'], $f['title_imagen']]);
            admin_volver('blog.php', 'Entrada publicada. Ya está en el blog y en el sitemap.');
        } catch (Throwable $e) { $errores[] = 'No se pudo publicar (¿ya existe una entrada con ese título?).'; }
    }
}
admin_cabecera('Blog', 'blog');
$lista = db()->query('SELECT id, titulo, slug, publicado, creado FROM entradas ORDER BY id DESC')->fetchAll();
?>
<section class="seccion">
  <h1>Blog</h1>
  <?php admin_flash(); ?>
  <?php if ($errores): ?><div class="aviso aviso-error" role="alert"><ul><?php foreach ($errores as $m) echo '<li>' . e($m) . '</li>'; ?></ul></div><?php endif; ?>
  <table><thead><tr><th>Título</th><th>Fecha</th><th>Estado</th><th></th></tr></thead><tbody>
  <?php foreach ($lista as $en): ?>
    <tr><td><a href="<?= e(url('blog/' . $en['slug'])) ?>"><?= e($en['titulo']) ?></a></td><td><?= e(substr($en['creado'], 0, 10)) ?></td><td><?= $en['publicado'] ? 'Publicada' : 'Oculta' ?></td>
    <td><?php if ($en['publicado']): ?><form method="post" action="<?= e(url('admin/blog.php')) ?>"><?= csrf_campo() ?><input type="hidden" name="accion" value="borrar"><input type="hidden" name="id" value="<?= (int)$en['id'] ?>"><button class="boton boton-claro" type="submit">Ocultar</button></form><?php endif; ?></td></tr>
  <?php endforeach; ?></tbody></table>

  <h2>Nueva entrada</h2>
  <p class="nota">En el contenido usa HTML sencillo: <code>&lt;h2&gt;</code>, <code>&lt;h3&gt;</code>, <code>&lt;p&gt;</code>, <code>&lt;ul&gt;&lt;li&gt;</code>. El título de la página ya es el H1.</p>
  <form method="post" action="<?= e(url('admin/blog.php')) ?>"><?= csrf_campo() ?>
    <p><label for="b-t">Título</label><input id="b-t" name="titulo" required maxlength="120"></p>
    <p><label for="b-r">Resumen (se ve en la lista del blog)</label><input id="b-r" name="resumen" required maxlength="255"></p>
    <p><label for="b-m">Meta description (máx. 160)</label><input id="b-m" name="meta_description" required maxlength="160"></p>
    <p><label for="b-c">Contenido (HTML)</label><textarea id="b-c" name="contenido" rows="10" required></textarea></p>
    <p><label for="b-i">Imagen (.webp en assets/img)</label><input id="b-i" name="imagen" required placeholder="blusa-bordada-floral.webp"></p>
    <p><label for="b-a">Texto alternativo (alt)</label><input id="b-a" name="alt_imagen" required maxlength="160"></p>
    <p><label for="b-ti">Atributo title de la imagen</label><input id="b-ti" name="title_imagen" required maxlength="160"></p>
    <button class="boton" type="submit">Publicar entrada</button>
  </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
