<?php
require_once __DIR__ . '/sesion.php';
require_once __DIR__ . '/carrito_fn.php';
$seo = array_merge([
    'title' => 'Camisas bordadas tradicionales de Huejutla de Reyes, Hidalgo',
    'description' => 'Camisas y blusas bordadas a mano en punto de cruz, tradición de la Huasteca hidalguense. Compra artesanía de Huejutla de Reyes.',
    'canonical' => url(''),
    'image' => 'assets/img/og-camisas-bordadas.webp',
    'type' => 'website',
    'schema' => null,
    'robots' => 'index,follow',
], $seo ?? []);
$canonical = SITE_URL . '/' . ltrim(str_replace(BASE_PATH, '', $seo['canonical']), '/');
?>
<!DOCTYPE html>
<html lang="es-MX">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($seo['title']) ?></title>
<meta name="description" content="<?= e($seo['description']) ?>">
<meta name="robots" content="<?= e($seo['robots']) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<meta property="og:type" content="<?= e($seo['type']) ?>">
<meta property="og:title" content="<?= e($seo['title']) ?>">
<meta property="og:description" content="<?= e($seo['description']) ?>">
<meta property="og:url" content="<?= e($canonical) ?>">
<meta property="og:image" content="<?= e(SITE_URL . '/' . $seo['image']) ?>">
<meta property="og:locale" content="es_MX">
<meta name="twitter:card" content="summary_large_image">
<meta name="geo.region" content="MX-HID"><meta name="geo.placename" content="Huejutla de Reyes">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,800&family=Figtree:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<?php if (GSC_VERIFICACION !== ''): ?><meta name="google-site-verification" content="<?= e(GSC_VERIFICACION) ?>">
<?php endif; ?>
<?php if (GA_ID !== '' && !str_starts_with($seo['robots'], 'noindex')): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e(GA_ID) ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= e(GA_ID) ?>');</script>
<?php endif; ?>
<?php if ($seo['schema']): ?><script type="application/ld+json"><?= json_encode($seo['schema'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script><?php endif; ?>
</head>
<body>
<a class="saltar" href="#contenido">Saltar al contenido</a>
<header class="cabecera">
  <a class="marca" href="<?= url('') ?>"><?= e(SITE_NAME) ?></a>
  <button class="menu-btn" aria-expanded="false" aria-controls="menu">Menú</button>
  <nav id="menu" class="menu" aria-label="Principal">
    <a href="<?= url('catalogo') ?>">Catálogo</a>
    <a href="<?= url('categoria/camisas-hombre') ?>">Hombre</a>
    <a href="<?= url('categoria/blusas-mujer') ?>">Mujer</a>
    <a href="<?= url('categoria/camisas-ninos') ?>">Niños</a>
    <a href="<?= url('blog') ?>">Blog</a>
    <a href="<?= url('contacto') ?>">Contacto</a>
    <a href="<?= url('soporte') ?>">Soporte</a>
    <a href="<?= url(usuario() ? 'mis-compras' : 'ingresar') ?>"><?= usuario() ? 'Mis compras' : 'Ingresar' ?></a>
    <a class="menu-cta" href="<?= url('carrito') ?>">Carrito (<?= carrito_cantidad() ?>)</a>
  </nav>
</header>
<main id="contenido">
<?php if (!empty($_SESSION['flash'])): ?><p class="aviso aviso-error aviso-flash" role="alert"><?= e($_SESSION['flash']) ?></p><?php unset($_SESSION['flash']); endif; ?>
