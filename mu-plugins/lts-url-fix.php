<?php
/**
 * LTS — English home URL corrections.
 *
 * Polylang keeps the static front page's own permalink as the English home
 * (/en/home/) instead of /en/. We normalise it:
 *
 * 1. /en/home/ permanently redirects to /en/.
 * 2. The English "Home" menu item points at /en/.
 *
 * The language switcher already links to the language root.
 *
 * @package lts
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * The English front page ID, or 0.
 */
function lts_en_front_page_id() {
    static $id = null;

    if ( null !== $id ) {
        return $id;
    }

    $id = 0;
    if ( function_exists( 'pll_get_post' ) ) {
        $front = (int) get_option( 'page_on_front' );
        if ( $front ) {
            $id = (int) pll_get_post( $front, 'en' );
        }
    }

    return $id;
}

/**
 * One-time permalink rebuild so the language root rules exist on every site.
 */
add_action( 'wp_loaded', function () {
    if ( get_option( 'lts_flush_v1' ) ) {
        return;
    }
    flush_rewrite_rules( false );
    update_option( 'lts_flush_v1', 1 );
}, 99 );

/**
 * 301 /en/home/ to /en/.
 */
add_action( 'template_redirect', function () {
    if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
        return;
    }

    $path = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
    $path = trim( (string) $path, '/' );

    if ( 'en/home' === $path ) {
        wp_safe_redirect( home_url( '/en/' ), 301 );
        exit;
    }
}, 1 );

/**
 * Menu objects: point the English home item at the language root.
 */
add_filter( 'wp_nav_menu_objects', function ( $items ) {
    $front_en = lts_en_front_page_id();
    if ( ! $front_en ) {
        return $items;
    }

    $is_en = function_exists( 'pll_current_language' ) && 'en' === pll_current_language( 'slug' );
    if ( ! $is_en ) {
        return $items;
    }

    $home = home_url( '/en/' );
    foreach ( $items as $item ) {
        if ( isset( $item->object_id ) && (int) $item->object_id === $front_en ) {
            $item->url = $home;
        }
    }

    return $items;
} );
