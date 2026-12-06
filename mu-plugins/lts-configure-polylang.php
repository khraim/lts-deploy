<?php
// Must-use plugin: configure Polylang URL structure on first run.
// Place in wp-content/mu-plugins/, runs once, then self-deletes.
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
    if ( get_option( 'lts_polylang_configured' ) ) {
        return;
    }
    $options = get_option( 'polylang', [] );
    if ( ! is_array( $options ) ) {
        $options = [];
    }
    // force_lang: 1 = language set from directory name in pretty permalinks
    $options['force_lang'] = 1;
    // hide_default: 1 = hide default language in URL (Arabic at /)
    $options['hide_default'] = 1;
    // default_lang: Arabic
    $options['default_lang'] = 'ar';
    // redirect_lang: 0 = no redirect
    $options['redirect_lang'] = 0;
    // browser: 0 = don't detect browser language
    $options['browser'] = 0;
    update_option( 'polylang', $options );
    update_option( 'lts_polylang_configured', true );
    // self-delete
    @unlink( __FILE__ );
}, 20 );
