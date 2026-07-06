<?php
/**
 * Template Name: Front Page
 * Homepage for Wiskadelina
 */
get_header();
?>
  <main id="inicio">
    <section class="hero">
      <div class="hero-content">
        <p class="eyebrow">Consulta sin compromiso antes de comprar</p>
        <h1>Pantalla CarPlay para tu auto</h1>
        <p class="hero-copy">Conecta tu iPhone o Android y usa mapas, musica, llamadas y mensajes de forma mas comoda y segura mientras conduces.</p>
        <div class="hero-actions">
          <a class="button primary" href="#consulta">Consultar disponibilidad</a>
          <a class="button secondary" href="#funciones">Ver funciones</a>
        </div>
        <div class="trust-row" aria-label="Puntos de confianza">
          <span>iPhone y Android</span>
          <span>Atencion personalizada</span>
          <span>Envio segun ciudad</span>
        </div>
      </div>

      <div class="hero-media" aria-label="Pantalla CarPlay instalada en auto">
        <div class="car-scene">
          <div class="hero-carousel" aria-label="Galeria de producto" role="region" aria-roledescription="carrusel">
            <div class="carousel-track" id="heroCarousel">
              <img class="carousel-slide active" src="<?php echo esc_url( get_theme_file_uri( 'images/cp1.jpg' ) ); ?>" alt="Pantalla CarPlay - vista 1" width="800" height="800" fetchpriority="high">
              <img class="carousel-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/cp2.jpg' ) ); ?>" alt="Pantalla CarPlay - vista 2" width="800" height="800" loading="lazy">
              <img class="carousel-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/cp3.jpg' ) ); ?>" alt="Pantalla CarPlay - vista 3" width="800" height="800" loading="lazy">
              <img class="carousel-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/cp4.jpg' ) ); ?>" alt="Pantalla CarPlay - vista 4" width="800" height="800" loading="lazy">
              <img class="carousel-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/cp5.jpg' ) ); ?>" alt="Pantalla CarPlay - vista 5" width="800" height="800" loading="lazy">
              <img class="carousel-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/cp6.jpg' ) ); ?>" alt="Pantalla CarPlay - vista 6" width="800" height="800" loading="lazy">
            </div>
            <div class="carousel-dots" id="carouselDots" aria-label="Navegacion del carrusel"></div>
          </div>
          <div class="media-badge">
            <strong data-price-usd="49" data-price-label="desde">Desde $49 USD</strong>
            <span>Dos tamanos disponibles. Consulta sin compromiso.</span>
          </div>
        </div>
      </div>
    </section>

    <section class="logo-strip" aria-label="Resumen de funciones">
      <span>CarPlay</span>
      <span>Android Auto</span>
      <span>GPS</span>
      <span>Bluetooth</span>
      <span>Camara opcional</span>
    </section>

    <section class="section" id="beneficios">
      <div class="section-heading">
        <p class="kicker">Beneficios</p>
        <h2>Haz que tu auto se sienta mas moderno</h2>
        <p>Un sitio de consulta directa: el usuario entiende el producto, deja sus datos y recibe respuesta personalizada sin pagar en linea.</p>
      </div>

      <div class="benefit-grid">
        <article class="card">
          <span class="card-icon">01</span>
          <h3>Navegacion mas comoda</h3>
          <p>Usa mapas en una pantalla mas grande sin depender del celular en la mano.</p>
        </article>
        <article class="card">
          <span class="card-icon">02</span>
          <h3>Llamadas y musica</h3>
          <p>Controla audio, llamadas y aplicaciones compatibles desde una interfaz clara.</p>
        </article>
        <article class="card">
          <span class="card-icon">03</span>
          <h3>Consulta antes de decidir</h3>
          <p>Un asesor confirma disponibilidad, envio y detalles del producto sin compromiso.</p>
        </article>
      </div>
    </section>

    <section class="feature-section" id="funciones">
      <div class="feature-copy">
        <p class="kicker">Funciones</p>
        <h2>Todo lo importante en una sola pantalla</h2>
        <p>Disenada para conductores que quieren una experiencia mas practica sin convertir la pagina en una tienda con pago online.</p>
      </div>
      <div class="feature-grid">
        <article>
          <h3>CarPlay</h3>
          <p>Accede a mapas, musica y llamadas desde tu iPhone.</p>
        </article>
        <article>
          <h3>Android Auto</h3>
          <p>Compatible con usuarios Android segun version y configuracion.</p>
        </article>
        <article>
          <h3>GPS y mapas</h3>
          <p>Visualiza rutas con mejor comodidad durante el manejo.</p>
        </article>
        <article>
          <h3>Bluetooth</h3>
          <p>Escucha musica y atiende llamadas con menos distracciones.</p>
        </article>
        <article>
          <h3>Pantalla tactil HD</h3>
          <p>Interfaz moderna, clara y facil de usar.</p>
        </article>
        <article>
          <h3>Camara opcional</h3>
          <p>Consulta disponibilidad de camara de reversa segun producto.</p>
        </article>
      </div>
    </section>

    <section class="split-section">
      <div class="device-shot">
        <video class="product-detail-video" controls preload="metadata" poster="<?php echo esc_url( get_theme_file_uri( 'images/a.jpg' ) ); ?>"">
          <source src="<?php echo esc_url( get_theme_file_uri( 'images/2026-1.mp4' ) ); ?>" type="video/mp4">
          Tu navegador no soporta video HTML5.
        </video>
      </div>
      <div class="split-copy">
        <p class="kicker">Uso diario</p>
        <h2>Mas comodidad para manejar, viajar y estacionar</h2>
        <p>Ideal para usuarios que quieren actualizar su auto con una pantalla moderna para mapas, musica, llamadas y funciones compatibles.</p>
        <ul class="clean-list">
          <li>Experiencia visual mas clara.</li>
          <li>Consulta de precio sin compromiso.</li>
          <li>Informacion de envio segun ciudad.</li>
        </ul>
      </div>
    </section>

    <section class="gallery-section">
      <div class="section-heading">
        <p class="kicker">Producto</p>
        <h2>Imagenes reales para revisar funciones y accesorios</h2>
        <p>El contenido visual ayuda a que la pagina se perciba como un sitio real, sin convertirla en una tienda pesada.</p>
      </div>

      <div class="gallery-carousel" aria-label="Galeria de producto" role="region" aria-roledescription="carrusel">
        <button class="carousel-arrow carousel-prev" aria-label="Anterior" id="galleryPrev">&#10094;</button>
        <div class="gallery-viewport">
          <div class="gallery-carousel-track" id="galleryTrack">
            <img class="gallery-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/1.webp' ) ); ?>" alt="Producto CarPlay - imagen 1" width="800" height="800" loading="lazy">
            <img class="gallery-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/2.webp' ) ); ?>" alt="Producto CarPlay - imagen 2" width="800" height="800" loading="lazy">
            <img class="gallery-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/3.webp' ) ); ?>" alt="Producto CarPlay - imagen 3" width="800" height="800" loading="lazy">
            <img class="gallery-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/4.webp' ) ); ?>" alt="Producto CarPlay - imagen 4" width="800" height="800" loading="lazy">
            <img class="gallery-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/5.webp' ) ); ?>" alt="Producto CarPlay - imagen 5" width="800" height="800" loading="lazy">
            <img class="gallery-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/8.webp' ) ); ?>" alt="Producto CarPlay - imagen 6" width="800" height="800" loading="lazy">
            <img class="gallery-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/9.webp' ) ); ?>" alt="Producto CarPlay - imagen 7" width="800" height="800" loading="lazy">
            <img class="gallery-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/10.webp' ) ); ?>" alt="Producto CarPlay - imagen 8" width="800" height="800" loading="lazy">
            <img class="gallery-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/11.webp' ) ); ?>" alt="Producto CarPlay - imagen 9" width="800" height="800" loading="lazy">
            <img class="gallery-slide" src="<?php echo esc_url( get_theme_file_uri( 'images/12.webp' ) ); ?>" alt="Producto CarPlay - imagen 10" width="800" height="800" loading="lazy">
          </div>
        </div>
        <button class="carousel-arrow carousel-next" aria-label="Siguiente" id="galleryNext">&#10095;</button>
        <div class="carousel-dots gallery-dots" id="galleryDots" aria-label="Navegacion del carrusel"></div>
      </div>
    </section>

    <section class="section pricing-section" id="precios">
      <div class="section-heading">
        <p class="kicker">Precios</p>
        <h2>Elige el modelo ideal para tu auto</h2>
        <p>Dos tamanos disponibles. Consulta sin compromiso y recibe asesoria personalizada antes de comprar.</p>
      </div>

      <div class="pricing-grid">
        <article class="pricing-card">
          <div class="pricing-img">
            <img src="<?php echo esc_url( get_theme_file_uri( 'images/cp6.jpg' ) ); ?>" alt="Pantalla CarPlay 7 pulgadas con visera" width="800" height="600" loading="lazy">
          </div>
          <div class="pricing-header">
            <h3>7" Gran Visera</h3>
            <p class="pricing-desc">Pantalla compacta con parasol integrado, ideal para autos pequenos y medianos.</p>
          </div>
          <div class="pricing-price">
            <span class="price-original" data-price-original-usd="79">$79</span>
            <strong data-price-usd="49">$49</strong>
            <span class="price-currency">USD</span>
          </div>
          <ul class="clean-list pricing-features">
            <li>Pantalla tactil HD 7 pulgadas</li>
            <li>CarPlay + Android Auto</li>
            <li>Parasol antirreflejo</li>
            <li>Bluetooth y GPS</li>
            <li>Instalacion sencilla</li>
          </ul>
          <a class="button primary" href="#consulta" data-model="7-gran-visera">Consultar este modelo</a>
        </article>

        <article class="pricing-card pricing-featured">
          <span class="pricing-badge">Mas vendido</span>
          <div class="pricing-img">
            <img src="<?php echo esc_url( get_theme_file_uri( 'images/xs1.jpg' ) ); ?>" alt="Pantalla CarPlay 10.26 pulgadas HD" width="800" height="600" loading="lazy">
          </div>
          <div class="pricing-header">
            <h3>10.26" HD</h3>
            <p class="pricing-desc">Pantalla grande para una experiencia visual superior, compatible con todo tipo de autos.</p>
          </div>
          <div class="pricing-price">
            <span class="price-original" data-price-original-usd="119">$119</span>
            <strong data-price-usd="79">$79</strong>
            <span class="price-currency">USD</span>
          </div>
          <ul class="clean-list pricing-features">
            <li>Pantalla tactil HD 10.26 pulgadas</li>
            <li>CarPlay + Android Auto</li>
            <li>Mirror Link incluido</li>
            <li>Bluetooth y GPS</li>
            <li>Camara de reversa opcional</li>
          </ul>
          <a class="button primary" href="#consulta" data-model="10-26-hd">Consultar este modelo</a>
        </article>
      </div>
    </section>

    <section class="lead-section" id="consulta">
      <div class="lead-copy">
        <p class="kicker">Consulta</p>
        <h2>Recibe precio y disponibilidad sin compromiso</h2>
        <p>Completa tus datos y un asesor te contactara para confirmar disponibilidad, envio y detalles del producto.</p>
        <div class="notice">
          <strong>Sin pago directo en la pagina.</strong>
          <span>Este sitio solo recibe consultas. La atencion continua por telefono o email.</span>
        </div>
      </div>

      <form class="lead-form" id="leadForm" novalidate>
        <div class="form-grid">
          <label>
            Modelo <span>*</span>
            <select name="model" required>
              <option value="">Selecciona un modelo</option>
              <option value="7-gran-visera">7" Gran Visera</option>
              <option value="10-26-hd">10.26" HD</option>
            </select>
          </label>
          <label>
            Nombre <span>*</span>
            <input name="name" type="text" autocomplete="name" minlength="2" required placeholder="Nombre completo">
          </label>
          <label>
            Telefono <span>*</span>
            <input name="whatsapp" type="tel" autocomplete="tel" required placeholder="+52 55 1234 5678">
          </label>
          <label>
            Pais <span>*</span>
            <select name="country" required>
              <option value="">Selecciona tu pais</option>
              <option>Mexico</option>
              <option>Colombia</option>
              <option>Peru</option>
              <option>Ecuador</option>
              <option>Chile</option>
              <option>Guatemala</option>
              <option>Costa Rica</option>
              <option>Panama</option>
              <option>Otro</option>
            </select>
          </label>
          <label>
            Ciudad <span>*</span>
            <input name="city" type="text" autocomplete="address-level2" required placeholder="Ciudad">
          </label>
          <label class="full">
            Direccion o zona <span>*</span>
            <input name="address" type="text" autocomplete="street-address" required placeholder="Direccion, barrio o zona">
          </label>

          <p class="optional-note full">Si conoces los datos de tu auto, puedes agregarlos para recibir una recomendacion mas precisa.</p>

          <label>
            Marca del auto
            <input name="carBrand" type="text" placeholder="Opcional">
          </label>
          <label>
            Modelo del auto
            <input name="carModel" type="text" placeholder="Opcional">
          </label>
          <label>
            Ano del auto
            <input name="carYear" type="number" min="1990" max="2026" placeholder="Opcional">
          </label>
          <label>
            Mensaje adicional
            <input name="message" type="text" placeholder="Opcional">
          </label>
        </div>
        <button class="form-submit" type="submit">Enviar consulta</button>
        <p class="form-status" role="status" aria-live="polite"></p>
      </form>
    </section>

    <section class="section trust-section">
      <div class="section-heading compact">
        <p class="kicker">Confianza</p>
        <h2>Asesoria antes de comprar</h2>
        <p>No necesitas pagar en linea. Primero recibes informacion y confirmas detalles con un asesor.</p>
      </div>
      <div class="trust-grid">
        <span>Atencion personalizada</span>
        <span>Soporte en espanol</span>
        <span>Consulta de disponibilidad</span>
        <span>Informacion de envio</span>
        <span>Garantia segun disponibilidad</span>
        <span>Sin carrito ni pago online</span>
      </div>
    </section>

    <section class="faq-section" id="faq">
      <div class="section-heading">
        <p class="kicker">FAQ</p>
        <h2>Preguntas frecuentes</h2>
        <p>Respuestas claras para reducir dudas antes de dejar los datos de contacto.</p>
      </div>
      <div class="faq-list">
        <details open>
          <summary>Funciona con iPhone y Android?</summary>
          <p>Si, segun la version del producto puede funcionar con CarPlay y Android Auto.</p>
        </details>
        <details>
          <summary>Es compatible con cualquier auto?</summary>
          <p>La compatibilidad puede variar. Puedes consultar sin compromiso antes de comprar.</p>
        </details>
        <details>
          <summary>Necesito cambiar la radio original?</summary>
          <p>Depende del modelo del auto y del tipo de instalacion. Un asesor puede orientarte.</p>
        </details>
        <details>
          <summary>Incluye camara de reversa?</summary>
          <p>Puede estar disponible como opcion segun el producto y la configuracion.</p>
        </details>
        <details>
          <summary>Como se confirma el precio?</summary>
          <p>Dejanos tus datos y recibiras informacion sin compromiso.</p>
        </details>
        <details>
          <summary>Como se instala?</summary>
          <p>La instalacion puede variar segun el modelo del auto. Un asesor puede darte informacion y recomendaciones.</p>
        </details>
        <details>
          <summary>Tiene garantia?</summary>
          <p>Las condiciones de garantia pueden variar segun producto y proveedor. Consulta los detalles antes de comprar.</p>
        </details>
      </div>
    </section>


<?php get_footer(); ?>
