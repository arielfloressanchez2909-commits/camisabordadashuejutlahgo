# Reporte de conversión

## Diagnóstico del original
Tienda en PHP 8 + MySQL (36 archivos `.php`, `.htaccess` con URLs amigables, CSS/JS propios, 11 imágenes WebP). **El ZIP no incluía respaldo `.sql`**: nombres, precios, tallas, existencias, categorías y entradas de blog vivían solo en la base de datos y no se pueden recuperar.

## Archivos PHP
| Original | Resultado |
|---|---|
| `includes/header.php`, `footer.php` | Convertidos: se repiten en cada HTML (menú, SEO, pie). |
| `index.php`, `historia.php`, `contacto.php` | Convertidos a `index.html`, `historia.html`, `contacto.html`. El texto de historia y portada se conservó. |
| `catalogo.php`, `producto.php`, `includes/tarjeta.php` | Convertidos a `catalogo.html`, 3 `categoria-*.html` y 8 páginas de producto. |
| `servicios.php` | Reescrito como `servicios.html` ("Cómo comprar"): el original describía carrito, pagos y tickets que ya no existen. |
| `404.php` | `404.html`. |
| `sitemap.php`, `robots.php` | `sitemap.xml`, `robots.txt` estáticos (18 URL). |
| `.htaccess` | Eliminado: GitHub Pages no usa Apache. Las URLs amigables pasan a ser archivos `.html`. |
| `assets/` | `css/`, `js/`, `img/productos/`, `img/galeria/` (imágenes intactas, mismos archivos WebP). |

## Funcionalidades que NO se pudieron conservar
Carrito, checkout, pagos (`pagos.php`, `pago-demo.php`, Mercado Pago, notificaciones), pedidos y "mis compras", registro e inicio de sesión, panel `admin/` (productos, blog, pedidos, mensajes, tickets), mesa de ayuda con tickets (`soporte`), blog dinámico (`blog.php`, `entrada.php`: contenido en MySQL), envío de correos, existencias por talla, precios, endpoint `salud.php`, formulario guardado en base de datos.
**Alternativas:** WhatsApp para pedidos; formulario vía servicio externo (Formspree u otro); para tienda real, un hosting con PHP/MySQL (como el original) o una plataforma de comercio electrónico. Si recuperas la base de datos (phpMyAdmin → Exportar), se pueden incorporar precios, tallas y blog.

## Decisiones y supuestos (revisa)
- Nombres de producto derivados de los nombres de archivo de imagen (solo "Colibrí Huasteco" estaba confirmado en el original). Categoría asignada por prefijo: `blusa-*` → mujer, `camisa-nino-*` → niños, resto → hombre. Descripciones y ALT escritos observando las imágenes; **no se afirmó material, precio, talla ni envío**.
- Se omitieron las políticas de envío ($99 / gratis desde $1,500) y el pago con tarjeta: pertenecían a un sistema de compra simulado ("demo").
- Se omitieron enlaces de Facebook, Instagram y videollamada: eran direcciones genéricas de ejemplo.
- Se conservó el pie "Proyecto académico — IT Huejutla" del original.
- Se omitió el video (`assets/video/proceso-bordado.mp4` no estaba en el ZIP) y su `VideoObject`.
- Se agregaron `galeria.html` y `privacidad.html` (pedidas en la estructura sugerida). Tipografías Fraunces/Figtree siguen cargándose de Google Fonts.

## Errores corregidos
- Referencias absolutas/`BASE_PATH` y `.htaccess` sustituidos por rutas relativas (0 menciones de `.php`, 0 rutas absolutas).
- Dependencia de base de datos en el menú, el sitemap y los SEO eliminada.
- Etiquetas `alt`, `width/height` y `loading="lazy"` en todas las imágenes de listas; título y descripción únicos por página; un `h1` por página.
- GA4 ya no se carga siempre: solo con consentimiento y sin duplicar el código.

## Pruebas
**Realizadas localmente** (servidor simulando `/mi-repo/`, Chromium sin red externa): 18 páginas sin errores JS ni 404 internos; enlaces, imágenes, CSS y JS existentes; un H1, ALT y descripción en cada página; sitemap coherente con los archivos; menú móvil, búsqueda del catálogo, banner de consentimiento, carga única de gtag y eventos en `dataLayer` (con un ID de prueba); `configurar_sitio.py` probado en una copia; sin desbordamiento horizontal a 390 px.
**Solo posibles tras publicar:** URL canónica real, que Google Fonts cargue, que GA4 reciba eventos en Tiempo real, verificación e indexación en Search Console, vista previa al compartir (Open Graph), la página 404 con ruta real, y que el formulario envíe con tu endpoint. No se probó en dispositivos físicos ni se midió velocidad con Lighthouse.
