<?php
// Must-use plugin: dump Polylang option for debugging.
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action( 'init', function () {
    if ( isset( $_GET['dump_polylang'] ) ) {
        header( 'Content-Type: application/json' );
        echo json_encode( get_option( 'polylang' ) );
        exit;
    }
}, 99 );
