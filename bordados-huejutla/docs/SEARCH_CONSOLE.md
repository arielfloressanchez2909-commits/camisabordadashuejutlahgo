# Google Search Console

Publicar el sitio y enviarlo a Google **no garantiza** que se indexe pronto; puede tardar días o semanas.

## 1. Verificar la propiedad (etiqueta HTML)
1. Publica el sitio y entra a <https://search.google.com/search-console>.
2. **Agregar propiedad → Prefijo de URL** → pega tu URL exacta (p. ej. `https://usuario.github.io/bordados-huejutla/`).
3. Elige **Etiqueta HTML** y copia solo el valor de `content="..."`.
4. Ejecuta `python3 herramientas/configurar_sitio.py --usuario U --repo R --gsc EL_CODIGO` (o reemplaza `<!--GSC-->` en el `<head>` de cada `.html` por `<meta name="google-site-verification" content="EL_CODIGO">`). Sube los cambios.
5. Vuelve a Search Console y pulsa **Verificar**.

*Alternativa:* método de archivo HTML: descarga el archivo que da Google y súbelo a la raíz del repositorio.

## 2. Enviar el sitemap
**Sitemaps** → escribe `sitemap.xml` → **Enviar**. Debe aparecer "Correcto" y 18 URL descubiertas.

## 3. Revisar indexación
- **Inspección de URL**: pega la portada → "Solicitar indexación".
- **Páginas** (Indexación): revisa "No indexadas" y sus motivos.
- Comprueba que el canonical de cada página coincide con la URL publicada (si no ejecutaste el script, siguen con `USUARIO/REPO` y Google los ignorará).
- `404.html` está en `noindex` a propósito y no está en el sitemap.
