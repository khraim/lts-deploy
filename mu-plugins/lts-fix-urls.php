<?php
// Must-use plugin: fix siteurl/home to HTTPS on first run.
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
    if ( get_option( 'lts_urls_fixed' ) ) {
        return;
    }
    $home = 'https://lts-staging.khraim.me';
    update_option( 'siteurl', $home );
    update_option( 'home', $home );
    update_option( 'lts_urls_fixed', true );
}, 1 );
