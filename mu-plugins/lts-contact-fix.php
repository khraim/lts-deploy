<?php
/**
 * One-time: remove phone/tel card from Contact pages (WhatsApp + email only).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
    if ( get_option( 'lts_contact_fix_v1' ) ) {
        return;
    }
    if ( ! function_exists( 'pll_get_post' ) ) {
        return;
    }

    $slugs = [ 'contact-ar', 'contact' ];
    foreach ( $slugs as $slug ) {
        $page = get_page_by_path( $slug, OBJECT, 'page' );
        if ( ! $page ) {
            continue;
        }
        $content = (string) $page->post_content;
        // Remove the phone contact card (AR or EN).
        $patterns = [
            '#<!-- wp:group \{"className":"lts-contact-card"\} -->\s*<div class="wp-block-group lts-contact-card">.*?tel:\+96265058865.*?</div>\s*<!-- /wp:group -->#s',
        ];
        $new = $content;
        foreach ( $patterns as $pattern ) {
            $new = preg_replace( $pattern, '', $new );
        }
        // Also soften "visits and calls" copy.
        $new = str_replace( 'نستقبل الزيارات والاتصالات خلال الساعات التالية.', 'نستقبل الزيارات خلال الساعات التالية.', $new );
        $new = str_replace( 'We welcome visits and calls during the hours below.', 'We welcome visits during the hours below.', $new );

        if ( $new !== $content ) {
            kses_remove_filters();
            wp_update_post( [ 'ID' => $page->ID, 'post_content' => $new ] );
            kses_init_filters();
        }
    }

    update_option( 'lts_contact_fix_v1', 1 );
}, 40 );
