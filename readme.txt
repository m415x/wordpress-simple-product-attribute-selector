=== Codigo8 - Selector de atributos en productos simples de WooCommerce ===
Contributors: codigo8
Donate link: https://codigo8.com
Tags: woocommerce, productos simples, atributos, variaciones, sabores
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Agrega un selector dinámico de atributos visibles (ej: Sabores) a productos simples de WooCommerce, manteniendo un único precio.

== Descripción ==

Este plugin desarrollado por **Codigo8** permite que los productos simples en WooCommerce tengan un selector desplegable con los atributos que se hayan marcado como visibles (por ejemplo: Sabores, Tamaños, Colores).

Ideal para negocios donde el precio es único pero el cliente necesita elegir una variante sin que esto implique crear variaciones complejas.

**Características:**
* Compatible con WooCommerce productos simples.
* Genera automáticamente un campo select por cada atributo visible configurado en el producto.
* Los valores seleccionados se muestran en el carrito, checkout y en el pedido en el admin.
* Mantiene el precio único del producto.
* Código ligero, sin dependencias externas.

== Instalación ==

1. Descargá el plugin en formato .zip o copiá la carpeta `codigo8-simple-atributos` en `/wp-content/plugins/`.
2. Activá el plugin desde **Plugins → Plugins instalados** en tu panel de administración de WordPress.
3. Editá un producto simple y asegurate de agregar atributos y marcarlos como **visibles en la página del producto**.
4. Al visitar la página del producto, verás el desplegable de selección de atributos.

== Preguntas frecuentes ==

= ¿Funciona con productos variables? =
No, este plugin está pensado exclusivamente para productos simples. Los productos variables ya tienen su propio sistema de variaciones.

= ¿Puedo usar más de un atributo visible? =
Sí. Si tu producto simple tiene más de un atributo visible (ej: Sabor y Tamaño), el plugin generará un selector para cada uno.

= ¿Esto cambia el precio del producto según el atributo elegido? =
No. El plugin mantiene un único precio para el producto, sin importar la opción seleccionada.

== Changelog ==

= 1.0.0 =
* Versión inicial.
* Soporte para múltiples atributos visibles.
* Muestra la selección en carrito, checkout y pedidos en el admin.

== Créditos ==
Desarrollado por **Código8** – Agencia de Desarrollo Web en Argentina.  
Visitanos en [https://codigo8.com](https://codigo8.com)
