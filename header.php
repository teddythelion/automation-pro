<?php
/**
 * Header — Dark Theme
 *
 * @package AutomationPro
 */

function autopro_primary_nav_fallback() {
    echo '<ul class="nav-ul">';
    echo '<li><a href="' . esc_url( home_url( '/about/' ) ) . '">About</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/services/' ) ) . '">Services</a></li>';
    echo '<li><a href="' . esc_url( home_url( '/contact/' ) ) . '">Contact</a></li>';
    echo '</ul>';
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="site-nav">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">
    <img src="<?php echo esc_url( AUTOPRO_THEME_URI . '/assets/logo.svg' ); ?>" alt="<?php bloginfo( 'name' ); ?>" height="38">
  </a>
  <?php
  wp_nav_menu( array(
    'theme_location' => 'primary',
    'container'      => false,
    'menu_class'     => 'nav-ul',
    'fallback_cb'    => 'autopro_primary_nav_fallback',
  ) );
  ?>
</nav>
<?php if ( ! is_front_page() ) : ?>
<div class="nav-spacer"></div>
<?php endif; ?>
