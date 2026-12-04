<?php
require_once __DIR__ . '/_inicio.php';
function slugify(string $t): string {
    $t = strtr(mb_strtolower(trim($t)), ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n']);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $t), '-');
}
$errores = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    post_valido();
    $acc = (string)($_POST['accion'] ?? '');
    if ($acc === 'stock') {                                   // actualiza precio y existencias por talla
        $id = (int)($_POST['id'] ?? 0); $precio = (float)($_POST['precio'] ?? 0);
        if ($id && $precio > 0) {
            db()->prepare('UPDATE productos SET precio = ?, destacado = ? WHERE id = ?')->execute([$precio, isset($_POST['destacado']) ? 1 : 0, $id]);
            $up = db()->prepare('UPDATE producto_tallas SET stock = ? WHERE producto_id = ? AND talla = ?');
            foreach ((array)($_POST['stock'] ?? []) as $talla => $cant) $up->execute([max(0, (int)$cant), $id, (string)$talla]);
            admin_volver('productos.php', 'Producto actualizado.');
        }
        $errores[] = 'El precio debe ser mayor que cero.';
    } elseif ($acc === 'nuevo') {
        $f = []; foreach (['nombre','motivo','descripcion','imagen','alt_imagen','title_imagen','meta_title','meta_description'] as $k) $f[$k] = trim((string)($_POST[$k] ?? ''));
        $cat = (int)($_POST['categoria_id'] ?? 0); $precio = (float)($_POST['precio'] ?? 0); $stock = max(0, (int)($_POST['stock'] ?? 0));
        foreach ($f as $k => $val) if ($val === '') $errores[] = "Falta el campo $k.";
        if (!$cat || $precio <= 0) $errores[] = 'Elige categoría y un precio mayor que cero.';
        if (!preg_match('/^[a-z0-9-]+\.webp$/', $f['imagen'])) $errores[] = 'La imagen debe ser un archivo .webp ya subido a assets/img (solo minúsculas, números y guiones).';
        if (mb_strlen($f['meta_description']) > 160 || mb_strlen($f['meta_title']) > 70) $errores[] = 'meta_title máximo 70 caracteres y meta_description máximo 160.';
        if (!$errores) {
            $pdo = db(); $pdo->beginTransaction();
            try {
                $pdo->prepare('INSERT INTO productos (categoria_id,nombre,slug,descripcion,motivo,precio,imagen,alt_imagen,title_imagen,meta_title,meta_description) VALUES (?,?,?,?,?,?,?,?,?,?,?)')
                    ->execute([$cat, $f['nombre'], slugify($f['nombre']), $f['descripcion'], $f['motivo'], $precio, $f['imagen'], $f['alt_imagen'], $f['title_imagen'], $f['meta_title'], $f['meta_description']]);
                $pid = (int)$pdo->lastInsertId();
                $tallas = $cat === 3 ? ['4','6','8','10'] : ['S','M','L','XL'];
                $ins = $pdo->prepare('INSERT INTO producto_tallas (producto_id, talla, stock, orden) VALUES (?,?,?,?)');
                foreach ($tallas as $i => $t) $ins->execute([$pid, $t, $stock, $i + 1]);
                $pdo->commit();
                admin_volver('productos.php', 'Producto creado. Ya aparece en el catálogo y en el sitemap.');
            } catch (Throwable $e) { $pdo->rollBack(); $errores[] = 'No se pudo crear (¿ya existe un producto con ese nombre?).'; }
        }
    }
}
admin_cabecera('Productos y existencias', 'productos');
$lista = productos();
$tallas = db()->query('SELECT * FROM producto_tallas ORDER BY producto_id, orden')->fetchAll();
$por = []; foreach ($tallas as $t) $por[$t['producto_id']][] = $t;
?>
<section class="seccion">
  <h1>Productos y existencias</h1>
  <?php admin_flash(); ?>
  <?php if ($errores): ?><div class="aviso aviso-error" role="alert"><ul><?php foreach ($errores as $m) echo '<li>' . e($m) . '</li>'; ?></ul></div><?php endif; ?>
  <div style="overflow-x:auto"><table class="tabla-admin">
    <thead><tr><th>Producto</th><th>Precio (MXN)</th><th>Existencias por talla</th><th>Destacado</th><th></th></tr></thead><tbody>
    <?php foreach ($lista as $p): ?>
      <?php $f = 'f' . (int)$p['id']; ?>
      <tr>
        <td><form id="<?= $f ?>" method="post" action="<?= e(url('admin/productos.php')) ?>"><?= csrf_campo() ?>
          <input type="hidden" name="accion" value="stock"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"></form>
          <?= e($p['nombre']) ?><br><small><?= e($p['categoria']) ?></small></td>
        <td><input form="<?= $f ?>" type="number" name="precio" step="0.01" min="1" value="<?= e((string)$p['precio']) ?>" aria-label="Precio de <?= e($p['nombre']) ?>"></td>
        <td><?php foreach ($por[$p['id']] ?? [] as $t): ?>
          <label><?= e($t['talla']) ?> <input form="<?= $f ?>" type="number" min="0" name="stock[<?= e($t['talla']) ?>]" value="<?= (int)$t['stock'] ?>" aria-label="Existencia talla <?= e($t['talla']) ?>"></label>
        <?php endforeach; ?></td>
        <td><input form="<?= $f ?>" type="checkbox" name="destacado" value="1" <?= $p['destacado'] ? 'checked' : '' ?> aria-label="Destacado"></td>
        <td><button form="<?= $f ?>" class="boton" type="submit">Guardar</button></td>
      </tr>
    <?php endforeach; ?>
    </tbody></table></div>

  <h2>Agregar producto</h2>
  <p class="nota">Primero copia la foto en formato WebP a <code>assets/img/</code> (mejor menos de 150 KB). Las tallas se crean solas.</p>
  <form method="post" action="<?= e(url('admin/productos.php')) ?>"><?= csrf_campo() ?><input type="hidden" name="accion" value="nuevo">
    <p><label for="n-nombre">Nombre</label><input id="n-nombre" name="nombre" required maxlength="120"></p>
    <p><label for="n-cat">Categoría</label><select id="n-cat" name="categoria_id"><?php foreach (categorias() as $c) echo '<option value="' . (int)$c['id'] . '">' . e($c['nombre']) . '</option>'; ?></select></p>
    <p><label for="n-motivo">Motivo del bordado</label><input id="n-motivo" name="motivo" required maxlength="80"></p>
    <p><label for="n-precio">Precio (MXN)</label><input id="n-precio" name="precio" type="number" step="0.01" min="1" required></p>
    <p><label for="n-stock">Existencia inicial por talla</label><input id="n-stock" name="stock" type="number" min="0" value="5" required></p>
    <p><label for="n-desc">Descripción</label><textarea id="n-desc" name="descripcion" rows="3" required></textarea></p>
    <p><label for="n-img">Archivo de imagen (.webp)</label><input id="n-img" name="imagen" required placeholder="camisa-nueva.webp"></p>
    <p><label for="n-alt">Texto alternativo (alt)</label><input id="n-alt" name="alt_imagen" required maxlength="160"></p>
    <p><label for="n-tit">Atributo title de la imagen</label><input id="n-tit" name="title_imagen" required maxlength="160"></p>
    <p><label for="n-mt">Meta title (máx. 70)</label><input id="n-mt" name="meta_title" required maxlength="70"></p>
    <p><label for="n-md">Meta description (máx. 160)</label><input id="n-md" name="meta_description" required maxlength="160"></p>
    <button class="boton" type="submit">Crear producto</button>
  </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
