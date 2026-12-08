<?php
/**
 * LTS — one-time URL corrections (v2).
 *
 * With a static front page and `redirect_lang` off, Polylang exposes the
 * English home at /en/home/ and 301s /en/ to it. Turning `redirect_lang` on
 * makes /en/ the canonical English home.
 *
 * The value has to be written through Polylang's own options object: writing
 * the `polylang` option directly gets overwritten when Polylang saves its
 * in-memory options on shutdown.
 *
 * @package lts
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'init', function () {
    if ( get_option( 'lts_url_fix_v2' ) ) {
        return;
    }
    if ( ! function_exists( 'PLL' ) || ! function_exists( 'pll_get_post' ) ) {
        return;
    }

    $pll = PLL();
    if ( ! is_object( $pll ) || ! isset( $pll->options ) ) {
        return;
    }

    $pll->options['redirect_lang'] = true;

    // Point every English "Home" menu item at the language root.
    $front_ar = (int) get_option( 'page_on_front' );
    $front_en = $front_ar ? (int) pll_get_post( $front_ar, 'en' ) : 0;
    if ( $front_en ) {
        $home_en = trailingslashit( home_url() ) . 'en/';
        foreach ( wp_get_nav_menus() as $menu ) {
            $items = wp_get_nav_menu_items( $menu->term_id );
            if ( ! is_array( $items ) ) {
                continue;
            }
            foreach ( $items as $item ) {
                if ( (int) $item->object_id === $front_en ) {
                    update_post_meta( $item->ID, '_menu_item_url', esc_url_raw( $home_en ) );
                }
            }
        }
    }

    update_option( 'lts_url_fix_v2', 1 );

    // Polylang saves its options on shutdown; rebuild permalinks afterwards.
    add_action( 'shutdown', function () {
        flush_rewrite_rules( false );
    }, 99 );
}, 30 );
