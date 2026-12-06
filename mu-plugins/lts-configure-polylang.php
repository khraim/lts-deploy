<?php
// Must-use plugin: configure Polylang URL structure on first run.
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
    if ( get_option( 'lts_polylang_configured' ) ) {
        return;
    }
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
    flush_rewrite_rules( true );
    update_option( 'lts_polylang_configured', true );
}, 1 );
