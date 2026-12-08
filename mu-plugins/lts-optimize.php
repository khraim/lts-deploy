<?php
/**
 * One-time hardening and defaults for the LTS brochure site.
 *
 * Safe to run on every environment; guarded by option.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* Disable XML-RPC (no mobile app / remote publishing needed). */
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'pings_open', '__return_false', 10, 2 );
add_filter( 'comments_open', '__return_false', 10, 2 );

/* Remove emoji scripts/styles (small front-end perf win). */
add_action( 'init', function () {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
    remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
    add_filter( 'tiny_mce_plugins', function ( $plugins ) {
        return is_array( $plugins ) ? array_diff( $plugins, [ 'wpemoji' ] ) : [];
    } );
    add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
        if ( 'dns-prefetch' === $relation ) {
            $urls = array_filter( (array) $urls, function ( $url ) {
                return false === strpos( $url, 's.w.org/images/core/emoji/' );
            } );
        }
        return $urls;
    }, 10, 2 );
} );

/* Hide WP version. */
remove_action( 'wp_head', 'wp_generator' );

add_action( 'init', function () {
    if ( get_option( 'lts_optimize_v1' ) ) {
        return;
    }
    if ( ! function_exists( 'pll_get_post' ) ) {
        // Still apply non-Polylang bits below; but keep guard simple.
    }

    /* Comments/pings off (brochure site). */
    update_option( 'default_comment_status', 'closed' );
    update_option( 'default_ping_status', 'closed' );
    update_option( 'default_pingback_flag', '' );
    update_option( 'comment_moderation', '1' );
    update_option( 'comment_registration', '1' );
    update_option( 'close_comments_for_old_posts', 1 );
    update_option( 'close_comments_days_old', 0 );
    update_option( 'show_avatars', 0 );

    /* Media: sensible sizes already exist; keep year/month folders. */
    update_option( 'uploads_use_yearmonth_folders', 1 );

    /* Auto-update plugins (small site, easier handover). */
    update_option( 'auto_update_plugins', array_values( array_unique( array_filter( (array) get_option( 'active_plugins', [] ) ) ) ) );

    /* UpdraftPlus: local backups only (no remote credentials configured).
     * Weekly files, daily DB, keep small retention. */
    if ( false === get_option( 'updraft_interval', false ) ) {
        update_option( 'updraft_interval', 'weekly' );
    }
    if ( false === get_option( 'updraft_interval_database', false ) ) {
        update_option( 'updraft_interval_database', 'daily' );
    }
    if ( false === get_option( 'updraft_retain', false ) ) {
        update_option( 'updraft_retain', 2 );
    }
    if ( false === get_option( 'updraft_retain_db', false ) ) {
        update_option( 'updraft_retain_db', 7 );
    }

    /* Rank Math: minimal safe defaults if never configured. */
    if ( false === get_option( 'rank-math-options-general', false ) && class_exists( 'RankMath' ) ) {
        update_option( 'rank-math-options-general', [
            'blog_description'    => get_option( 'blogdescription', '' ),
            'frontend_seo_score'  => 'off',
            'support_rankmath'    => 'off',
            'headless_support'    => 'off',
            'usage_tracking'      => 'off',
            'robots_global'       => [ 'index' ],
            'noindex_empty_taxonomies' => 'on',
            'nofollow_external_links'  => 'off',
            'new_window_external_links'=> 'off',
        ] );
        update_option( 'rank-math-options-titles', [
            'title_separator'   => '-',
            'capitalize_titles' => 'off',
            'noindex_empty_taxonomies' => 'on',
        ] );
        update_option( 'rank-math-options-sitemap', [
            'items_per_page' => 200,
            'include_images' => 'on',
            'ping_search_engines' => 'off', // demo subdomain / not final cutover
        ] );
        // Mark setup as not forcefully redirected; don't fake wizard completion.
    }

    /* Remove default content if present. */
    $hello = get_page_by_path( 'hello-world', OBJECT, 'post' );
    if ( ! $hello ) {
        $hello = get_post( 1 );
        if ( $hello && 'post' === $hello->post_type && stripos( (string) $hello->post_title, 'Hello' ) !== false ) {
            wp_delete_post( $hello->ID, true );
        }
    } elseif ( $hello ) {
        wp_delete_post( $hello->ID, true );
    }
    $sample = get_page_by_path( 'sample-page', OBJECT, 'page' );
    if ( $sample ) {
        wp_delete_post( $sample->ID, true );
    }

    /* Close comments/pings on existing content. */
    global $wpdb;
    $wpdb->query( "UPDATE {$wpdb->posts} SET comment_status='closed', ping_status='closed' WHERE post_status <> 'trash'" );

    update_option( 'lts_optimize_v1', 1 );
}, 50 );
