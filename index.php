<?php
$pageTitle = "KORVA | Ve más allá";
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="KORVA: prendas, calzado y accesorios deportivos. Ve más allá.">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="announcement">KORVA · EQUIPA TU SIGUIENTE META <span>ENVÍOS LOCALES EN ZONAS DISPONIBLES</span></div>
  <header class="header">
    <a class="brand" href="index.php" aria-label="KORVA inicio"><img class="brand-logo" src="logo.jpeg" style="width: 230px; height: 80px; object-fit: contain;" alt="KORVA — Ve más allá"></a>
    <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú">☰</button>
    <nav class="nav" id="mainNav">
      <a href="index.php">INICIO</a><a href="catalogo.php">CATÁLOGO</a><a href="#colecciones">COLECCIONES</a><a href="#nosotros">NOSOTROS</a>
    </nav>
    <div class="header-actions">
      <a class="whatsapp-link" href="https://wa.me/525564275512" target="_blank" rel="noopener" aria-label="Contactar por WhatsApp">WHATSAPP ↗</a>
      <button class="icon-button" id="searchToggle" aria-label="Buscar">⌕</button>
      <button class="cart-button" id="cartOpen">BOLSA <span id="cartCount">0</span></button>
    </div>
  </header>

  <main>
    <section class="hero" id="inicio">
      <div class="hero-bg"></div>
      <div class="hero-content">
        <p class="eyebrow"><i></i> RENDIMIENTO · ESTILO · ACTITUD</p>
        <h1>NO HAY LÍMITES.<br><em>SOLO SIGUIENTES</em><br>METAS.</h1>
        <p class="hero-copy">El movimiento no se detiene. Encuentra prendas, calzado y accesorios diseñados para acompañar tu ritmo.</p>
        <a class="button button-gold" href="#tienda">DESCUBRE LA COLECCIÓN <span>↗</span></a>
        <div class="hero-foot"><span>01 / 04</span><span class="hero-line"></span><span>VE MÁS ALLÁ</span></div>
      </div>
      <div class="hero-side">KORVA ATHLETIC / EST. 2026</div>
    </section>

    <section class="ticker"><div>MOVE WITH PURPOSE <b>✳</b> OWN YOUR PACE <b>✳</b> GO BEYOND <b>✳</b> MOVE WITH PURPOSE <b>✳</b> OWN YOUR PACE <b>✳</b></div></section>

    <section class="section shop-section" id="tienda">
      <div class="section-heading">
        <div><p class="eyebrow">SELECCIÓN KORVA</p><h2>ENTRENA A TU <em>MANERA.</em></h2></div>
        <p>Prendas y accesorios para moverte con confianza dentro y fuera del entrenamiento.</p>
      </div>
      <div class="shop-toolbar">
        <div class="filters" id="filters">
          <button class="filter active" data-filter="todos">TODOS</button>
          <button class="filter" data-filter="ropa">ROPA</button>
          <button class="filter" data-filter="calzado">CALZADO</button>
          <button class="filter" data-filter="accesorios">ACCESORIOS</button>
        </div>
        <label class="sort-label">ORDENAR
          <select id="sortSelect"><option value="featured">Destacados</option><option value="low">Menor precio</option><option value="high">Mayor precio</option></select>
        </label>
      </div>
      <div class="product-grid" id="productGrid"></div>
      <div class="center"><button class="button button-outline" id="showAll">EXPLORAR PRODUCTOS <span>↗</span></button></div>
    </section>

    <section class="collection" id="colecciones">
      <div class="collection-image collection-one"><span>01 / TRAINING</span><div><p>COLECCIÓN</p><h2>ENTRENA<br><em>SIN EXCUSAS.</em></h2><a href="#tienda">EXPLORAR ROPA ↗</a></div></div>
      <div class="collection-image collection-two"><span>02 / EVERYDAY</span><div><p>COLECCIÓN</p><h2>EL ESTILO<br><em>NO DESCANSA.</em></h2><a href="#tienda">VER ACCESORIOS ↗</a></div></div>
    </section>

    <section class="values" id="nosotros">
      <p class="eyebrow">LA FILOSOFÍA KORVA</p><h2>EL SIGUIENTE NIVEL<br>EMPIEZA <em>CONTIGO.</em></h2>
      <p class="values-copy">Creamos una propuesta deportiva que combina calidad, comodidad y estilo. Creemos que cada persona tiene su propio ritmo y que siempre existe una nueva meta por alcanzar.</p><div class="about-location"><strong>BODEGA KORVA</strong><p>Josefa Ortiz de Domínguez, MZ 27 LT 9, Los Héroes Ixtapaluca, Estado de México.</p><small>Importante: esta dirección es únicamente nuestra bodega; no contamos con atención al público en ese domicilio.</small><p>WhatsApp y contacto: <a href="https://wa.me/525564275512" target="_blank" rel="noopener">55 6427 5512</a></p></div>
      <div class="value-grid">
        <article><b>01</b><h3>KINETIC</h3><p>Movimiento que impulsa cada paso.</p></article>
        <article><b>02</b><h3>ORIGINALIDAD</h3><p>Expresa tu estilo sin perder tu esencia.</p></article>
        <article><b>03</b><h3>RENDIMIENTO</h3><p>Comodidad y funcionalidad para tu actividad.</p></article>
        <article><b>04</b><h3>VERSATILIDAD</h3><p>Opciones para distintos momentos y metas.</p></article>
        <article><b>05</b><h3>ACTITUD</h3><p>La determinación de ir más allá.</p></article>
      </div>
    </section>

    <section class="newsletter">
      <div><p class="eyebrow">MANTENTE EN MOVIMIENTO</p><h2>LAS PRÓXIMAS METAS<br><em>SE CONSTRUYEN HOY.</em></h2></div>
      <a class="button button-gold" href="#tienda">DESCUBRE KORVA ↗</a>
    </section>
  </main>

  <footer class="footer">
    <div class="footer-main">
      <a class="brand footer-brand" href="index.php"><img class="brand-logo footer-logo" src="logo.jpeg" alt="KORVA — Ve más allá"></a>
      <p>Calidad, comodidad y estilo para acompañar tu movimiento.</p>
      <div class="footer-links"><a href="catalogo.php">Catálogo</a><a href="#nosotros">Nosotros</a><a href="https://wa.me/525564275512" target="_blank" rel="noopener">WhatsApp</a></div>
      <div class="footer-address"><strong>BODEGA KORVA</strong><br>Josefa Ortiz de Domínguez, MZ 27 LT 9,<br>Los Héroes Ixtapaluca, Estado de México.<br><small>Esta dirección corresponde únicamente a nuestra bodega; no es tienda abierta al público.</small><br>Contacto: <a href="tel:+525564275512">55 6427 5512</a></div>
    </div>
    <div class="footer-bottom"><span>© 2026 KORVA. TODOS LOS DERECHOS RESERVADOS.</span><span>HECHO PARA IR MÁS ALLÁ.</span></div>
  </footer>

  <div class="overlay" id="overlay"></div>
  <aside class="cart-drawer" id="cartDrawer" aria-label="Bolsa de compra">
    <div class="drawer-head"><div><p class="eyebrow">TU SELECCIÓN</p><h2>MI BOLSA <span id="drawerCount">(0)</span></h2></div><button class="close-button" id="cartClose">×</button></div>
    <div class="cart-items" id="cartItems"><p class="empty-cart">Tu bolsa está esperando una nueva meta.</p></div>
    <div class="cart-bottom"><div class="subtotal"><span>SUBTOTAL</span><strong id="cartSubtotal">$0.00</strong></div><p class="fine-print">El envío se calcula al confirmar tu pedido.</p><button class="button button-gold full" id="checkoutOpen">CONTINUAR COMPRA ↗</button></div>
  </aside>

  <div class="modal" id="checkoutModal" aria-hidden="true">
    <div class="modal-card">
      <button class="close-button modal-close" id="checkoutClose">×</button>
      <p class="eyebrow">CASI ES TUYO</p><h2>FINALIZA TU <em>PEDIDO.</em></h2>
      <form id="checkoutForm">
        <div class="form-grid"><label>Nombre completo<input name="customer_name" required autocomplete="name"></label><label>Teléfono<input name="phone" required inputmode="tel"></label></div>
        <label>Correo electrónico<input type="email" name="email" required autocomplete="email"></label>
        <label>Zona de entrega / dirección<textarea name="address" rows="2" required placeholder="Colonia, calle y referencias"></textarea></label>
        <label>Método de pago<select name="payment_method" required><option value="">Selecciona una opción</option><option value="transferencia">Transferencia bancaria (por confirmar)</option><option value="contra_entrega">Efectivo contra entrega (sujeto a cobertura)</option><option value="mercado_pago">Mercado Pago (integración pendiente)</option><option value="tarjeta">Tarjeta (integración pendiente)</option></select></label>
        <p class="notice">La tarjeta y Mercado Pago todavía no procesan cobros en esta versión. La transferencia requiere validación manual. Confirmaremos cobertura y disponibilidad antes de aceptar el pedido.</p>
        <div class="checkout-total"><span>TOTAL DE PRODUCTOS</span><strong id="checkoutTotal">$0.00</strong></div>
        <button class="button button-gold full" type="submit">ENVIAR PEDIDO ↗</button>
        <p class="form-message" id="formMessage" role="status"></p>
      </form>
    </div>
  </div>

  <div class="toast" id="toast"></div>
  <script src="assets/js/catalog-data.js?v=20261207c"></script>
  <script src="assets/js/app.js?v=20261207c"></script>
</body>
</html>
