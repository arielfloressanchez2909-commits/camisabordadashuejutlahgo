# Google Analytics 4

1. En <https://analytics.google.com> crea una propiedad y un **flujo de datos web** con tu URL. Copia el **ID de medición** (`G-XXXXXXXXXX`).
2. Colócalo en `js/analytics.js` (`GA_MEASUREMENT_ID`) o con `configurar_sitio.py --ga`. **No pegues además el código de gtag en los HTML**: `analytics.js` es el único lugar donde se instala.
3. **Consentimiento:** GA se carga solo si el visitante pulsa *Aceptar* en el banner. Si rechaza, no se carga. Revisa `privacidad.html` y ajústalo a tus obligaciones legales (este texto es una base, no asesoría legal).

## Eventos configurados
| Evento | Cuándo |
|---|---|
| `page_view` | automático de GA4 |
| `clic_producto` (`producto`, `pagina`) | clic en una tarjeta o foto de producto |
| `clic_whatsapp` (`producto`, `pagina`) | clic en un botón de WhatsApp |
| `clic_contacto` | clic en enlaces a contacto, `mailto:` o `tel:` |
| `clic_categoria` | clic en una categoría de la portada |
| `visita_galeria` | al abrir `galeria.html` |
| `navegacion_interna` | clic en otros enlaces entre páginas |
| `envio_formulario_contacto` | envío correcto del formulario |

## Comprobar que llegan
1. Abre el sitio publicado, acepta las cookies, y navega (producto, WhatsApp, galería).
2. En GA4: **Informes → Tiempo real** (o **Administrar → DebugView** con la extensión Google Analytics Debugger). Los eventos aparecen en segundos.
3. Si no aparece nada: desactiva bloqueadores de anuncios, confirma que el ID no sea `G-XXXXXXXXXX`, y mira en la pestaña Red si se carga `gtag/js?id=G-...`.
4. Para ver los parámetros en informes, regístralos como dimensiones personalizadas (Administrar → Definiciones personalizadas).
