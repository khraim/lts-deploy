<?php
// Must-use plugin: configure Polylang URL structure.
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
    $options = get_option( 'polylang', [] );
    if ( ! is_array( $options ) ) {
        $options = [];
    }
    $options['force_lang'] = 1;
    $options['hide_default'] = 1;
    $options['default_lang'] = 'ar';
    $options['redirect_lang'] = 0;
    $options['browser'] = 0;
    update_option( 'polylang', $options );
    // Flush rewrite rules
    flush_rewrite_rules( true );
}, 1 );

// Dump option for debugging
add_action( 'wp_footer', function () {
    if ( current_user_can( 'manage_options' ) ) {
        echo '<!-- POLYLANG OPTION: ' . esc_html( json_encode( get_option( 'polylang' ) ) ) . ' -->';
    }
} );
