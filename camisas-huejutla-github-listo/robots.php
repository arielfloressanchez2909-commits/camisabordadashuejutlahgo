<?php
// robots.txt dinámico: siempre apunta al sitemap con el dominio real (.htaccess lo sirve como /robots.txt)
require_once __DIR__ . '/includes/config.php';
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\nAllow: /\n";
foreach (['/includes/', '/database/', '/docs/', '/storage/', '/tests/', '/admin/', '/carrito', '/checkout', '/ingresar', '/registro',
          '/mis-compras', '/pedido/', '/pago-resultado', '/pago-demo.php', '/notificacion.php', '/salud'] as $r) echo "Disallow: $r\n";
echo "\nSitemap: " . SITE_URL . "/sitemap.xml\n";
