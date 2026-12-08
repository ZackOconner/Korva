<?php
$categories = [
 'playeras'=>['Playeras y camisetas','Prendas ligeras para entrenar y vestir con estilo.'],
 'pants'=>['Pants','Comodidad y movimiento para tu día.'],
 'tenis'=>['Tenis','Calzado deportivo y urbano.'],
 'calcetas'=>['Calcetas','Detalles esenciales para completar tu equipo.'],
 'toallas'=>['Toallas','Accesorios prácticos para tus entrenamientos.'],
 'mochilas'=>['Mochilas','Lleva contigo lo que necesitas.'],
 'gorras'=>['Gorras','Accesorios para completar tu estilo.'],
 'termos'=>['Termos','Hidratación para acompañar tu ritmo.']
];
$selected = $_GET['categoria'] ?? '';
$title = $categories[$selected][0] ?? 'Catálogo completo';
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?> | KORVA</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="announcement">KORVA · EQUIPA TU SIGUIENTE META <span>ENVÍOS LOCALES EN ZONAS DISPONIBLES</span></div>
<header class="header">
  <a class="brand" href="index.php"><img class="brand-logo" src="logo.jpeg" style="width: 230px; height: 80px; object-fit: contain;" alt="KORVA — Ve más allá"></a>
  <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú">☰</button>
  <nav class="nav" id="mainNav">
    <a href="index.php">INICIO</a>
    <a href="catalogo.php" class="active">CATÁLOGO</a>
    <a href="index.php#colecciones">COLECCIONES</a>
    <a href="index.php#nosotros">NOSOTROS</a>
  </nav>
  <div class="header-actions">
    <a class="whatsapp-link" href="https://wa.me/525564275512" target="_blank" rel="noopener">WHATSAPP ↗</a>
    <button class="cart-button" id="cartOpen">BOLSA <span id="cartCount">0</span></button>
  </div>
</header>

<main class="catalog-page">
  <div class="catalog-intro">
    <p class="eyebrow">DESCUBRE KORVA</p>
    <h1><?= htmlspecialchars($title) ?></h1>
    <p>Encuentra tu siguiente básico. Cada categoría incluye tres productos de muestra que podrás personalizar con tus fotografías y datos reales.</p>
  </div>
  <div class="category-pills">
    <a href="catalogo.php" class="<?= $selected===''?'active':'' ?>">TODOS</a>
    <?php foreach($categories as $slug=>$data): ?>
      <a class="<?= $selected===$slug?'active':'' ?>" href="catalogo.php?categoria=<?= urlencode($slug) ?>"><?= htmlspecialchars($data[0]) ?></a>
    <?php endforeach; ?>
  </div>
  <div class="catalog-grid" id="catalogGrid"></div>
</main>

<footer class="footer">
  <div class="footer-main">
    <a class="brand footer-brand" href="index.php"><img class="brand-logo footer-logo" src="logo.jpeg" alt="KORVA — Ve más allá"></a>
    <p>Calidad, comodidad y estilo para acompañar tu movimiento.</p>
    <div class="footer-address">
      <strong>BODEGA KORVA</strong><br>
      Josefa Ortiz de Domínguez, MZ 27 LT 9,<br>
      Los Héroes Ixtapaluca, Estado de México.<br>
      <small>Únicamente bodega; no es tienda abierta al público.</small><br>
      Contacto: <a href="tel:+525564275512">55 6427 5512</a>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 KORVA. TODOS LOS DERECHOS RESERVADOS.</span>
    <span>HECHO PARA IR MÁS ALLÁ.</span>
  </div>
</footer>

<div class="overlay" id="overlay"></div>
<aside class="cart-drawer" id="cartDrawer">
  <div class="drawer-head">
    <div>
      <p class="eyebrow">TU SELECCIÓN</p>
      <h2>MI BOLSA <span id="drawerCount">(0)</span></h2>
    </div>
    <button class="close-button" id="cartClose">×</button>
  </div>
  <div class="cart-items" id="cartItems"><p class="empty-cart">Tu bolsa está esperando una nueva meta.</p></div>
  <div class="cart-bottom">
    <div class="subtotal"><span>SUBTOTAL</span><strong id="cartSubtotal">$0.00</strong></div>
    <p class="fine-print">El envío se calcula al confirmar tu pedido.</p>
    <button class="button button-gold full" id="checkoutOpen" type="button">CONTINUAR COMPRA ↗</button>
  </div>
</aside>

<div class="modal" id="checkoutModal" aria-hidden="true">
  <div class="modal-card">
    <button class="close-button modal-close" id="checkoutClose" type="button">×</button>
    <p class="eyebrow">CASI ES TUYO</p>
    <h2>FINALIZA TU <em>PEDIDO.</em></h2>
    <form id="checkoutForm">
      <div class="form-grid">
        <label>Nombre completo<input name="customer_name" required autocomplete="name"></label>
        <label>Teléfono<input name="phone" required inputmode="tel"></label>
      </div>
      <label>Correo electrónico<input type="email" name="email" required autocomplete="email"></label>
      <label>Zona de entrega / dirección<textarea name="address" rows="2" required placeholder="Colonia, calle y referencias"></textarea></label>
      <label>Método de pago
        <select name="payment_method" required>
          <option value="">Selecciona una opción</option>
          <option value="transferencia">Transferencia bancaria (por confirmar)</option>
          <option value="contra_entrega">Efectivo contra entrega (sujeto a cobertura)</option>
          <option value="mercado_pago">Mercado Pago (integración pendiente)</option>
          <option value="tarjeta">Tarjeta (integración pendiente)</option>
        </select>
      </label>
      <p class="notice">La tarjeta y Mercado Pago todavía no procesan cobros en esta versión. La transferencia requiere validación manual. Confirmaremos cobertura y disponibilidad antes de aceptar el pedido.</p>
      <div class="checkout-total"><span>TOTAL DE PRODUCTOS</span><strong id="checkoutTotal">$0.00</strong></div>
      <button class="button button-gold full" type="submit">CONFIRMAR PEDIDO ↗</button>
      <p class="form-message" id="formMessage" role="status"></p>
    </form>
  </div>
</div>

<div class="toast" id="toast"></div>
<script>window.KORVA_SELECTED_CATEGORY=<?= json_encode($selected) ?>;</script>
<script src="assets/js/catalog-data.js?v=20261207c"></script>
<script src="assets/js/catalog-page.js?v=20261207c"></script>
</body>
</html>
