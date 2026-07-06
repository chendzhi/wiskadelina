<?php
/**
 * 404 template
 */
get_header();
?>

<main>
  <section class="page-hero">
    <p class="eyebrow">Error 404</p>
    <h1>Pagina no encontrada</h1>
    <p>La pagina que buscas no existe o fue movida.</p>
  </section>

  <section class="content-section" style="text-align:center;">
    <a class="button primary" href="<?php echo esc_url( home_url() ); ?>">Volver al inicio</a>
  </section>
</main>

<?php get_footer(); ?>
