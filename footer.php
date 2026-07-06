  <footer class="site-footer">
    <div>
      <?php if ( is_front_page() ) : ?>
      <a class="brand footer-brand" href="#inicio">
      <?php else : ?>
      <a class="brand footer-brand" href="<?php echo esc_url( home_url() ); ?>">
      <?php endif; ?>
        <img src="<?php echo esc_url( get_theme_file_uri( 'images/logo.png' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="32">
      </a>
      <p><?php bloginfo( 'description' ); ?></p>
    </div>
    <div class="footer-links">
      <a href="<?php echo esc_url( home_url( '/politica-de-privacidad' ) ); ?>">Politica de privacidad</a>
      <a href="<?php echo esc_url( home_url( '/terminos-y-condiciones' ) ); ?>">Terminos y condiciones</a>
      <a href="<?php echo esc_url( home_url( '/envios' ) ); ?>">Envios</a>
      <a href="<?php echo esc_url( home_url( '/garantia' ) ); ?>">Garantia</a>
      <a href="<?php echo esc_url( home_url( '/contacto' ) ); ?>">Contacto</a>
    </div>
  </footer>

  <?php if ( is_front_page() ) : ?>
  <a class="mobile-sticky-cta" href="#consulta">Solicitar informacion</a>
  <?php else : ?>
  <a class="mobile-sticky-cta" href="<?php echo esc_url( home_url( '#consulta' ) ); ?>">Solicitar informacion</a>
  <?php endif; ?>

  <!-- Google Translate -->
  <script>
  function googleTranslateInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'es',
      includedLanguages: 'es,en,pt',
      layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
      autoDisplay: false
    }, 'googleTranslate');
  }
  </script>
  <script src="https://translate.google.com/translate_a/element.js?cb=googleTranslateInit" async></script>

  <?php wp_footer(); ?>
</body>
</html>
