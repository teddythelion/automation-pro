<?php
/**
 * SEO, Open Graph, Twitter Card, JSON-LD, GA4, and Meta Pixel
 *
 * @package AutomationPro
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// ─── Tracking IDs ────────────────────────────────────────────────────────────
// Replace these placeholders before going live.
define( 'AILABS_GA4_ID',          'G-XXXXXXXXXX' );   // Google Analytics 4
define( 'AILABS_PIXEL_ID',        'XXXXXXXXXXXXXXX' ); // Meta (Facebook) Pixel
define( 'AILABS_GSC_VERIFY',      '' );                // Google Search Console verification token
define( 'AILABS_TWITTER_HANDLE',  '@delionailabs' );   // X / Twitter handle

// ─── Per-page SEO data ───────────────────────────────────────────────────────
function ailabs_page_seo() {
    $base = home_url( '/' );

    $pages = array(
        'home' => array(
            'title'       => 'Delion AI Labs — AI Automation & Integration for Growing Businesses',
            'description' => 'Delion AI Labs helps businesses automate operations and integrate AI — built by a 14-year production software engineer who has been shipping AI integrations since the first public API. Free workflow assessment available.',
            'canonical'   => $base,
            'og_image'    => get_template_directory_uri() . '/assets/og/og-home.jpg',
            'og_type'     => 'website',
        ),
        'about' => array(
            'title'       => 'About Delion AI Labs — 14 Years of Production Software & AI',
            'description' => 'Meet the team behind Delion AI Labs. 14 years of production software, a CS degree, and AI integrations dating back to the very first public API. We built ContentFactory to prove what we can do.',
            'canonical'   => $base . 'about/',
            'og_image'    => get_template_directory_uri() . '/assets/og/og-about.jpg',
            'og_type'     => 'website',
        ),
        'services' => array(
            'title'       => 'Services — AI Automation, Integration & Full-Stack Development | Delion AI Labs',
            'description' => 'AI automation, systems integration, full-stack development, and workflow audits — delivered by engineers who have shipped in production environments where failure is not an option.',
            'canonical'   => $base . 'services/',
            'og_image'    => get_template_directory_uri() . '/assets/og/og-services.jpg',
            'og_type'     => 'website',
        ),
        'contact' => array(
            'title'       => 'Contact Delion AI Labs — Free AI Workflow Assessment',
            'description' => 'Start a conversation with Delion AI Labs. Free site and workflow assessment, no commitment. We review your operations and tell you exactly where AI creates real value for your business.',
            'canonical'   => $base . 'contact/',
            'og_image'    => get_template_directory_uri() . '/assets/og/og-contact.jpg',
            'og_type'     => 'website',
        ),
    );

    if ( is_front_page() )                                  return $pages['home'];
    if ( is_page_template( 'page-templates/about.php' ) )  return $pages['about'];
    if ( is_page_template( 'page-templates/services.php' ) ) return $pages['services'];
    if ( is_page_template( 'page-templates/contact.php' ) ) return $pages['contact'];

    // Fallback for any other page
    return array(
        'title'       => wp_get_document_title(),
        'description' => get_bloginfo( 'description' ),
        'canonical'   => get_permalink(),
        'og_image'    => get_template_directory_uri() . '/assets/og/og-home.jpg',
        'og_type'     => 'website',
    );
}

// ─── Core meta (robots, theme-color, GSC verification) ───────────────────────
function ailabs_core_meta() {
    echo '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">' . "\n";
    echo '<meta name="theme-color" content="#07080f">' . "\n";

    if ( AILABS_GSC_VERIFY ) {
        echo '<meta name="google-site-verification" content="' . esc_attr( AILABS_GSC_VERIFY ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'ailabs_core_meta', 1 );

// ─── Title tag ───────────────────────────────────────────────────────────────
function ailabs_document_title( $parts ) {
    $seo = ailabs_page_seo();
    // Only override if we have a full custom title
    if ( isset( $seo['title'] ) ) {
        // Return as a single item so WP doesn't append site name twice
        return array( 'title' => $seo['title'] );
    }
    return $parts;
}
add_filter( 'document_title_parts', 'ailabs_document_title' );

// ─── Meta description + canonical ────────────────────────────────────────────
function ailabs_meta_description() {
    $seo = ailabs_page_seo();
    echo '<meta name="description" content="' . esc_attr( $seo['description'] ) . '">' . "\n";
    echo '<link rel="canonical" href="' . esc_url( $seo['canonical'] ) . '">' . "\n";
}
add_action( 'wp_head', 'ailabs_meta_description', 2 );

// ─── Open Graph ──────────────────────────────────────────────────────────────
function ailabs_open_graph() {
    $seo      = ailabs_page_seo();
    $site     = 'Delion AI Labs';
    $fb_app   = ''; // Optional: your Facebook App ID
    ?>
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="<?php echo esc_attr( $seo['og_type'] ); ?>">
    <meta property="og:title" content="<?php echo esc_attr( $seo['title'] ); ?>">
    <meta property="og:description" content="<?php echo esc_attr( $seo['description'] ); ?>">
    <meta property="og:url" content="<?php echo esc_url( $seo['canonical'] ); ?>">
    <meta property="og:site_name" content="<?php echo esc_attr( $site ); ?>">
    <meta property="og:image" content="<?php echo esc_url( $seo['og_image'] ); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/jpeg">
    <?php if ( $fb_app ) : ?>
    <meta property="fb:app_id" content="<?php echo esc_attr( $fb_app ); ?>">
    <?php endif; ?>
    <?php
}
add_action( 'wp_head', 'ailabs_open_graph', 3 );

// ─── Twitter / X Card ────────────────────────────────────────────────────────
function ailabs_twitter_card() {
    $seo = ailabs_page_seo();
    ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="<?php echo esc_attr( AILABS_TWITTER_HANDLE ); ?>">
    <meta name="twitter:creator" content="<?php echo esc_attr( AILABS_TWITTER_HANDLE ); ?>">
    <meta name="twitter:title" content="<?php echo esc_attr( $seo['title'] ); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr( $seo['description'] ); ?>">
    <meta name="twitter:image" content="<?php echo esc_url( $seo['og_image'] ); ?>">
    <?php
}
add_action( 'wp_head', 'ailabs_twitter_card', 4 );

// ─── JSON-LD Structured Data ─────────────────────────────────────────────────
function ailabs_json_ld() {
    $base = home_url( '/' );

    // LocalBusiness schema (fires on every page)
    $business = array(
        '@context' => 'https://schema.org',
        '@type'    => array( 'LocalBusiness', 'ProfessionalService' ),
        '@id'      => $base . '#business',
        'name'     => 'Delion AI Labs',
        'alternateName' => 'AI Laboratory',
        'url'      => $base,
        'logo'     => get_template_directory_uri() . '/assets/logo.svg',
        'image'    => get_template_directory_uri() . '/assets/og/og-home.jpg',
        'description' => 'AI automation, systems integration, and full-stack development for businesses ready to build with AI. Free workflow assessment for qualified businesses.',
        'founder'  => array(
            '@type' => 'Person',
            '@id'   => $base . '#founder',
            'name'  => 'De Leon',
            'jobTitle' => 'Founder & AI Engineer',
            'knowsAbout' => array(
                'Artificial Intelligence', 'Machine Learning', 'AI Automation',
                'Full-Stack Development', 'Systems Integration', 'React', 'Node.js',
                'Python', 'Firebase', 'API Development',
            ),
        ),
        'foundingDate' => '2024',
        'areaServed'   => 'US',
        'priceRange'   => 'Free Assessment — Scope-based pricing',
        'serviceType'  => array(
            'AI Automation', 'Workflow Automation', 'Systems Integration',
            'Full-Stack Web Development', 'AI Consulting', 'Workflow Audit',
        ),
        'sameAs' => array(
            // Fill in social profile URLs as you create accounts
            // 'https://www.linkedin.com/company/delion-ai-labs',
            // 'https://twitter.com/delionailabs',
            // 'https://www.instagram.com/delionailabs',
        ),
    );

    echo '<script type="application/ld+json">' . wp_json_encode( $business, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";

    // WebSite schema with SearchAction (enables sitelinks search box in Google)
    $website = array(
        '@context' => 'https://schema.org',
        '@type'    => 'WebSite',
        '@id'      => $base . '#website',
        'url'      => $base,
        'name'     => 'Delion AI Labs',
        'description' => 'AI Automation & Integration for Growing Businesses',
        'publisher' => array( '@id' => $base . '#business' ),
    );

    echo '<script type="application/ld+json">' . wp_json_encode( $website, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";

    // BreadcrumbList — per page
    $crumbs = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => array(),
    );

    $crumbs['itemListElement'][] = array(
        '@type'    => 'ListItem',
        'position' => 1,
        'name'     => 'Home',
        'item'     => $base,
    );

    if ( is_page_template( 'page-templates/about.php' ) ) {
        $crumbs['itemListElement'][] = array( '@type' => 'ListItem', 'position' => 2, 'name' => 'About', 'item' => $base . 'about/' );
    } elseif ( is_page_template( 'page-templates/services.php' ) ) {
        $crumbs['itemListElement'][] = array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => $base . 'services/' );
    } elseif ( is_page_template( 'page-templates/contact.php' ) ) {
        $crumbs['itemListElement'][] = array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Contact', 'item' => $base . 'contact/' );
    }

    if ( count( $crumbs['itemListElement'] ) > 1 ) {
        echo '<script type="application/ld+json">' . wp_json_encode( $crumbs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
    }
}
add_action( 'wp_head', 'ailabs_json_ld', 5 );

// ─── Favicon set ─────────────────────────────────────────────────────────────
function ailabs_favicons() {
    $uri = get_template_directory_uri() . '/assets/favicons';
    ?>
    <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( $uri ); ?>/favicon.svg">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo esc_url( $uri ); ?>/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo esc_url( $uri ); ?>/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo esc_url( $uri ); ?>/apple-touch-icon.png">
    <link rel="manifest" href="<?php echo esc_url( $uri ); ?>/site.webmanifest">
    <?php
}
add_action( 'wp_head', 'ailabs_favicons', 6 );

// ─── Google Analytics 4 ──────────────────────────────────────────────────────
function ailabs_ga4() {
    if ( ! AILABS_GA4_ID || strpos( AILABS_GA4_ID, 'XXXX' ) !== false ) return;
    ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( AILABS_GA4_ID ); ?>"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?php echo esc_js( AILABS_GA4_ID ); ?>', { anonymize_ip: true });
    </script>
    <?php
}
add_action( 'wp_head', 'ailabs_ga4', 7 );

// ─── Meta (Facebook) Pixel ───────────────────────────────────────────────────
function ailabs_meta_pixel() {
    if ( ! AILABS_PIXEL_ID || strpos( AILABS_PIXEL_ID, 'XXXX' ) !== false ) return;
    ?>
    <script>
    !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
    n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
    document,'script','https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '<?php echo esc_js( AILABS_PIXEL_ID ); ?>');
    fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
      src="https://www.facebook.com/tr?id=<?php echo esc_attr( AILABS_PIXEL_ID ); ?>&ev=PageView&noscript=1"></noscript>
    <?php
}
add_action( 'wp_head', 'ailabs_meta_pixel', 8 );
