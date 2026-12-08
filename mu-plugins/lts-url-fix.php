<?php
/**
 * LTS — one-time URL corrections (v3).
 *
 * With a static front page and `redirect_lang` off, Polylang exposes the
 * English home at /en/home/ and redirects /en/ to it. Turning `redirect_lang`
 * on makes /en/ the canonical English home.
 *
 * The write runs on `shutdown` at priority 999, after Polylang has persisted
 * its own options, otherwise Polylang's in-memory copy overwrites the change.
 *
 * @package lts
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'shutdown', function () {
    if ( get_option( 'lts_url_fix_v3' ) ) {
        return;
    }
    if ( ! function_exists( 'pll_get_post' ) ) {
        return;
    }

    $options = get_option( 'polylang' );
    if ( ! is_array( $options ) ) {
        return;
    }

    $options['redirect_lang'] = 1;
    update_option( 'polylang', $options );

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

    flush_rewrite_rules( false );
    update_option( 'lts_url_fix_v3', 1 );
}, 999 );
