# Camisas Bordadas de Huejutla

Proyecto de tienda en línea desarrollado en PHP, MySQL, CSS y JavaScript.

## Contenido

- Páginas y módulos PHP de la tienda.
- Panel de administración (`admin/`).
- Estilos y JavaScript (`assets/`).
- Imágenes del catálogo (`assets/img/`).
- Configuración de ejemplo (`includes/config.local.php.ejemplo`).

## Requisitos para ejecutar

- PHP 8 o compatible con las funciones utilizadas por el proyecto.
- MySQL o MariaDB.
- Servidor web Apache con `mod_rewrite` y soporte para `.htaccess`.
- Extensiones PHP necesarias para la instalación: PDO MySQL y cURL (esta última se usa para Mercado Pago).

## Configuración local

1. Copia el proyecto a la carpeta pública de tu servidor local (por ejemplo, `htdocs` de XAMPP).
2. Crea la base de datos MySQL que utilizará la tienda.
3. Revisa `includes/config.php`. Por defecto contiene valores de ejemplo para XAMPP (`localhost`, usuario `root` y contraseña vacía).
4. Si necesitas otros datos, copia `includes/config.local.php.ejemplo` como `includes/config.local.php` y coloca ahí tus credenciales reales. **No subas `config.local.php` a GitHub.**
5. Abre el proyecto desde tu servidor web local.

## Base de datos pendiente

El ZIP original no contiene un respaldo `.sql` ni un archivo de migraciones. Para instalar la tienda en otro servidor necesitas exportar desde phpMyAdmin la base de datos que usa actualmente el sitio e importar ese respaldo en el nuevo servidor. No se incluyeron datos de acceso ni se inventó una estructura SQL.

Antes de publicar un respaldo, revisa y elimina datos personales de clientes, pedidos reales y cualquier información privada que no deba compartirse en el repositorio.

## Publicar en GitHub

1. Crea un repositorio nuevo en GitHub.
2. Descomprime este ZIP.
3. Sube el contenido de la carpeta al repositorio (los archivos del proyecto deben quedar en la raíz, no dentro de otra carpeta ZIP).
4. Confirma los cambios con un mensaje como `Preparar tienda para GitHub`.

GitHub puede almacenar el código PHP, pero **GitHub Pages no ejecuta PHP ni proporciona MySQL**. Este repositorio sirve para guardar y versionar el proyecto. Para que la tienda funcione en Internet, despliega los archivos en un hosting compatible con PHP y MySQL (por ejemplo, tu hosting actual) y configura allí la base de datos y `includes/config.local.php`.

## Nota sobre credenciales

El archivo `includes/config.local.php.ejemplo` contiene únicamente valores de muestra. Completa las credenciales reales únicamente en el servidor y mantén ese archivo local fuera de Git.
