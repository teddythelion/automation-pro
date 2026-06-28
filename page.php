<?php
/**
 * Default page template — dark theme
 *
 * Renders the WP page title in a banner, then outputs the_content().
 * Since inner pages are custom-coded HTML dropped via the WP code editor,
 * the_content() outputs that HTML as-is. Dark theme CSS from dark-theme.css
 * is already loaded via wp_head() through get_header().
 *
 * @package AutomationPro
 */

get_header();

while ( have_posts() ) :
    the_post();
    ?>

    <div class="page-banner">
      <div style="max-width:1160px;margin:0 auto;padding:0 48px">
        <p class="eyebrow"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></p>
        <h1><?php the_title(); ?></h1>
        <?php if ( has_excerpt() ) : ?>
          <p class="page-sub"><?php the_excerpt(); ?></p>
        <?php endif; ?>
      </div>
    </div>

    <div class="entry-content">
      <?php the_content(); ?>
      <?php
      wp_link_pages( array(
          'before' => '<div class="page-links">',
          'after'  => '</div>',
      ) );
      ?>
    </div>

    <?php
    if ( comments_open() || get_comments_number() ) :
        comments_template();
    endif;

endwhile;

get_footer();
