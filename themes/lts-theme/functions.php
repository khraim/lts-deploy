<?php
/**
 * LTS child theme of Blocksy.
 *
 * @package lts-theme
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue parent + child CSS layers, in cascade order.
 */
add_action( 'wp_enqueue_scripts', function () {
    $parent = 'blocksy-style';
    $version = wp_get_theme( get_template() )->get( 'Version' );

    wp_enqueue_style( $parent, set_url_scheme( get_template_directory_uri() . '/style.css', 'https' ), [], $version );

    $layers = [
        'lts-tokens'     => 'tokens.css',
        'lts-base'       => 'base.css',
        'lts-components' => 'components.css',
        'lts-blocksy'    => 'blocksy.css',
        'lts-rtl'        => 'rtl.css',
    ];

    $deps = [ $parent ];
    foreach ( $layers as $handle => $file ) {
        wp_enqueue_style(
            $handle,
            set_url_scheme( get_stylesheet_directory_uri() . '/assets/css/' . $file, 'https' ),
            $deps,
            wp_get_theme()->get( 'Version' )
        );
        $deps = [ $handle ];
    }
}, 20 );

/**
 * Self-hosted fonts (Arabic + Latin). WOFF2 files live in assets/fonts/.
 */
add_action( 'wp_head', function () {
    $base = set_url_scheme( get_stylesheet_directory_uri() . '/assets/fonts', 'https' );
    $preload = [
        'fraunces-latin.woff2',
        'inter-latin.woff2',
    ];

    if ( is_rtl() ) {
        $preload[] = 'noto-kufi-arabic-arabic.woff2';
        $preload[] = 'ibm-plex-sans-arabic-400-arabic.woff2';
    }

    foreach ( $preload as $file ) {
        printf(
            '<link rel="preload" as="font" type="font/woff2" href="%s/%s" crossorigin>' . "\n",
            esc_url( $base ),
            esc_attr( $file )
        );
    }
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
    $base = set_url_scheme( get_stylesheet_directory_uri() . '/assets/fonts', 'https' );

    $fonts = [
        // Latin display + body.
        [ 'Fraunces', 'fraunces-latin.woff2', '100 900', 'normal', 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD' ],
        [ 'Inter', 'inter-latin.woff2', '100 900', 'normal', 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD' ],

        // Arabic display.
        [ 'Noto Kufi Arabic', 'noto-kufi-arabic-arabic.woff2', '100 900', 'normal', 'U+0600-06FF, U+0750-077F, U+0870-0891, U+0897-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC' ],
        [ 'Noto Kufi Arabic', 'noto-kufi-arabic-latin.woff2', '100 900', 'normal', 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD' ],

        // Arabic body, 400 + 600.
        [ 'IBM Plex Sans Arabic', 'ibm-plex-sans-arabic-400-arabic.woff2', '400', 'normal', 'U+0600-06FF, U+0750-077F, U+0870-0891, U+0897-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC' ],
        [ 'IBM Plex Sans Arabic', 'ibm-plex-sans-arabic-400-latin.woff2', '400', 'normal', 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD' ],
        [ 'IBM Plex Sans Arabic', 'ibm-plex-sans-arabic-600-arabic.woff2', '600', 'normal', 'U+0600-06FF, U+0750-077F, U+0870-0891, U+0897-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC' ],
        [ 'IBM Plex Sans Arabic', 'ibm-plex-sans-arabic-600-latin.woff2', '600', 'normal', 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD' ],
    ];

    $css = '';
    foreach ( $fonts as $font ) {
        list( $family, $file, $weight, $style, $range ) = $font;
        $css .= sprintf(
            "@font-face{font-family:'%s';src:url('%s/%s') format('woff2');font-weight:%s;font-style:%s;font-display:swap;unicode-range:%s;}",
            $family,
            $base,
            $file,
            $weight,
            $style,
            $range
        );
    }

    wp_add_inline_style( 'lts-tokens', $css );
}, 21 );

/**
 * Pattern category for the school's reusable blocks.
 */
add_action( 'init', function () {
    register_block_pattern_category( 'lts', [ 'label' => __( 'LTS', 'lts-theme' ) ] );
} );

/**
 * Load pattern files from /patterns.
 */
add_action( 'init', function () {
    $dir = get_stylesheet_directory() . '/patterns';
    if ( ! is_dir( $dir ) ) {
        return;
    }
    foreach ( glob( $dir . '/*.php' ) as $file ) {
        require $file;
    }
} );

/**
 * Housekeeping: disable Blocksy upsell notices in admin.
 */
add_action( 'admin_init', function () {
    remove_action( 'admin_notices', 'blocksy_admin_notice' );
}, 20 );

/**
 * Force HTTPS for all URLs (mixed content fix for reverse proxy).
 */
foreach ( [ 'content_url', 'plugins_url', 'theme_root_uri', 'includes_url' ] as $filter ) {
    add_filter( $filter, function ( $url ) {
        return is_string( $url ) ? set_url_scheme( $url, 'https' ) : $url;
    }, 999 );
}

/**
 * Upgrade insecure requests as fallback.
 */
add_action( 'wp_head', function () {
    echo '<meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">' . "\n";
}, 1 );

/**
 * Language switcher as the last item of the primary and mobile menus.
 */
add_filter( 'wp_nav_menu_items', function ( $items, $args ) {
    if ( ! isset( $args->theme_location ) || ! in_array( $args->theme_location, [ 'menu_1', 'menu_mobile' ], true ) ) {
        return $items;
    }

    if ( ! function_exists( 'pll_the_languages' ) || ! function_exists( 'pll_current_language' ) ) {
        return $items;
    }

    $current = pll_current_language( 'slug' );
    $target  = ( 'ar' === $current ) ? 'en' : 'ar';
    $label   = ( 'ar' === $current ) ? 'EN' : 'عربي';
    $url     = '';

    $languages = pll_the_languages( [ 'raw' => true, 'hide_if_empty' => 0 ] );
    if ( is_array( $languages ) ) {
        foreach ( $languages as $language ) {
            if ( isset( $language['slug'] ) && $target === $language['slug'] ) {
                $url = isset( $language['url'] ) ? $language['url'] : '';
                break;
            }
        }
    }

    if ( ! $url ) {
        return $items;
    }

    return $items . sprintf(
        '<li class="menu-item lts-lang-item"><a class="ct-menu-link lts-lang-link" href="%s" hreflang="%s" lang="%s">%s</a></li>',
        esc_url( $url ),
        esc_attr( $target ),
        esc_attr( $target ),
        esc_html( $label )
    );
}, 20, 2 );

/**
 * Footer — school identity, explore links, contact details.
 *
 * Rendered through Blocksy's footer:before hook; the parent footer is hidden
 * in blocksy.css. Strings are language-aware via Polylang.
 */
add_action( 'blocksy:footer:before', 'lts_render_footer' );

function lts_render_footer() {
    $is_ar = true;
    if ( function_exists( 'pll_current_language' ) ) {
        $is_ar = ( 'ar' === pll_current_language( 'slug' ) );
    }

    $strings = $is_ar ? [
        'tagline'     => 'مجتمع تعليمي دافئ في طبربور، عمّان — من رياض الأطفال إلى المرحلة الأساسية.',
        'explore'     => 'استكشف',
        'contact'     => 'تواصل معنا',
        'visit'       => 'زيارة المدرسة',
        'address'     => 'شارع بيتا 12، طبربور، عمّان، الأردن',
        'hours'       => 'الأحد–الثلاثاء 7:00 ص–2:30 م<br>الأربعاء–الخميس 7:00 ص–3:30 م<br>السبت 9:00 ص–2:00 م',
        'map'         => 'عرض الموقع على الخريطة',
        'privacy'     => 'سياسة الخصوصية',
        'rights'      => 'جميع الحقوق محفوظة.',
        'whatsapp'    => 'واتساب',
    ] : [
        'tagline'     => 'A warm learning community in Tabarbour, Amman — kindergarten through primary.',
        'explore'     => 'Explore',
        'contact'     => 'Contact',
        'visit'       => 'Visit the school',
        'address'     => 'Beta St 12, Tabarbour, Amman, Jordan',
        'hours'       => 'Sun–Tue 7:00 AM–2:30 PM<br>Wed–Thu 7:00 AM–3:30 PM<br>Sat 9:00 AM–2:00 PM',
        'map'         => 'View on Google Maps',
        'privacy'     => 'Privacy Policy',
        'rights'      => 'All rights reserved.',
        'whatsapp'    => 'WhatsApp',
    ];

    $school = $is_ar ? 'مدارس لؤلؤة طارق' : 'Luolouat Tariq Schools';
    $home   = function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' );
    $year   = gmdate( 'Y' );

    $privacy_page = get_page_by_path( $is_ar ? 'privacy-policy-ar' : 'privacy-policy' );
    $privacy_url  = $privacy_page ? get_permalink( $privacy_page ) : $home;

    $socials = [
        'https://www.instagram.com/loulouat.tareq/' => [
            'label' => 'Instagram',
            'svg'   => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.4" cy="6.6" r="1.1" fill="currentColor" stroke="none"/>',
        ],
        'https://www.facebook.com/loulouat.tareq/' => [
            'label' => 'Facebook',
            'svg'   => '<path d="M14 21v-7h2.6l.4-3H14V9.2c0-.9.3-1.5 1.6-1.5H17V5.1c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H8v3h2.6v7H14z" fill="currentColor" stroke="none"/>',
        ],
        'https://www.tiktok.com/@loulouat.tareq' => [
            'label' => 'TikTok',
            'svg'   => '<path d="M16.6 3c.3 1.9 1.5 3.3 3.4 3.7v2.6c-1.2 0-2.4-.4-3.4-1.1v5.5c0 3.1-2.4 5.5-5.5 5.5S5.6 17 5.6 13.9s2.4-5.5 5.5-5.5c.3 0 .6 0 .9.1v2.7c-.3-.1-.6-.2-.9-.2-1.6 0-2.8 1.3-2.8 2.9s1.3 2.9 2.8 2.9 2.8-1.3 2.8-2.9V3h2.7z" fill="currentColor" stroke="none"/>',
        ],
        'https://www.youtube.com/@Loulouat_tareq' => [
            'label' => 'YouTube',
            'svg'   => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10.5 9.2l5 2.8-5 2.8V9.2z" fill="currentColor" stroke="none"/>',
        ],
    ];
    ?>
    <footer class="lts-footer" role="contentinfo">
        <div class="lts-footer__inner">
            <div class="lts-footer__col lts-footer__brand">
                <a class="lts-footer__logo" href="<?php echo esc_url( $home ); ?>" rel="home"><?php echo esc_html( $school ); ?></a>
                <p class="lts-footer__tagline"><?php echo esc_html( $strings['tagline'] ); ?></p>
                <ul class="lts-social">
                    <?php foreach ( $socials as $url => $icon ) : ?>
                        <li>
                            <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $icon['label'] ); ?>">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false"><?php echo $icon['svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></svg>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="lts-footer__col">
                <h2 class="lts-footer__title"><?php echo esc_html( $strings['explore'] ); ?></h2>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'menu_2',
                    'container'      => false,
                    'menu_class'     => 'lts-footer__menu',
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ] );
                ?>
            </div>

            <div class="lts-footer__col lts-footer__contact">
                <h2 class="lts-footer__title"><?php echo esc_html( $strings['contact'] ); ?></h2>
                <p><a href="https://wa.me/962796040713" target="_blank" rel="noopener"><?php echo esc_html( $strings['whatsapp'] ); ?> · <span class="lts-phone">+962 79 604 0713</span></a></p>
                <p><a href="mailto:ahmad@lts.edu.jo">ahmad@lts.edu.jo</a></p>
                <p><?php echo esc_html( $strings['address'] ); ?></p>
            </div>

            <div class="lts-footer__col lts-footer__contact">
                <h2 class="lts-footer__title"><?php echo esc_html( $strings['visit'] ); ?></h2>
                <p><?php echo wp_kses( $strings['hours'], [ 'br' => [] ] ); ?></p>
                <p><a href="https://goo.gl/maps/8Kikpuvevx5FbrnJA" target="_blank" rel="noopener"><?php echo esc_html( $strings['map'] ); ?></a></p>
            </div>
        </div>

        <div class="lts-footer__bar">
            <span>&copy; <?php echo esc_html( $year ); ?> <?php echo esc_html( $school ); ?> — <?php echo esc_html( $strings['rights'] ); ?></span>
            <a href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html( $strings['privacy'] ); ?></a>
        </div>
    </footer>
    <?php
}
