<?php
/**
 * Main fallback template
 */
get_header();
?>

<main>
  <section class="page-hero">
    <p class="eyebrow"><?php bloginfo( 'name' ); ?></p>
    <h1><?php the_title(); ?></h1>
    <p><?php bloginfo( 'description' ); ?></p>
  </section>

  <section class="content-section">
    <div class="legal-content">
      <?php
      if ( have_posts() ) :
        while ( have_posts() ) :
          the_post();
          the_content();
        endwhile;
      endif;
      ?>
    </div>
  </section>
</main>

<?php get_footer(); ?>
