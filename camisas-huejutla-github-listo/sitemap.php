<?php
// Sitemap XML dinámico: se genera desde la base de datos. Se sirve como /sitemap.xml (ver .htaccess)
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/blog.php';
header('Content-Type: application/xml; charset=utf-8');
$u = fn(string $loc, string $freq, string $prio, ?string $mod = null) =>
  "  <url>\n    <loc>" . htmlspecialchars(SITE_URL . '/' . ltrim($loc, '/')) . "</loc>\n" .
  ($mod ? "    <lastmod>" . substr($mod, 0, 10) . "</lastmod>\n" : '') .
  "    <changefreq>$freq</changefreq>\n    <priority>$prio</priority>\n  </url>\n";

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
echo $u('', 'weekly', '1.0');
echo $u('catalogo', 'weekly', '0.9');
echo $u('historia', 'monthly', '0.5');
echo $u('contacto', 'yearly', '0.4');
echo $u('blog', 'weekly', '0.6');
echo $u('servicios', 'yearly', '0.4');
echo $u('soporte', 'yearly', '0.3');
foreach (categorias() as $c) echo $u('categoria/' . $c['slug'], 'weekly', '0.8');
foreach (productos() as $p)  echo $u('camisa/' . $p['slug'], 'monthly', '0.7', $p['actualizado']);
foreach (entradas() as $en) echo $u('blog/' . $en['slug'], 'monthly', '0.6', $en['actualizado']);
echo '</urlset>';
