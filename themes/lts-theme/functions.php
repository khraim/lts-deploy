<?php
/**
 * LTS child theme of Blocksy.
 *
 * @package lts-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue parent + child stylesheets and the three child CSS layers.
 */
add_action( 'wp_enqueue_scripts', function () {
    $parent = 'blocksy-style';
    wp_enqueue_style( $parent, set_url_scheme( get_template_directory_uri() . '/style.css', 'https' ), [], wp_get_theme( get_template() )->get( 'Version' ) );
    wp_enqueue_style( 'lts-tokens', set_url_scheme( get_stylesheet_directory_uri() . '/assets/css/tokens.css', 'https' ), [ $parent ], '0.1.0' );
    wp_enqueue_style( 'lts-base', set_url_scheme( get_stylesheet_directory_uri() . '/assets/css/base.css', 'https' ), [ 'lts-tokens' ], '0.1.0' );
    wp_enqueue_style( 'lts-rtl', set_url_scheme( get_stylesheet_directory_uri() . '/assets/css/rtl.css', 'https' ), [ 'lts-base' ], '0.1.0' );
}, 20 );

/**
 * Self-hosted fonts (Arabic + Latin). WOFF2 files go in assets/fonts/.
 */
add_action( 'wp_head', function () {
    $base = set_url_scheme( get_stylesheet_directory_uri() . '/assets/fonts', 'https' );
    $faces = [
        [ 'Fraunces', 'fraunces-variable.woff2', 'serif', '100 900' ],
        [ 'Inter', 'inter-variable.woff2', 'sans-serif', '100 900' ],
        [ 'Noto Kufi Arabic', 'noto-kufi-arabic.woff2', 'sans-serif', '100 900' ],
        [ 'IBM Plex Sans Arabic', 'ibm-plex-sans-arabic.woff2', 'sans-serif', '100 700' ],
    ];
    foreach ( $faces as $f ) {
        printf(
            '<link rel="preload" as="font" type="font/woff2" href="%s/%s" crossorigin>' . "\n",
            esc_url( $base ),
            esc_attr( $f[1] )
        );
    }
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
    $base = set_url_scheme( get_stylesheet_directory_uri() . '/assets/fonts', 'https' );
    $css  = "
    @font-face { font-family:'Fraunces'; src:url('{$base}/fraunces-variable.woff2') format('woff2'); font-weight:100 900; font-style:normal; font-display:swap; }
    @font-face { font-family:'Inter'; src:url('{$base}/inter-variable.woff2') format('woff2'); font-weight:100 900; font-style:normal; font-display:swap; }
    @font-face { font-family:'Noto Kufi Arabic'; src:url('{$base}/noto-kufi-arabic.woff2') format('woff2'); font-weight:100 900; font-style:normal; font-display:swap; }
    @font-face { font-family:'IBM Plex Sans Arabic'; src:url('{$base}/ibm-plex-sans-arabic.woff2') format('woff2'); font-weight:100 700; font-style:normal; font-display:swap; }
    ";
    wp_add_inline_style( 'lts-tokens', $css );
}, 21 );

/**
 * Pattern category for the school's reusable blocks.
 */
add_action( 'init', function () {
    register_block_pattern_category( 'lts', [ 'label' => __( 'LTS', 'lts-theme' ) ] );
} );

/**
 * Load pattern files from /patterns.
 */
add_action( 'init', function () {
    $dir = get_stylesheet_directory() . '/patterns';
    if ( ! is_dir( $dir ) ) {
        return;
    }
    foreach ( glob( $dir . '/*.php' ) as $file ) {
        require $file;
    }
} );

/**
 * Housekeeping: disable Blocksy upsell notices in admin.
 */
add_action( 'admin_init', function () {
    remove_action( 'admin_notices', 'blocksy_admin_notice' );
}, 20 );

/**
 * Force HTTPS for all enqueued assets (mixed content fix for reverse proxy).
 */
add_filter( 'script_loader_src', function ( $src ) {
    if ( is_string( $src ) ) {
        $src = str_replace( 'http://', 'https://', $src );
    }
    return $src;
}, 999 );

add_filter( 'style_loader_src', function ( $src ) {
    if ( is_string( $src ) ) {
        $src = str_replace( 'http://', 'https://', $src );
    }
    return $src;
}, 999 );

// Force HTTPS for all URLs (mixed content fix for reverse proxy).
// Force HTTPS for all URLs (mixed content fix for reverse proxy).
add_filter( 'option_home', function ( $url ) {
    return is_string( $url ) ? set_url_scheme( $url, 'https' ) : $url;
}, 999 );

add_filter( 'option_siteurl', function ( $url ) {
    return is_string( $url ) ? set_url_scheme( $url, 'https' ) : $url;
}, 999 );

add_filter( 'content_url', function ( $url ) {
    return is_string( $url ) ? set_url_scheme( $url, 'https' ) : $url;
}, 999 );

add_filter( 'plugins_url', function ( $url ) {
    return is_string( $url ) ? set_url_scheme( $url, 'https' ) : $url;
}, 999 );

add_filter( 'theme_root_uri', function ( $theme_root_uri ) {
    return is_string( $theme_root_uri ) ? set_url_scheme( $theme_root_uri, 'https' ) : $theme_root_uri;
}, 999 );

add_filter( 'includes_url', function ( $url ) {
    return is_string( $url ) ? set_url_scheme( $url, 'https' ) : $url;
}, 999 );

// Upgrade insecure requests as fallback.
add_action( 'wp_head', function () {
    echo '<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">' . "\n";
}, 1 );

// Force HTTPS in all output (mixed content fix for reverse proxy).
add_action( 'template_redirect', function () {
    $host = isset( $_SERVER['HTTP_HOST'] ) ? $_SERVER['HTTP_HOST'] : '';
    if ( $host ) {
        error_log( 'OB_START: registering for host ' . $host );
        ob_start( function ( $buffer ) use ( $host ) {
            $buffer = str_replace( 'http://' . $host, 'https://' . $host, $buffer );
            return $buffer . '<!-- OB_START_RAN -->';
        } );
    } else {
        error_log( 'OB_START: no host' );
    }
}, 1 );