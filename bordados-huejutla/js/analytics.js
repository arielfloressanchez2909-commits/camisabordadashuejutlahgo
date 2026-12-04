/* Google Analytics 4 — configuración independiente.
   1) Sustituye el valor de GA_MEASUREMENT_ID por tu ID real (formato G-XXXXXXXXXX).
   2) GA solo se carga si el visitante acepta las cookies de medición.
   Este es el ÚNICO lugar donde se instala gtag.js (no lo agregues también en el HTML). */
(function () {
  'use strict';
  var GA_MEASUREMENT_ID = 'G-XXXXXXXXXX'; // <-- REEMPLAZAR por el ID real de medición
  var CLAVE = 'consentimiento_analytics';
  var idValido = /^G-[A-Z0-9]{6,}$/.test(GA_MEASUREMENT_ID) && GA_MEASUREMENT_ID !== 'G-XXXXXXXXXX';
  var cargado = false;

  window.dataLayer = window.dataLayer || [];
  function gtag() { window.dataLayer.push(arguments); }

  function leer() { try { return localStorage.getItem(CLAVE); } catch (e) { return null; } }
  function guardar(v) { try { localStorage.setItem(CLAVE, v); } catch (e) {} }

  // Función pública para enviar eventos (no hace nada si GA no está activo)
  window.rastrearEvento = function (nombre, params) {
    if (cargado) gtag('event', nombre, params || {});
  };

  function cargarGA() {
    if (cargado || !idValido) return;
    cargado = true;
    gtag('consent', 'default', { analytics_storage: 'granted' });
    gtag('js', new Date());
    gtag('config', GA_MEASUREMENT_ID);
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(GA_MEASUREMENT_ID);
    document.head.appendChild(s);
  }

  // Eventos: se delegan en document para cubrir todas las páginas
  document.addEventListener('click', function (ev) {
    var a = ev.target.closest && ev.target.closest('a');
    if (!a) return;
    var tipo = a.dataset.evento;
    var pagina = location.pathname.split('/').pop() || 'index.html';
    if (tipo === 'clic_producto') window.rastrearEvento('clic_producto', { producto: a.dataset.producto || '', pagina: pagina });
    else if (tipo === 'clic_whatsapp') window.rastrearEvento('clic_whatsapp', { producto: a.dataset.producto || '', pagina: pagina });
    else if (tipo === 'clic_categoria') window.rastrearEvento('clic_categoria', { pagina: pagina });
    var h = a.getAttribute('href') || '';
    if (a.dataset.contacto || /^(mailto:|tel:)/.test(h) || /(^|\/)contacto\.html$/.test(h)) window.rastrearEvento('clic_contacto', { destino: h, pagina: pagina });
    if (a.hostname === location.hostname && /\.html$/.test(a.pathname) && !tipo) window.rastrearEvento('navegacion_interna', { destino: a.pathname.split('/').pop() });
  });

  function iniciar() {
    if (/galeria\.html$/.test(location.pathname)) window.rastrearEvento('visita_galeria', {});
  }

  function bannerConsentimiento() {
    var b = document.createElement('div');
    b.className = 'consentimiento';
    b.setAttribute('role', 'region');
    b.setAttribute('aria-label', 'Cookies de medición');
    b.innerHTML = '<p>Usamos Google Analytics para medir las visitas. ¿Aceptas las cookies de medición? <a href="privacidad.html">Más información</a></p>' +
      '<button type="button" class="boton" data-acepta>Aceptar</button><button type="button" class="boton boton-claro" data-rechaza>Rechazar</button>';
    document.body.appendChild(b);
    b.querySelector('[data-acepta]').addEventListener('click', function () { guardar('si'); b.remove(); cargarGA(); iniciar(); });
    b.querySelector('[data-rechaza]').addEventListener('click', function () { guardar('no'); b.remove(); });
  }

  var estado = leer();
  if (estado === 'si') { cargarGA(); iniciar(); }
  else if (estado !== 'no' && idValido) bannerConsentimiento(); // sin ID real no se muestra el banner
})();
