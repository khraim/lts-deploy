<?php
if ( ! defined('ABSPATH') ) { exit; }
add_filter('pre_option_blogname', function($pre){
    // let stored value be default; override by language on frontend
    if ( is_admin() || ( defined('REST_REQUEST') && REST_REQUEST ) ) return $pre;
    if ( function_exists('pll_current_language') ) {
        $lang = pll_current_language('slug');
        if ($lang === 'en') return 'Luolouat Tariq Schools';
        if ($lang === 'ar') return 'مدارس لؤلؤة طارق';
    }
    return $pre;
});
add_filter('pre_option_blogdescription', function($pre){
    if ( is_admin() || ( defined('REST_REQUEST') && REST_REQUEST ) ) return $pre;
    if ( function_exists('pll_current_language') ) {
        $lang = pll_current_language('slug');
        if ($lang === 'en') return 'A warm learning community in Amman';
        if ($lang === 'ar') return 'مجتمع تعليمي دافئ في عمّان';
    }
    return $pre;
});
