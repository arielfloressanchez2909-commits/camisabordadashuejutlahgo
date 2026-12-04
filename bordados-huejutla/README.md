# Bordados de Huejutla — sitio estático para GitHub Pages

Catálogo de camisas y blusas bordadas a mano (punto de cruz, Huasteca hidalguense), convertido de PHP/MySQL a **HTML + CSS + JavaScript** sin servidor.

> **Léelo primero:** esta versión es un **catálogo**, no una tienda. El carrito, las cuentas, los pagos, el panel de administración, la mesa de ayuda y el blog dependían de PHP/MySQL y **no existen aquí**. Los precios, tallas, existencias y artículos del blog estaban solo en la base de datos, que no venía en el ZIP; no se inventaron. Detalle en [`docs/REPORTE.md`](docs/REPORTE.md).

## Estructura

```
index.html  catalogo.html  galeria.html  historia.html  servicios.html  contacto.html  privacidad.html  404.html
categoria-*.html (3)   camisa-*.html / blusa-*.html (8 productos)
css/estilos.css   js/main.js   js/config.js   js/analytics.js
img/productos/  img/galeria/
herramientas/configurar_sitio.py
robots.txt  sitemap.xml  .nojekyll  docs/
```
Todas las rutas son **relativas** y las páginas están en la raíz, por lo que funcionan bajo `https://usuario.github.io/nombre-repo/`.

## Datos que debes completar (no se inventaron)

| Dato | Dónde | Estado |
|---|---|---|
| URL pública (canonical, sitemap, robots, Open Graph) | marcador `https://USUARIO.github.io/REPO` | pendiente |
| Ruta base de la página 404 | `<meta name="base-path" content="/REPO/">` en `404.html` | pendiente |
| ID de Google Analytics 4 | `js/analytics.js` (`G-XXXXXXXXXX`) | pendiente |
| Código de Search Console | marcador `<!--GSC-->` en el `<head>` | pendiente |
| WhatsApp de la tienda | `js/config.js` | pendiente (el original traía un número de ejemplo `527710000000`; no se usó) |
| Formulario de contacto | `js/config.js` (`formEndpoint`) | pendiente |
| Precios, tallas, existencias | no existen en el ZIP | pendiente |

**Forma rápida** (reemplaza todo con un comando, desde la carpeta del proyecto):
```bash
python3 herramientas/configurar_sitio.py --usuario TU_USUARIO --repo NOMBRE_DEL_REPO \
  --ga G-XXXXXXXXXX --gsc CODIGO_SEARCH_CONSOLE --whatsapp 52771XXXXXXX --formulario https://formspree.io/f/XXXX
```
Todos los parámetros salvo usuario/repo son opcionales. Para un repositorio llamado `TU_USUARIO.github.io` o un dominio propio: `--dominio https://tudominio.com`.

Hasta que lo hagas: los botones de WhatsApp llevan a `contacto.html`, el formulario permanece oculto y no se muestra el banner de cookies (GA no está activo).

## Publicar en GitHub Pages

1. En GitHub: **New repository** → nombre (p. ej. `bordados-huejutla`) → **Public** → Create.
2. Descomprime este ZIP y ejecuta el script de configuración (arriba) con tu usuario y el nombre exacto del repositorio.
3. Sube **el contenido** de la carpeta a la raíz del repositorio (**Add file → Upload files**, arrastra los archivos, incluido `.nojekyll`; si tu sistema oculta archivos que empiezan con punto, créalo vacío desde GitHub). Commit.
4. **Settings → Pages → Build and deployment → Source: Deploy from a branch → Branch: `main` / `(root)` → Save.**
5. Espera 1–3 minutos. La URL aparece arriba en Settings → Pages: `https://TU_USUARIO.github.io/NOMBRE_DEL_REPO/`.

## Google Search Console
Ver [`docs/SEARCH_CONSOLE.md`](docs/SEARCH_CONSOLE.md). Google Analytics 4: [`docs/ANALYTICS.md`](docs/ANALYTICS.md).

## Cómo agregar o cambiar un producto
No hay base de datos: copia un archivo de producto (p. ej. `camisa-nino-flores.html`), cambia nombre, textos, imagen y `canonical`, agrégalo a la rejilla de `catalogo.html` y su categoría, y a `sitemap.xml`. Guarda la imagen en `img/productos/` (WebP, 800×800).
