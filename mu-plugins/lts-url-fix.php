<?php
/**
 * LTS — English home URL corrections.
 *
 * Polylang, with a static front page and `redirect_lang` off, treats the
 * translated front page's own permalink (/en/home/) as the English home and
 * bounces /en/ to it. Turning `redirect_lang` on makes the language root
 * (/en/) the English home.
 *
 * Polylang 3.7+ validates option types, so the value is written as a real
 * boolean and the write happens on `shutdown` at priority 999, after Polylang
 * has persisted its own options. A safety redirect and a menu filter keep the
 * English home correct even if the option write is rejected.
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
 * Persist Polylang `redirect_lang` as a boolean, after Polylang saves.
 */
add_action( 'shutdown', function () {
    if ( get_option( 'lts_redirect_lang_v2' ) ) {
        return;
    }
    if ( ! function_exists( 'pll_get_post' ) ) {
        return;
    }

    $options = get_option( 'polylang' );
    if ( ! is_array( $options ) ) {
        return;
    }

    $options['redirect_lang'] = true;
    update_option( 'polylang', $options );
    flush_rewrite_rules( false );

    $check = get_option( 'polylang' );
    if ( is_array( $check ) && ! empty( $check['redirect_lang'] ) ) {
        update_option( 'lts_redirect_lang_v2', 1 );
    }
}, 9999 );

/**
 * 301 /en/home/ to /en/ (safety net while the option settles).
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
