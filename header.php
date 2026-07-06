<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>

  <!-- Favicon -->
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( get_theme_file_uri( 'images/favicon.png' ) ); ?>">
  <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_theme_file_uri( 'images/favicon.svg' ) ); ?>">

  <!-- Open Graph -->
  <meta property="og:title" content="<?php wp_title( '|', true, 'right' ); ?><?php bloginfo( 'name' ); ?>">
  <meta property="og:description" content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="<?php echo esc_url( get_theme_file_uri( 'images/a.jpg' ) ); ?>">

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php wp_title( '|', true, 'right' ); ?><?php bloginfo( 'name' ); ?>">
  <meta name="twitter:description" content="<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>">
  <meta name="twitter:image" content="<?php echo esc_url( get_theme_file_uri( 'images/a.jpg' ) ); ?>">

  <!-- Canonical + hreflang -->
  <link rel="canonical" href="<?php echo esc_url( get_permalink() ); ?>">
  <link rel="alternate" hreflang="es" href="<?php echo esc_url( get_permalink() ); ?>">
  <link rel="alternate" hreflang="x-default" href="<?php echo esc_url( get_permalink() ); ?>">

  <?php if ( is_front_page() ) : ?>
  <!-- JSON-LD: Organization -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "<?php bloginfo( 'name' ); ?>",
    "url": "<?php echo esc_url( home_url() ); ?>",
    "description": "<?php echo esc_attr( get_bloginfo( 'description' ) ); ?>",
    "contactPoint": {
      "@type": "ContactPoint",
      "contactType": "sales",
      "availableLanguage": ["Spanish"]
    }
  }
  </script>
  <!-- JSON-LD: FAQPage -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
      { "@type": "Question", "name": "Funciona con iPhone y Android?", "acceptedAnswer": { "@type": "Answer", "text": "Si, segun la version del producto puede funcionar con CarPlay y Android Auto." } },
      { "@type": "Question", "name": "Es compatible con cualquier auto?", "acceptedAnswer": { "@type": "Answer", "text": "La compatibilidad puede variar. Puedes consultar sin compromiso antes de comprar." } },
      { "@type": "Question", "name": "Incluye camara de reversa?", "acceptedAnswer": { "@type": "Answer", "text": "Puede estar disponible como opcion segun el producto y la configuracion." } },
      { "@type": "Question", "name": "Como se confirma el precio?", "acceptedAnswer": { "@type": "Answer", "text": "Dejanos tus datos y recibiras informacion sin compromiso." } },
      { "@type": "Question", "name": "Como se instala?", "acceptedAnswer": { "@type": "Answer", "text": "La instalacion puede variar segun el modelo del auto. Un asesor puede darte informacion y recomendaciones." } },
      { "@type": "Question", "name": "Tiene garantia?", "acceptedAnswer": { "@type": "Answer", "text": "Las condiciones de garantia pueden variar segun producto y proveedor. Consulta los detalles antes de comprar." } }
    ]
  }
  </script>
  <!-- JSON-LD: Product ItemList -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "ItemList",
    "itemListElement": [
      {
        "@type": "Product",
        "position": 1,
        "name": "Pantalla CarPlay 7 pulgadas Gran Visera",
        "description": "Pantalla compacta con parasol integrado, ideal para autos pequeños y medianos. CarPlay, Android Auto, Bluetooth y GPS.",
        "image": "<?php echo esc_url( get_theme_file_uri( 'images/cp6.jpg' ) ); ?>",
        "offers": { "@type": "Offer", "price": "49", "priceCurrency": "USD", "availability": "https://schema.org/InStock", "priceValidUntil": "2026-12-31" }
      },
      {
        "@type": "Product",
        "position": 2,
        "name": "Pantalla CarPlay 10.26 pulgadas HD",
        "description": "Pantalla grande para una experiencia visual superior. CarPlay, Android Auto, Mirror Link, Bluetooth y GPS.",
        "image": "<?php echo esc_url( get_theme_file_uri( 'images/xs1.jpg' ) ); ?>",
        "offers": { "@type": "Offer", "price": "79", "priceCurrency": "USD", "availability": "https://schema.org/InStock", "priceValidUntil": "2026-12-31" }
      }
    ]
  }
  </script>
  <?php endif; ?>
</head>
<body <?php body_class(); ?>>

  <header class="site-header">
    <?php if ( is_front_page() ) : ?>
    <a class="brand" href="#inicio" aria-label="<?php bloginfo( 'name' ); ?>">
    <?php else : ?>
    <a class="brand" href="<?php echo esc_url( home_url() ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
    <?php endif; ?>
      <img src="<?php echo esc_url( get_theme_file_uri( 'images/logo.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="40">
    </a>

    <nav class="desktop-nav" aria-label="Navegacion principal">
      <?php if ( is_front_page() ) : ?>
        <a href="#inicio">Inicio</a>
        <a href="#beneficios">Beneficios</a>
        <a href="#funciones">Funciones</a>
        <a href="#precios">Precios</a>
        <a href="#consulta">Consulta</a>
        <a href="#faq">FAQ</a>
      <?php else : ?>
        <a href="<?php echo esc_url( home_url() ); ?>">Inicio</a>
        <a href="<?php echo esc_url( home_url( '#precios' ) ); ?>">Precios</a>
        <a href="<?php echo esc_url( home_url( '#consulta' ) ); ?>">Consulta</a>
      <?php endif; ?>
      <a href="<?php echo esc_url( home_url( '/sobre-nosotros' ) ); ?>">Sobre nosotros</a>
      <a href="<?php echo esc_url( home_url( '/contacto' ) ); ?>">Contacto</a>
    </nav>

    <div class="header-translate" id="googleTranslate"></div>

    <?php if ( is_front_page() ) : ?>
    <a class="header-cta" href="#consulta">Consultar</a>
    <?php else : ?>
    <a class="header-cta" href="<?php echo esc_url( home_url( '#consulta' ) ); ?>">Consultar</a>
    <?php endif; ?>

    <button class="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false">
      <span></span><span></span><span></span>
    </button>
  </header>

  <nav class="mobile-nav" aria-label="Navegacion movil">
    <?php if ( is_front_page() ) : ?>
      <a href="#inicio">Inicio</a>
      <a href="#beneficios">Beneficios</a>
      <a href="#funciones">Funciones</a>
      <a href="#precios">Precios</a>
      <a href="#consulta">Consulta</a>
      <a href="#faq">FAQ</a>
    <?php else : ?>
      <a href="<?php echo esc_url( home_url() ); ?>">Inicio</a>
      <a href="<?php echo esc_url( home_url( '#precios' ) ); ?>">Precios</a>
      <a href="<?php echo esc_url( home_url( '#consulta' ) ); ?>">Consulta</a>
    <?php endif; ?>
    <a href="<?php echo esc_url( home_url( '/sobre-nosotros' ) ); ?>">Sobre nosotros</a>
    <a href="<?php echo esc_url( home_url( '/contacto' ) ); ?>">Contacto</a>
  </nav>
