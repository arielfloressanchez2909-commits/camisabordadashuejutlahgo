<?php
// ---- Configuración ----
// En el hosting (InfinityFree) crea includes/config.local.php con tus datos reales (ver docs/manual-tecnico.md).
// Ese archivo NO se sube a GitHub (está en .gitignore). Aquí quedan los valores para XAMPP.
if (is_file(__DIR__ . '/config.local.php')) require __DIR__ . '/config.local.php';
function cfg(string $k, $v) { if (!defined($k)) define($k, $v); }

cfg('DB_HOST', 'localhost');
cfg('DB_NAME', 'camisas_huejutla');
cfg('DB_USER', 'root');
cfg('DB_PASS', '');            // XAMPP: contraseña vacía por defecto

// Carpeta del proyecto dentro de htdocs. Se detecta sola.
$__doc  = (string)($_SERVER['DOCUMENT_ROOT'] ?? '');
$__doc  = $__doc !== '' ? rtrim(str_replace('\\', '/', (string)realpath($__doc)), '/') : '';
$__raiz = str_replace('\\', '/', (string)realpath(__DIR__ . '/..'));
cfg('BASE_PATH', ($__doc !== '' && strpos($__raiz, $__doc) === 0) ? substr($__raiz, strlen($__doc)) : '/camisas-huejutla');
unset($__doc, $__raiz);

// Dirección pública del sitio. En producción: 'https://tu-sitio.infinityfreeapp.com'
$__host  = strtolower((string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
if (!preg_match('/^[a-z0-9.-]+(:\d+)?$/', $__host)) $__host = 'localhost';   // evita cabeceras Host falsas
$__local = (bool)preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $__host);
$__https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
cfg('SITE_URL', (($__local || !$__https) ? 'http' : 'https') . '://' . $__host . BASE_PATH);
unset($__host, $__local, $__https);
cfg('SITE_NAME', 'Bordados de Huejutla');
cfg('WHATSAPP',  '527710000000');   // número con lada país, sin +
cfg('CORREO_TIENDA', 'tienda@example.com');   // remitente y buzón de avisos

// ---- Tienda ----
cfg('ENVIO_COSTO',        99.00);
cfg('ENVIO_GRATIS_DESDE', 1500.00);
cfg('PEDIDO_MINUTOS',     60);

// ---- Pagos ----
cfg('PAGO_MODO', 'demo');          // 'demo' = simulado | 'mercadopago'
cfg('MP_ACCESS_TOKEN', '');
cfg('SOLO_TARJETA', true);

// ---- Marketing y medición (Módulo 2) ----
cfg('GA_ID', '');                  // Ejemplo: 'G-XXXXXXXXXX' (Google Analytics 4). Vacío = no se carga.
cfg('GSC_VERIFICACION', '');       // Contenido de la etiqueta google-site-verification de Search Console
cfg('URL_FACEBOOK',  'https://www.facebook.com/');   // Cambia por tu página real
cfg('URL_INSTAGRAM', 'https://www.instagram.com/');
cfg('URL_VIDEOCONFERENCIA', 'https://meet.google.com/');   // Enlace fijo de Google Meet / Zoom para atención por videollamada

// ---- Correo ----
cfg('CORREOS_ACTIVOS', true);      // true = intenta enviar con mail(); siempre se registra en storage/correos.log
