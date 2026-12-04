(function () {
  'use strict';
  var CFG = window.SITIO || {};

  // Menú móvil
  var btn = document.querySelector('.menu-btn');
  var menu = document.getElementById('menu');
  if (btn && menu) {
    btn.addEventListener('click', function () {
      var abierto = menu.classList.toggle('abierto');
      btn.setAttribute('aria-expanded', String(abierto));
    });
  }

  // Búsqueda en vivo en el catálogo
  var buscar = document.getElementById('buscar');
  var lista = document.getElementById('lista');
  var vacio = document.getElementById('sin-resultados');
  if (buscar && lista) {
    buscar.addEventListener('input', function () {
      var q = buscar.value.trim().toLowerCase();
      var visibles = 0;
      lista.querySelectorAll('.tarjeta').forEach(function (t) {
        var ok = t.dataset.nombre.indexOf(q) !== -1;
        t.hidden = !ok;
        if (ok) visibles++;
      });
      if (vacio) vacio.hidden = visibles > 0;
    });
  }

  // Enlaces de WhatsApp: solo se activan si hay un número configurado
  var wa = String(CFG.whatsapp || '').replace(/\D/g, '');
  document.querySelectorAll('[data-wa]').forEach(function (a) {
    if (wa) {
      a.href = 'https://wa.me/' + wa + '?text=' + encodeURIComponent(a.dataset.wa);
      a.target = '_blank';
      a.rel = 'noopener';
    } else if (!a.getAttribute('href') || a.getAttribute('href') === '#') {
      a.href = 'contacto.html';
    }
  });

  // Formulario de contacto (solo visible si hay un servicio de formularios configurado)
  var form = document.getElementById('form-contacto');
  var aviso = document.getElementById('aviso-contacto');
  var res = document.getElementById('resultado-form');
  if (aviso && (wa || CFG.formEndpoint)) aviso.hidden = true;
  if (form && CFG.formEndpoint) {
    form.hidden = false;
    form.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var f = form.elements;
      var correoOk = /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(f.correo.value.trim());
      if (!f.nombre.value.trim() || !correoOk || f.mensaje.value.trim().length < 10) {
        res.textContent = 'Revisa tu nombre, un correo válido y un mensaje de al menos 10 caracteres.';
        return;
      }
      if (f.sitio_web.value) return; // anti-spam
      var boton = form.querySelector('button[type=submit]');
      boton.disabled = true;
      fetch(CFG.formEndpoint, { method: 'POST', headers: { 'Accept': 'application/json' }, body: new FormData(form) })
        .then(function (r) {
          if (!r.ok) throw new Error('HTTP ' + r.status);
          form.reset();
          res.textContent = 'Mensaje enviado. Te responderemos al correo que escribiste.';
          if (window.rastrearEvento) window.rastrearEvento('envio_formulario_contacto', {});
        })
        .catch(function () { res.textContent = 'No se pudo enviar el mensaje. Inténtalo de nuevo o escríbenos por WhatsApp.'; })
        .then(function () { boton.disabled = false; });
    });
  }
})();
