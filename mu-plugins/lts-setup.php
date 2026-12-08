<?php
/**
 * LTS idempotent setup: URLs, theme, plugins, Polylang.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'plugins_loaded', function () {
    $home = getenv( 'WP_HOME' ) ?: getenv( 'WP_SITEURL' );
    if ( $home ) {
        $home = rtrim( $home, '/' );
        if ( get_option( 'siteurl' ) !== $home ) update_option( 'siteurl', $home );
        if ( get_option( 'home' ) !== $home ) update_option( 'home', $home );
    }
}, 1 );

add_action( 'init', function () {
    if ( ! function_exists( 'is_blog_installed' ) || ! is_blog_installed() ) return;

    // Theme (always ensure)
    $theme = wp_get_theme( 'lts-theme' );
    $parent = wp_get_theme( 'blocksy' );
    if ( $theme->exists() && $parent->exists() && get_stylesheet() !== 'lts-theme' ) {
        switch_theme( 'lts-theme' );
    }

    // Plugins
    require_once ABSPATH . 'wp-admin/includes/plugin.php';
    $want = [
        'polylang/polylang.php',
        'seo-by-rank-math/rank-math.php',
        'updraftplus/updraftplus.php',
        'wp-mail-smtp/wp_mail_smtp.php',
    ];
    $changed = false;
    foreach ( $want as $plugin ) {
        $path = WP_PLUGIN_DIR . '/' . $plugin;
        if ( file_exists( $path ) && ! is_plugin_active( $plugin ) ) {
            activate_plugin( $plugin, '', false, true );
            $changed = true;
        }
    }
    // if we just activated, let next request boot them fully
    if ( $changed && ! function_exists('PLL') ) return;

    // Polylang config
    if ( function_exists( 'pll_languages_list' ) && function_exists( 'PLL' ) ) {
        $pll = PLL();
        if ( $pll && isset( $pll->model ) ) {
            $model = $pll->model;
            $existing = $model->get_languages_list();
            $slugs = is_array($existing) ? array_map( function( $l ) { return $l->slug; }, $existing ) : [];
            if ( ! in_array( 'ar', $slugs, true ) ) {
                $model->add_language( [ 'name' => 'العربية', 'slug' => 'ar', 'locale' => 'ar', 'rtl' => 1, 'flag' => 'jo', 'term_group' => 0 ] );
            }
            if ( ! in_array( 'en', $slugs, true ) ) {
                $model->add_language( [ 'name' => 'English', 'slug' => 'en', 'locale' => 'en_US', 'rtl' => 0, 'flag' => 'us', 'term_group' => 1 ] );
            }
            $opts = get_option( 'polylang', [] );
            if ( ! is_array( $opts ) ) { $opts = []; }
            $opts['default_lang']  = 'ar';
            $opts['hide_default']  = 1;
            $opts['force_lang']    = 1;
            $opts['redirect_lang'] = 1; // keep /en/ as the English home, not /en/home/
            $opts['browser']       = 0;
            $opts['rewrite']       = 1;
            $opts['media_support'] = 1;
            if ( ! isset($opts['sync']) ) $opts['sync'] = [];
            update_option( 'polylang', $opts );
            if ( method_exists( $model, 'clean_languages_cache' ) ) { $model->clean_languages_cache(); }
            // ensure rewrite rules reflect /en/ etc
            if ( ! get_option('lts_permalinks_flushed') ) {
                update_option( 'permalink_structure', '/%postname%/' );
                flush_rewrite_rules( true );
                update_option('lts_permalinks_flushed', 1);
            }
        }
    }

    if ( ! get_option('lts_basics_done') ) {
        update_option( 'blogdescription', '' );
        update_option( 'timezone_string', 'Asia/Amman' );
        update_option( 'WPLANG', 'ar' );
        update_option( 'blog_public', 0 ); // staging default; prod can flip later
        update_option( 'lts_basics_done', 1 );
    }
}, 5 );
