<?php
/**
 * LTS — SEO layer.
 *
 * Rank Math 1.0.283 stays dormant until its setup wizard is completed or
 * skipped. Skipping is the plugin's own supported path
 * (`rank_math_registration_skip`), so we set that, enable the sitemap
 * module, and complete the settings the wizard would have created.
 *
 * Titles, descriptions and canonicals are supplied through Rank Math's
 * frontend filters using copy already approved on the pages themselves.
 *
 * @package lts
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Per-page meta descriptions, keyed by post slug (front pages handled by
 * language). Copy is taken from each page's own heading/lede text.
 */
function lts_seo_descriptions() {
	return [
		'home-ar'          => 'مجتمع تعليمي في قلب طبربور يرافق الطفل من رياض الأطفال إلى المرحلة الأساسية: رعاية قريبة، وتعليم متوازن، ويوم مدرسي يحبّه الطفل.',
		'about-ar'         => 'مدرسة في طبربور، عمّان، تجمع بين دفء المجتمع الصغير ووضوح الهدف التعليمي.',
		'kindergarten-ar'  => 'بداية دافئة تبني حب المدرسة، وتضع الأساس للمهارات الأولى.',
		'primary-ar'       => 'أساس أكاديمي متين، وشخصية تتشكّل بثبات.',
		'academics-ar'     => 'منهج متوازن، وطريقة تدريس تُشرك الطالب في الدرس.',
		'student-life-ar'  => 'المدرسة ليست حصصاً فقط؛ إنها مكان يصنع ذكريات.',
		'admissions-ar'    => 'خطوات واضحة، ودعم في كل مرحلة.',
		'fees-ar'          => 'جدول توضيحي بانتظار اعتماد الإدارة للعام الدراسي القادم.',
		'contact-ar'       => 'نسعد بالإجابة عن أسئلتكم، ويسهل علينا أن نسمع منكم مباشرة.',
		'privacy-policy-ar' => 'كيف نتعامل مع المعلومات التي تصلنا عبر الموقع.',

		'home'             => 'A learning community in the heart of Tabarbour, walking with each child from kindergarten through primary — close care, balanced teaching, and a school day children enjoy.',
		'about'            => 'A school in Tabarbour, Amman, that pairs the warmth of a small community with a clear educational purpose.',
		'kindergarten'     => 'A warm start that builds a love of school and lays the foundation for first skills.',
		'primary'          => 'A strong academic base, and a character that takes shape with steadiness.',
		'academics'        => 'A balanced curriculum, and teaching that brings students into the lesson.',
		'student-life'     => 'School is not only lessons. It is a place that makes memories.',
		'admissions'       => 'Clear steps, with support at every stage.',
		'fees'             => 'An indicative table, pending the school’s approval for the coming year.',
		'contact'          => 'We are glad to answer your questions, and it is easy to reach us directly.',
		'privacy-policy'   => 'How we handle the information that reaches us through this website.',
	];
}

/**
 * Current page slug, with front pages normalised to home-ar / home.
 */
function lts_seo_current_key() {
	if ( is_front_page() ) {
		$lang = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'ar';
		return 'en' === $lang ? 'home' : 'home-ar';
	}

	$post = get_queried_object();
	if ( $post instanceof WP_Post && 'page' === $post->post_type ) {
		return $post->post_name;
	}

	return '';
}

/**
 * Meta description via Rank Math filter.
 */
add_filter( 'rank_math/frontend/description', function ( $description ) {
	$map = lts_seo_descriptions();
	$key = lts_seo_current_key();

	if ( isset( $map[ $key ] ) ) {
		return $map[ $key ];
	}

	// Suppress Rank Math's long auto-generated descriptions elsewhere.
	return is_singular() ? $description : '';
}, 20 );

/**
 * Homepage SEO titles (inner pages keep Rank Math's "Page – School" format).
 */
add_filter( 'rank_math/frontend/title', function ( $title ) {
	if ( ! is_front_page() ) {
		return $title;
	}

	$lang = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'ar';
	return 'en' === $lang
		? 'Luolouat Tariq Schools – A warm learning community in Amman'
		: 'مدارس لؤلؤة طارق – مجتمع تعليمي دافئ في طبربور، عمّان';
}, 20 );

/**
 * Canonical: Rank Math's generated canonical is empty in this configuration
 * (and its front-page value ignores language). Supply the correct URL.
 */
add_filter( 'rank_math/frontend/canonical', function () {
	if ( is_front_page() && function_exists( 'pll_home_url' ) && function_exists( 'pll_current_language' ) ) {
		return pll_home_url( pll_current_language( 'slug' ) );
	}

	if ( is_singular() ) {
		return get_permalink();
	}

	return '';
}, 20 );

/**
 * Canonical link: Rank Math's head canonical does not render in this
 * configuration, so emit it ourselves (after its head block) and remove
 * Rank Math's canonical action to avoid duplicates if it ever fires.
 */
add_action( 'wp', function () {
	if ( isset( rank_math()->head ) && is_object( rank_math()->head ) ) {
		remove_action( 'rank_math/head', [ rank_math()->head, 'canonical' ], 20 );
	}
}, 20 );

add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}

	$url = '';
	if ( is_front_page() && function_exists( 'pll_home_url' ) && function_exists( 'pll_current_language' ) ) {
		$url = pll_home_url( pll_current_language( 'slug' ) );
	} elseif ( is_singular() ) {
		$url = (string) get_permalink();
	}

	if ( $url ) {
		printf( '<link rel="canonical" href="%s" />' . "\n", esc_url( $url ) );
	}
}, 25 );

/**
 * School structured data (static facts already published on the site).
 */
add_action( 'wp_head', function () {
	if ( is_admin() ) {
		return;
	}

	$lang = function_exists( 'pll_current_language' ) ? pll_current_language( 'slug' ) : 'ar';
	$en   = 'en' === $lang;

	$schema = [
		'@context'    => 'https://schema.org',
		'@type'       => 'School',
		'name'        => $en ? 'Luolouat Tariq Schools' : 'مدارس لؤلؤة طارق',
		'url'         => function_exists( 'pll_home_url' ) ? pll_home_url( $lang ) : home_url( '/' ),
		'email'       => 'ahmad@lts.edu.jo',
		'telephone'   => '+962-6-505-8865',
		'address'     => [
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Beta St 12, Tabarbour',
			'addressLocality' => 'Amman',
			'addressCountry'  => 'JO',
		],
		'openingHoursSpecification' => [
			[
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => [ 'Sunday', 'Monday', 'Tuesday' ],
				'opens'     => '07:00',
				'closes'    => '14:30',
			],
			[
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => [ 'Wednesday', 'Thursday' ],
				'opens'     => '07:00',
				'closes'    => '15:30',
			],
			[
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => 'Saturday',
				'opens'     => '09:00',
				'closes'    => '14:00',
			],
		],
		'sameAs'      => [
			'https://www.instagram.com/loulouat.tareq/',
			'https://www.facebook.com/loulouat.tareq/',
			'https://www.tiktok.com/@loulouat.tareq',
			'https://www.youtube.com/@Loulouat_tareq',
		],
	];

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}, 30 );

/**
 * One-time Rank Math activation + settings completion.
 */
add_action( 'init', function () {
	if ( get_option( 'lts_seo_v1' ) ) {
		return;
	}
	if ( ! class_exists( 'RankMath' ) ) {
		return;
	}

	// The wizard's own skip path: lets the plugin initialise without an
	// account connection.
	update_option( 'rank_math_registration_skip', true );

	// Enable the sitemap module (keep any other active modules).
	$modules = get_option( 'rank_math_modules', [] );
	if ( ! is_array( $modules ) ) {
		$modules = [];
	}
	if ( ! in_array( 'sitemap', $modules, true ) ) {
		$modules[] = 'sitemap';
	}
	update_option( 'rank_math_modules', $modules );

	// Sitemap: pages (and future posts) on, attachments/authors/taxonomies off.
	$sitemap = get_option( 'rank-math-options-sitemap', [] );
	if ( ! is_array( $sitemap ) ) {
		$sitemap = [];
	}
	$sitemap = array_merge( $sitemap, [
		'items_per_page'           => 200,
		'include_images'           => 'on',
		'include_featured_image'   => 'off',
		'ping_search_engines'      => 'off',
		'authors_sitemap'          => 'off',
		'pt_page_sitemap'          => 'on',
		'pt_post_sitemap'          => 'on',
		'pt_attachment_sitemap'    => 'off',
		'tax_category_sitemap'     => 'off',
		'tax_post_tag_sitemap'     => 'off',
	] );
	update_option( 'rank-math-options-sitemap', $sitemap );

	// No blog: disable author archives.
	$titles = get_option( 'rank-math-options-titles', [] );
	if ( ! is_array( $titles ) ) {
		$titles = [];
	}
	$titles = array_merge( $titles, [
		'title_separator'          => '-',
		'disable_author_archives'  => 'on',
	] );
	update_option( 'rank-math-options-titles', $titles );

	// Rank Math caches generated sitemaps in transients; clear stale ones.
	global $wpdb;
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_sitemap_%'" );

	flush_rewrite_rules( false );
	update_option( 'lts_seo_v1', 1 );
	$GLOBALS['lts_seo_fresh'] = true;
}, 60 );

/**
 * Persist rewrite rules on the next request after activation. Rank Math's
 * sitemap rules are only registered once the plugin itself has loaded,
 * which is not the case in the request that flips the registration skip.
 */
add_action( 'init', function () {
	if ( ! get_option( 'lts_seo_v1' ) || get_option( 'lts_seo_flush_v1' ) ) {
		return;
	}
	if ( ! empty( $GLOBALS['lts_seo_fresh'] ) ) {
		return;
	}
	flush_rewrite_rules( false );
	update_option( 'lts_seo_flush_v1', 1 );
}, 70 );
