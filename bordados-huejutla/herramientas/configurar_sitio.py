#!/usr/bin/env python3
"""Reemplaza los marcadores del sitio por tus datos reales.
Uso (desde la carpeta del proyecto):
  python3 herramientas/configurar_sitio.py --usuario TU_USUARIO --repo NOMBRE_REPO \
      [--ga G-XXXXXXXXXX] [--gsc CODIGO_DE_VERIFICACION] [--whatsapp 52771XXXXXXX] [--formulario URL]
Si el repositorio se llama TU_USUARIO.github.io (sitio de usuario) o usas dominio propio, usa --repo "" y --dominio https://tudominio.com
"""
import argparse, pathlib, re, sys
ap = argparse.ArgumentParser()
ap.add_argument('--usuario'); ap.add_argument('--repo', default=None); ap.add_argument('--dominio')
ap.add_argument('--ga'); ap.add_argument('--gsc'); ap.add_argument('--whatsapp'); ap.add_argument('--formulario')
a = ap.parse_args()
raiz = pathlib.Path(__file__).resolve().parent.parent
if a.dominio: nueva = a.dominio.rstrip('/'); ruta = '/'
elif a.usuario and a.repo is not None:
    nueva = f'https://{a.usuario}.github.io' + (f'/{a.repo}' if a.repo else ''); ruta = f'/{a.repo}/' if a.repo else '/'
else: nueva = None
for f in list(raiz.glob('*.html')) + [raiz/'sitemap.xml', raiz/'robots.txt']:
    t = f.read_text(encoding='utf8'); o = t
    if nueva:
        t = t.replace('https://USUARIO.github.io/REPO', nueva)
        t = t.replace('<meta name="base-path" content="/REPO/">', f'<meta name="base-path" content="{ruta}">')
    if a.gsc: t = t.replace('<!--GSC-->', f'<meta name="google-site-verification" content="{a.gsc}">')
    if t != o: f.write_text(t, encoding='utf8')
def sub(arch, patron, nuevo):
    p = raiz/arch; t = p.read_text(encoding='utf8'); n = re.sub(patron, nuevo, t, count=1)
    if n == t: print(f'AVISO: no se modificó {arch}')
    p.write_text(n, encoding='utf8')
if a.ga:
    if not re.fullmatch(r'G-[A-Z0-9]{6,}', a.ga): sys.exit('ID de GA4 no válido (formato G-XXXXXXXXXX)')
    sub('js/analytics.js', r"var GA_MEASUREMENT_ID = '[^']*';", f"var GA_MEASUREMENT_ID = '{a.ga}';")
if a.whatsapp: sub('js/config.js', r'whatsapp: "[^"]*"', f'whatsapp: "{re.sub(chr(92)+"D","",a.whatsapp)}"')
if a.formulario: sub('js/config.js', r'formEndpoint: "[^"]*"', f'formEndpoint: "{a.formulario}"')
print('Listo. Revisa con: grep -rn "USUARIO.github.io\\|/REPO/" .')
