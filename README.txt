KORVA — TIENDA WEB (VERSIÓN INICIAL)
====================================

TECNOLOGÍAS
- HTML: estructura de la tienda (dentro de index.php).
- CSS: diseño adaptable a computadora y celular.
- JavaScript: catálogo, filtros, bolsa de compra y formulario.
- PHP: recepción y registro de pedidos.
- MySQL: almacenamiento de pedidos.

REQUISITOS
1. Instala XAMPP para Windows: https://www.apachefriends.org/
2. En el panel de XAMPP inicia Apache y MySQL.
3. Copia la carpeta KORVA_Tienda dentro de:
   C:\xampp\htdocs\
4. Abre en tu navegador:
   http://localhost/KORVA_Tienda/

CONFIGURAR LA BASE DE DATOS
1. Abre: http://localhost/phpmyadmin
2. Selecciona la pestaña "Importar".
3. Elige el archivo database.sql de esta carpeta.
4. Pulsa "Importar".
5. La configuración inicial de MySQL está en config/database.php
   (usuario root y contraseña vacía, configuración habitual de XAMPP).

QUÉ FUNCIONA EN ESTA VERSIÓN
- Página de inicio con identidad visual KORVA.
- Catálogo de demostración con categorías y ordenamiento.
- Bolsa de compra guardada en el navegador.
- Formulario para enviar pedidos.
- Registro del pedido y sus productos en MySQL, al configurar la base de datos.

IMPORTANTE: QUÉ FALTA ANTES DE VENDER AL PÚBLICO
- Sustituir productos, fotos, precios y existencias de ejemplo por el catálogo real.
- Confirmar inventario propio y existencias del proveedor antes de aceptar pedidos.
- Definir costos, cobertura y tiempos de entrega locales.
- Crear inicio de sesión seguro y panel administrativo con roles.
- Integrar Mercado Pago y tarjetas mediante el proveedor oficial, con verificación de pagos.
- Configurar políticas de privacidad, cambios, devoluciones y términos.
- Añadir validaciones de seguridad, protección CSRF, límites de solicitudes y pruebas.
- Publicar con hosting, dominio y HTTPS.

Los métodos de tarjeta y Mercado Pago aparecen en el formulario, pero NO cobran todavía.
La transferencia requiere confirmación manual. El efectivo contra entrega está sujeto a cobertura.
Los productos y precios incluidos son datos de demostración, no ofertas reales.

No publiques esta versión como tienda lista para cobrar hasta completar las integraciones y pruebas.


ACTUALIZACIÓN DE CATÁLOGO KORVA
- Abre http://localhost/KORVA_Tienda/catalogo.php
- Categorías: Playeras y camisetas, Pants, Tenis, Calcetas, Toallas, Mochilas, Gorras y Termos.
- Cada categoría tiene cinco productos de muestra y cada ficha muestra tres vistas de ejemplo.
- Las imágenes actuales son fotografías de muestra cargadas desde Unsplash. Puedes reemplazar las URL en assets/js/catalog-data.js por rutas locales, por ejemplo assets/img/productos/playera-01.jpg.
- Logotipo oficial: logo.jpeg.
- WhatsApp: 55 6427 5512.
- Bodega: Josefa Ortiz de Domínguez, MZ 27 LT 9, Los Héroes Ixtapaluca, Estado de México. Es únicamente bodega, no tienda abierta al público.
IMPORTANTE: Los productos y precios son de demostración. Confirma inventario, precios, derechos de uso de fotografías y métodos de pago antes de vender.
