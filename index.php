<?php
/**
 * Main fallback template for the SmartSite theme.
 * @package SmartSite
 */
get_header();
?>
<main id="ss-main-content" class="ss-page-main">
  <section class="ss-section">
    <div class="ss-container">
      <?php if ( have_posts() ) : ?>
        <?php while ( have_posts() ) : the_post(); ?>
          <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <h1><?php the_title(); ?></h1>
            <div class="ss-basic-content">
              <?php the_content(); ?>
            </div>
          </article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
      <?php else : ?>
        <h1><?php esc_html_e( 'Nothing found', 'smartsite' ); ?></h1>
        <p><?php esc_html_e( 'No content is available here yet.', 'smartsite' ); ?></p>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
