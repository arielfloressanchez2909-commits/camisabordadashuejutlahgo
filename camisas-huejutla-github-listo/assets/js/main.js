// Menú móvil
const btn = document.querySelector('.menu-btn');
const menu = document.getElementById('menu');
if (btn && menu) {
  btn.addEventListener('click', () => {
    const abierto = menu.classList.toggle('abierto');
    btn.setAttribute('aria-expanded', abierto);
  });
}

// Búsqueda en vivo en el catálogo (filtra por nombre y motivo)
const buscar = document.getElementById('buscar');
const lista = document.getElementById('lista');
const vacio = document.getElementById('sin-resultados');
if (buscar && lista) {
  buscar.addEventListener('input', () => {
    const q = buscar.value.trim().toLowerCase();
    let visibles = 0;
    lista.querySelectorAll('.tarjeta').forEach(t => {
      const coincide = t.dataset.nombre.includes(q);
      t.hidden = !coincide;
      if (coincide) visibles++;
    });
    if (vacio) vacio.hidden = visibles > 0;
  });
}

// Validación del formulario de contacto (el servidor valida de nuevo)
const form = document.querySelector('.contacto form');
if (form) {
  form.addEventListener('submit', ev => {
    const correo = form.correo.value.trim();
    const mensaje = form.mensaje.value.trim();
    if (!form.nombre.value.trim() || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(correo) || mensaje.length < 10) {
      ev.preventDefault();
      let aviso = form.querySelector('.aviso-js');
      if (!aviso) {
        aviso = document.createElement('div');
        aviso.className = 'aviso aviso-error aviso-js';
        aviso.setAttribute('role', 'alert');
        form.prepend(aviso);
      }
      aviso.textContent = 'Revisa tu nombre, un correo válido y un mensaje de al menos 10 caracteres.';
      aviso.scrollIntoView({block: 'center'});
    }
  });
}

// Evita doble clic en formularios de compra y pago (dos pedidos por error)
document.querySelectorAll('.datos, .comprar, .resumen form').forEach(f => {
  f.addEventListener('submit', ev => {
    const b = ev.submitter;
    if (b && b.type === 'submit') setTimeout(() => { b.disabled = true; }, 0);
  });
});
window.addEventListener('pageshow', e => {
  if (e.persisted) document.querySelectorAll('button[type=submit]:disabled').forEach(b => { b.disabled = false; });
});
