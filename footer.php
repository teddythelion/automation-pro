<?php
/**
 * Footer — Dark Theme
 *
 * @package AutomationPro
 */

function autopro_footer_nav_fallback() {
    echo '<ul class="foot-links">';
    echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">About</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/services/' ) ) . '">Services</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">Contact</a></li>';
    echo '</ul>';
}
?>

<footer class="site-footer">
  <span>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. All rights reserved.</span>
  <?php
  wp_nav_menu( array(
    'theme_location' => 'footer',
    'container'      => false,
    'menu_class'     => 'foot-links',
    'fallback_cb'    => 'autopro_footer_nav_fallback',
  ) );
  ?>
</footer>

<?php wp_footer(); ?>
</body>
</html>
