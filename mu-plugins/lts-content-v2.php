<?php
/**
 * LTS content v2 — editorial bilingual pages.
 *
 * Rebuilds every page with the Cedar & Brass layout: hero, page headers,
 * program cards, feature rows, steps, quote band, fees table, contact cards,
 * FAQ, and closing calls to action. Runs once, guarded by an option.
 *
 * @package lts
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* -------------------------------------------------------------------------
 * Markup helpers
 * ---------------------------------------------------------------------- */

function lts_v2_eyebrow( $text, $light = false ) {
    $class = $light ? 'lts-eyebrow lts-eyebrow--light' : 'lts-eyebrow';
    return '<!-- wp:paragraph {"className":"' . $class . '"} --><p class="' . $class . '">' . esc_html( $text ) . '</p><!-- /wp:paragraph -->';
}

function lts_v2_h( $text, $level = 2, $class = 'lts-section__title' ) {
    $level = (int) $level;
    $attrs = '{' . ( 2 !== $level ? '"level":' . $level . ',' : '' ) . '"className":"' . esc_attr( $class ) . '"}';
    return '<!-- wp:heading ' . $attrs . ' --><h' . $level . ' class="wp-block-heading ' . esc_attr( $class ) . '">' . esc_html( $text ) . '</h' . $level . '><!-- /wp:heading -->';
}

function lts_v2_p( $html, $class = '' ) {
    $attrs = $class ? ' {"className":"' . esc_attr( $class ) . '"}' : '';
    $cls   = $class ? ' class="' . esc_attr( $class ) . '"' : '';
    return '<!-- wp:paragraph' . $attrs . ' --><p' . $cls . '>' . $html . '</p><!-- /wp:paragraph -->';
}

function lts_v2_button( $text, $href, $variant = 'primary' ) {
    $class = 'lts-btn lts-btn--' . $variant;
    return '<!-- wp:button {"className":"' . $class . '"} --><div class="wp-block-button ' . $class . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $href ) . '">' . esc_html( $text ) . '</a></div><!-- /wp:button -->';
}

function lts_v2_buttons( $buttons ) {
    $out = '<!-- wp:buttons --><div class="wp-block-buttons">';
    foreach ( $buttons as $button ) {
        $out .= lts_v2_button( $button[0], $button[1], $button[2] ?? 'primary' );
    }
    return $out . '</div><!-- /wp:buttons -->';
}

function lts_v2_list( $items, $class = 'lts-list' ) {
    $lis = '';
    foreach ( $items as $item ) {
        $lis .= '<li>' . esc_html( $item ) . '</li>';
    }
    return '<!-- wp:list {"className":"' . esc_attr( $class ) . '"} --><ul class="wp-block-list ' . esc_attr( $class ) . '">' . $lis . '</ul><!-- /wp:list -->';
}

function lts_v2_links_list( $links, $class = 'lts-list' ) {
    $lis = '';
    foreach ( $links as $label => $href ) {
        $lis .= '<li><a href="' . esc_url( $href ) . '">' . esc_html( $label ) . '</a></li>';
    }
    return '<!-- wp:list {"className":"' . esc_attr( $class ) . '"} --><ul class="wp-block-list ' . esc_attr( $class ) . '">' . $lis . '</ul><!-- /wp:list -->';
}

function lts_v2_group( $class, $inner ) {
    return '<!-- wp:group {"className":"' . esc_attr( $class ) . '"} --><div class="wp-block-group ' . esc_attr( $class ) . '">' . $inner . '</div><!-- /wp:group -->';
}

function lts_v2_card( $title, $body, $link = '', $href = '' ) {
    $out = lts_v2_h( $title, 3, 'lts-card__title' ) . lts_v2_p( esc_html( $body ), 'lts-card__body' );
    if ( $link ) {
        $out .= lts_v2_p( '<a class="lts-card__link" href="' . esc_url( $href ) . '">' . esc_html( $link ) . '</a>', 'lts-link' );
    }
    return lts_v2_group( 'lts-card', $out );
}

function lts_v2_grid( $cards ) {
    return lts_v2_group( 'lts-grid', implode( '', $cards ) );
}

function lts_v2_program( $title, $body, $items, $link, $href ) {
    $out  = lts_v2_h( $title, 3, 'lts-program__title' );
    $out .= lts_v2_p( esc_html( $body ), 'lts-program__body' );
    $out .= lts_v2_list( $items, 'lts-program__list' );
    $out .= lts_v2_p( '<a href="' . esc_url( $href ) . '">' . esc_html( $link ) . '</a>', 'lts-link' );
    return lts_v2_group( 'lts-program', $out );
}

function lts_v2_programs( $programs ) {
    $out = '';
    foreach ( $programs as $program ) {
        $out .= lts_v2_program( $program[0], $program[1], $program[2], $program[3], $program[4] );
    }
    return lts_v2_group( 'lts-programs', $out );
}

function lts_v2_feature( $title, $body ) {
    return lts_v2_group(
        'lts-feature',
        lts_v2_h( $title, 3, 'lts-feature__title' ) . lts_v2_p( esc_html( $body ), 'lts-feature__body' )
    );
}

function lts_v2_features( $items ) {
    $out = '';
    foreach ( $items as $item ) {
        $out .= lts_v2_feature( $item[0], $item[1] );
    }
    return lts_v2_group( 'lts-features', $out );
}

function lts_v2_step( $title, $body ) {
    return lts_v2_group(
        'lts-step',
        lts_v2_h( $title, 3, 'lts-step__title' ) . lts_v2_p( esc_html( $body ), 'lts-step__body' )
    );
}

function lts_v2_steps( $items ) {
    $out = '';
    foreach ( $items as $item ) {
        $out .= lts_v2_step( $item[0], $item[1] );
    }
    return lts_v2_group( 'lts-steps', $out );
}

function lts_v2_section( $eyebrow, $title, $lede, $body, $class = 'lts-section' ) {
    $head = '';
    if ( $eyebrow || $title || $lede ) {
        $inner = ( $eyebrow ? lts_v2_eyebrow( $eyebrow ) : '' )
            . ( $title ? lts_v2_h( $title ) : '' )
            . ( $lede ? lts_v2_p( esc_html( $lede ), 'lts-section__lede' ) : '' );
        $head = lts_v2_group( 'lts-section__head', $inner );
    }
    return lts_v2_group( $class, $head . $body );
}

function lts_v2_band( $inner, $variant = 'sand', $extra = '' ) {
    $class = 'lts-band lts-band--' . $variant . ( $extra ? ' ' . $extra : '' );
    return lts_v2_group( $class, lts_v2_group( 'lts-band__inner', $inner ) );
}

function lts_v2_pagehead( $title, $lede, $eyebrow ) {
    $inner = lts_v2_eyebrow( $eyebrow, true )
        . lts_v2_h( $title, 1, 'lts-pagehead__title' )
        . lts_v2_p( esc_html( $lede ), 'lts-pagehead__lede' );
    return lts_v2_group( 'lts-pagehead', lts_v2_group( 'lts-pagehead__inner', $inner ) );
}

function lts_v2_split( $eyebrow, $title, $content ) {
    $rail = lts_v2_group( 'lts-split__rail', lts_v2_eyebrow( $eyebrow ) . lts_v2_h( $title ) );
    $main = lts_v2_group( 'lts-prose', $content );
    return lts_v2_group( 'lts-split', $rail . $main );
}

function lts_v2_prose( $paragraphs ) {
    $out = '';
    foreach ( $paragraphs as $paragraph ) {
        $out .= lts_v2_p( esc_html( $paragraph ) );
    }
    return $out;
}

function lts_v2_note( $text ) {
    return lts_v2_p( esc_html( $text ), 'lts-note' );
}

function lts_v2_quote( $text, $cite ) {
    $inner = lts_v2_p( esc_html( $text ), 'lts-quote__text' )
        . lts_v2_p( esc_html( $cite ), 'lts-quote__cite' );
    return lts_v2_band( $inner, 'forest', 'lts-quote' );
}

function lts_v2_cta( $title, $text, $buttons ) {
    $inner = lts_v2_h( $title )
        . lts_v2_p( esc_html( $text ) )
        . lts_v2_buttons( $buttons );
    return lts_v2_band( $inner, 'forest', 'lts-cta' );
}

function lts_v2_contact_card( $label, $title, $value, $note, $link, $href ) {
    $inner = lts_v2_eyebrow( $label )
        . lts_v2_h( $title, 3, 'lts-contact-card__title' )
        . lts_v2_p( esc_html( $value ), 'lts-contact-card__value' )
        . ( $note ? lts_v2_p( esc_html( $note ), 'lts-contact-card__note' ) : '' )
        . lts_v2_p( '<a href="' . esc_url( $href ) . '">' . esc_html( $link ) . '</a>', 'lts-link' );
    return lts_v2_group( 'lts-contact-card', $inner );
}

function lts_v2_faq( $question, $answer ) {
    return '<!-- wp:details {"className":"lts-faq"} --><details class="wp-block-details lts-faq"><summary>' . esc_html( $question ) . '</summary>'
        . lts_v2_p( esc_html( $answer ) )
        . '</details><!-- /wp:details -->';
}

function lts_v2_tr( $cells, $header = false ) {
    $tag = $header ? 'th' : 'td';
    $out = '<tr>';
    foreach ( $cells as $cell ) {
        $out .= '<' . $tag . '>' . esc_html( $cell ) . '</' . $tag . '>';
    }
    return $out . '</tr>';
}

function lts_v2_hours_table( $rows ) {
    $out = '<table class="lts-hours"><tbody>';
    foreach ( $rows as $row ) {
        $out .= '<tr><th>' . esc_html( $row[0] ) . '</th><td>' . esc_html( $row[1] ) . '</td></tr>';
    }
    return $out . '</tbody></table>';
}

/* -------------------------------------------------------------------------
 * Build
 * ---------------------------------------------------------------------- */

add_action( 'init', function () {
    if ( get_option( 'lts_pages_v2_done' ) ) {
        return;
    }
    if ( ! function_exists( 'pll_set_post_language' ) || ! function_exists( 'pll_save_post_translations' ) ) {
        return;
    }
    $slugs = pll_languages_list();
    if ( ! is_array( $slugs ) || ! in_array( 'ar', $slugs, true ) || ! in_array( 'en', $slugs, true ) ) {
        return;
    }

    $pages = [];

    /* =====================================================================
     * HOME
     * ================================================================== */
    $pages['home'] = [
        'ar' => [
            'title'   => 'الرئيسية',
            'slug'    => 'home-ar',
            'content' => lts_v2_group(
                'lts-hero',
                lts_v2_group(
                    'lts-hero__inner',
                    lts_v2_eyebrow( 'مدارس لؤلؤة طارق · طبربور، عمّان', true )
                    . lts_v2_h( 'بدايةٌ دافئة، وتعليمٌ يبني الثقة', 1, 'lts-hero__title' )
                    . lts_v2_p( 'مجتمع تعليمي في قلب طبربور يرافق الطفل من رياض الأطفال إلى المرحلة الأساسية: رعاية قريبة، وتعليم متوازن، ويوم مدرسي يحبّه الطفل.', 'lts-hero__lede' )
                    . lts_v2_group( 'lts-hero__actions', lts_v2_buttons( [
                        [ 'قدّم طلب الالتحاق', '/admissions-ar/', 'primary' ],
                        [ 'احجز زيارة', '/contact-ar/', 'ghost' ],
                    ] ) )
                    . lts_v2_group(
                        'lts-facts',
                        lts_v2_p( '<strong>المراحل</strong>رياض الأطفال والمرحلة الأساسية', 'lts-fact' )
                        . lts_v2_p( '<strong>الموقع</strong>طبربور، عمّان', 'lts-fact' )
                        . lts_v2_p( '<strong>التواصل</strong>هاتف وواتساب مباشر', 'lts-fact' )
                    )
                )
            )
            . lts_v2_section(
                '',
                '',
                '',
                lts_v2_split(
                    'من نحن',
                    'بيئة تشبه البيت، وتوقّعات عالية بلطف',
                    lts_v2_prose( [
                        'نؤمن أن التعلّم يبدأ بالشعور بالأمان. في مدارس لؤلؤة طارق نبني علاقة قريبة بين المعلّم والطالب والأسرة، وننظّم يوم الطفل ليجمع المعرفة واللعب والمساحة الكافية للسؤال.',
                        'نعمل على أساس واضح: مهارات لغوية وحسابية متينة، واهتمام حقيقي بشخصية الطفل وسلوكه، وتواصل منتظم مع الأهل يبقي الجميع في الصورة.',
                    ] )
                    . lts_v2_p( '<a href="/about-ar/">تعرّف على المدرسة</a>', 'lts-link' )
                )
            )
            . lts_v2_band(
                lts_v2_section(
                    'المراحل التعليمية',
                    'مسار متكامل من الروضة إلى الأساسية',
                    'مرحلتان، وهدف واحد: طفل واثق يحب المدرسة.',
                    lts_v2_programs( [
                        [ 'رياض الأطفال', 'بداية هادئة تبني علاقة إيجابية مع المدرسة عبر اللعب الهادف والقصص والأنشطة الحسّية.', [ 'لغة وتواصل ومفاهيم أولى', 'مهارات اجتماعية واستقلالية', 'متابعة يومية لكل طفل' ], 'عن رياض الأطفال', '/kindergarten-ar/' ],
                        [ 'المرحلة الأساسية', 'أساس أكاديمي متين مع اهتمام بالقيم والمهارات، وخطوات واضحة لقياس التقدّم.', [ 'عربية وإنجليزية ورياضيات وعلوم', 'تقييم مستمر وتواصل مع الأسرة', 'دعم فردي حسب الحاجة' ], 'عن المرحلة الأساسية', '/primary-ar/' ],
                        [ 'حياة الطالب', 'أنشطة وفعاليات تصنع ذكريات المدرسة وتبني الثقة والانتماء.', [ 'أنشطة صفية ولا صفية', 'فعاليات موسمية للأسرة المدرسية', 'بيئة داعمة ومتابعة سلوكية' ], 'عن حياة الطالب', '/student-life-ar/' ],
                    ] ),
                    'lts-section--flush'
                )
            )
            . lts_v2_quote(
                'نريد لكل طفل أن يخرج من صفوفنا وهو يعرف كيف يفكّر، وكيف يسأل، وكيف يعتني بغيره.',
                'إدارة مدارس لؤلؤة طارق'
            )
            . lts_v2_section(
                '',
                '',
                '',
                lts_v2_split(
                    'لماذا نحن',
                    'تفاصيل صغيرة تصنع فرقاً كبيراً',
                    lts_v2_features( [
                        [ 'رعاية قريبة', 'علاقة مباشرة بين المعلّم والطالب والأسرة، وانتباه لتفاصيل كل طفل.' ],
                        [ 'بيئة آمنة ومنظّمة', 'إجراءات واضحة لسلامة الطالب، ومساحة مدرسية مرتّبة تساعد على التركيز.' ],
                        [ 'تواصل واضح', 'متابعة دورية مع الأهل، وقنوات مباشرة للاستفسار بلا تعقيد.' ],
                        [ 'تعلّم متوازن', 'تحصيل أكاديمي، وقيم، ومهارات، ومساحة للطفل ليكون طفلاً.' ],
                    ] )
                )
            )
            . lts_v2_cta(
                'التسجيل مفتوح للعام الدراسي القادم',
                'ابدأ بخطوة صغيرة: احجز زيارة أو راسلنا على واتساب، وسنرشدك خلال خطوات التسجيل.',
                [
                    [ 'ابدأ طلب الالتحاق', '/admissions-ar/', 'primary' ],
                    [ 'الرسوم الدراسية', '/fees-ar/', 'ghost' ],
                ]
            ),
        ],
        'en' => [
            'title'   => 'Home',
            'slug'    => 'home',
            'content' => lts_v2_group(
                'lts-hero',
                lts_v2_group(
                    'lts-hero__inner',
                    lts_v2_eyebrow( 'Luolouat Tariq Schools · Tabarbour, Amman', true )
                    . lts_v2_h( 'A warm start. A confident future.', 1, 'lts-hero__title' )
                    . lts_v2_p( 'A learning community in the heart of Tabarbour, walking with each child from kindergarten through primary — close care, balanced teaching, and a school day children enjoy.', 'lts-hero__lede' )
                    . lts_v2_group( 'lts-hero__actions', lts_v2_buttons( [
                        [ 'Apply for admission', '/en/admissions/', 'primary' ],
                        [ 'Book a visit', '/en/contact/', 'ghost' ],
                    ] ) )
                    . lts_v2_group(
                        'lts-facts',
                        lts_v2_p( '<strong>Stages</strong>Kindergarten and Primary', 'lts-fact' )
                        . lts_v2_p( '<strong>Location</strong>Tabarbour, Amman', 'lts-fact' )
                        . lts_v2_p( '<strong>Contact</strong>Phone and WhatsApp', 'lts-fact' )
                    )
                )
            )
            . lts_v2_section(
                '',
                '',
                '',
                lts_v2_split(
                    'About us',
                    'A place that feels like home, with expectations held kindly',
                    lts_v2_prose( [
                        'Learning starts with feeling safe. At Luolouat Tariq Schools we build a close relationship between teacher, child, and family, and we shape the school day so it holds knowledge, play, and room to ask.',
                        'Our foundation is clear: solid language and numeracy skills, real attention to each child’s character and habits, and regular communication that keeps families in the picture.',
                    ] )
                    . lts_v2_p( '<a href="/en/about/">Meet the school</a>', 'lts-link' )
                )
            )
            . lts_v2_band(
                lts_v2_section(
                    'Our stages',
                    'One path, from kindergarten to primary',
                    'Two stages, one goal: a confident child who likes school.',
                    lts_v2_programs( [
                        [ 'Kindergarten', 'A calm start that builds a positive relationship with school through purposeful play, stories, and hands-on activity.', [ 'Language and early concepts', 'Social skills and independence', 'Daily attention to each child' ], 'About kindergarten', '/en/kindergarten/' ],
                        [ 'Primary school', 'A strong academic base with attention to values and skills, and clear steps for measuring progress.', [ 'Arabic, English, maths, science', 'Ongoing assessment and family contact', 'Individual support when needed' ], 'About primary', '/en/primary/' ],
                        [ 'Student life', 'Activities and events that create school memories and build confidence and belonging.', [ 'Classroom and after-school activities', 'Seasonal events for the school family', 'A supportive, guided environment' ], 'About student life', '/en/student-life/' ],
                    ] ),
                    'lts-section--flush'
                )
            )
            . lts_v2_quote(
                'We want every child to leave our classrooms knowing how to think, how to ask, and how to care for others.',
                'School leadership'
            )
            . lts_v2_section(
                '',
                '',
                '',
                lts_v2_split(
                    'Why us',
                    'Small details that make a real difference',
                    lts_v2_features( [
                        [ 'Close care', 'A direct relationship between teacher, child, and family, with attention to each child’s details.' ],
                        [ 'A safe, ordered campus', 'Clear routines for student safety and a calm, organised space that helps children focus.' ],
                        [ 'Clear communication', 'Regular updates for families and direct channels for questions, without friction.' ],
                        [ 'Balanced learning', 'Academics, values, skills — and room for a child to still be a child.' ],
                    ] )
                )
            )
            . lts_v2_cta(
                'Admissions are open for the coming year',
                'Start with one small step: book a visit or message us on WhatsApp, and we will walk you through the process.',
                [
                    [ 'Start an application', '/en/admissions/', 'primary' ],
                    [ 'Tuition fees', '/en/fees/', 'ghost' ],
                ]
            ),
        ],
    ];

    /* =====================================================================
     * ABOUT
     * ================================================================== */
    $pages['about'] = [
        'ar' => [
            'title'   => 'من نحن',
            'slug'    => 'about-ar',
            'content' => lts_v2_pagehead( 'من نحن', 'مدرسة في طبربور، عمّان، تجمع بين دفء المجتمع الصغير ووضوح الهدف التعليمي.', 'مدارس لؤلؤة طارق' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'نبذة',
                        'مدرسة صغيرة باهتمام كبير',
                        lts_v2_prose( [
                            'مدارس لؤلؤة طارق مجتمع تعليمي يخدم عائلات طبربور والمناطق المجاورة. نرافق الطالب من رياض الأطفال حتى نهاية المرحلة الأساسية، ونحرص أن يكون كل عام دراسي خطوة واضحة إلى الأمام.',
                            'نرى التعليم مسؤولية مشتركة: المدرسة تقدّم البنية والخبرة، والأسرة تقدّم الدعم والمتابعة، والطفل يشارك بالفضول والجهد. هذا الثلاثي هو ما يجعل التقدّم ممكناً.',
                        ] )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'قيمنا',
                        'ثلاث قيم تقود قراراتنا اليومية',
                        '',
                        lts_v2_grid( [
                            lts_v2_card( 'الاحترام', 'نتعامل بلطف ومسؤولية، ونعلّم الطالب أن يحترم نفسه وغيره والمساحة المشتركة.' ),
                            lts_v2_card( 'الفضول', 'نشجّع السؤال والمحاولة والخطأ الآمن، لأن التعلّم الحقيقي يبدأ من فضول حقيقي.' ),
                            lts_v2_card( 'الشراكة', 'نبقي الأهل في الصورة، ونبني معهم خطة واضحة لكل طفل عند الحاجة.' ),
                        ] )
                    )
                )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'كلمة الإدارة',
                        'رسالتنا لكم',
                        lts_v2_prose( [
                            'نريد أن يشعر كل طفل بأنه معروف في مدرسته، لا مجرد رقم في صف. هذا الشعور هو ما يجعله يجرّب، ويسأل، ويخطئ، ثم ينجح.',
                            'نعمل مع الأهل لا عليهم. عندما تتشارك المدرسة والأسرة التوقعات نفسها، يصبح تقدّم الطفل أسرع وأهدأ.',
                        ] )
                        . lts_v2_note( 'نص توضيحي — يُستبدل بكلمة المدير/ة المعتمدة.' )
                    )
                )
                . lts_v2_cta(
                    'تعرّف علينا عن قرب',
                    'أفضل طريقة لمعرفة المدرسة هي زيارتها. نرحّب بكم في أي وقت خلال ساعات الدوام.',
                    [
                        [ 'احجز زيارة', '/contact-ar/', 'primary' ],
                        [ 'المراحل التعليمية', '/kindergarten-ar/', 'ghost' ],
                    ]
                ),
        ],
        'en' => [
            'title'   => 'About Us',
            'slug'    => 'about',
            'content' => lts_v2_pagehead( 'About Us', 'A school in Tabarbour, Amman, that pairs the warmth of a small community with a clear educational purpose.', 'Luolouat Tariq Schools' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'Overview',
                        'A small school with close attention',
                        lts_v2_prose( [
                            'Luolouat Tariq Schools serves families in Tabarbour and nearby neighbourhoods. We walk with students from kindergarten to the end of primary, and we make sure each year is a clear step forward.',
                            'We see education as shared work: the school brings structure and expertise, the family brings support and follow-through, and the child brings curiosity and effort. That triangle is what makes progress possible.',
                        ] )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'Our values',
                        'Three values that guide daily decisions',
                        '',
                        lts_v2_grid( [
                            lts_v2_card( 'Respect', 'We act with kindness and responsibility, and we teach students to respect themselves, others, and shared space.' ),
                            lts_v2_card( 'Curiosity', 'We encourage questions, attempts, and safe mistakes, because real learning starts with real curiosity.' ),
                            lts_v2_card( 'Partnership', 'We keep families in the picture and build a clear plan with them whenever a child needs one.' ),
                        ] )
                    )
                )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'From leadership',
                        'A word from the school',
                        lts_v2_prose( [
                            'We want every child to feel known at school, not like a number in a classroom. That feeling is what lets a child try, ask, make mistakes, and then succeed.',
                            'We work with families, not around them. When home and school share the same expectations, progress comes faster and calmer.',
                        ] )
                        . lts_v2_note( 'Placeholder — to be replaced with the approved message from the principal.' )
                    )
                )
                . lts_v2_cta(
                    'See the school for yourself',
                    'The best way to understand a school is to visit it. You are welcome during school hours.',
                    [
                        [ 'Book a visit', '/en/contact/', 'primary' ],
                        [ 'Our stages', '/en/kindergarten/', 'ghost' ],
                    ]
                ),
        ],
    ];

    /* =====================================================================
     * KINDERGARTEN
     * ================================================================== */
    $pages['kindergarten'] = [
        'ar' => [
            'title'   => 'رياض الأطفال',
            'slug'    => 'kindergarten-ar',
            'content' => lts_v2_pagehead( 'رياض الأطفال', 'بداية دافئة تبني حب المدرسة، وتضع الأساس للمهارات الأولى.', 'المراحل التعليمية' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'نظرة عامة',
                        'أول خطوة تُحسَن صنعها',
                        lts_v2_prose( [
                            'في رياض الأطفال نمنح الطفل وقتاً ليعتاد على المدرسة، ويبني علاقة ثقة مع معلّمته وأصدقائه. الأنشطة قصيرة ومتنوعة، واللعب جزء أساسي من التعلم لا مكافأة عليه.',
                            'نركّز على المهارات التي يحتاجها الطفل في الصف الأول: الاستماع، والتعبير، والانتظام في الحلقة، والعناية بأدواته، والعمل مع غيره.',
                        ] )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'ماذا يتعلم الطفل؟',
                        'ثلاثة محاور في كل يوم',
                        '',
                        lts_v2_features( [
                            [ 'اللغة والتواصل', 'قصص يومية، حروف وأصوات، وتعبير عن الأفكار والمشاعر بجمل واضحة.' ],
                            [ 'المفاهيم الأولى', 'أرقام وأشكال وأنماط عبر أنشطة حسّية وألعاب تناسب عمر الطفل.' ],
                            [ 'المهارات الاجتماعية', 'المشاركة، والانتظار، والاستقلالية، والاعتناء بالمساحة المشتركة.' ],
                        ] )
                    )
                )
                . lts_v2_section(
                    'برنامج اليوم',
                    'كيف يبدو يوم الطفل؟',
                    '',
                    lts_v2_steps( [
                        [ 'الوصول واللعب الحر', 'استقبال هادئ، ولعب يساعد الطفل على الانتقال من البيت إلى المدرسة.' ],
                        [ 'الحلقة الصباحية', 'تحية، وتاريخ اليوم، وقصة قصيرة تجمع الصف وتضبط الإيقاع.' ],
                        [ 'نشاط لغوي أو حسّي', 'عمل موجّه على الحروف أو الأرقام مع مساحة للتجربة.' ],
                        [ 'استراحة وغداء', 'وقت للطعام والراحة والنظافة الشخصية مع متابعة المعلّمة.' ],
                        [ 'لعب خارجي وقصة ختام', 'تفريغ طاقة، ثم قصة تهدئة قبل العودة إلى البيت.' ],
                    ] )
                    . lts_v2_note( 'الفئة العمرية ومواعيد الدوام التفصيلية تُعتمد من إدارة المدرسة.' )
                )
                . lts_v2_cta(
                    'هل طفلكم جاهز للروضة؟',
                    'راسلونا على واتساب أو احجزوا زيارة، وسنوضّح لكم المقاعد المتاحة وخطوات التسجيل.',
                    [
                        [ 'اسأل عن التسجيل', '/admissions-ar/', 'primary' ],
                        [ 'احجز زيارة', '/contact-ar/', 'ghost' ],
                    ]
                ),
        ],
        'en' => [
            'title'   => 'Kindergarten',
            'slug'    => 'kindergarten',
            'content' => lts_v2_pagehead( 'Kindergarten', 'A warm start that builds a love of school and lays the foundation for first skills.', 'Our stages' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'Overview',
                        'The first step, done well',
                        lts_v2_prose( [
                            'In kindergarten we give children time to settle, and to build trust with their teacher and friends. Activities are short and varied, and play is part of learning — not a reward for it.',
                            'We focus on what a child needs for Grade 1: listening, expressing ideas, taking part in circle time, caring for their own things, and working alongside others.',
                        ] )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'What children learn',
                        'Three threads, every day',
                        '',
                        lts_v2_features( [
                            [ 'Language and communication', 'Daily stories, letters and sounds, and practice putting ideas and feelings into clear sentences.' ],
                            [ 'Early concepts', 'Numbers, shapes, and patterns through hands-on activities and age-appropriate games.' ],
                            [ 'Social skills', 'Sharing, waiting, independence, and caring for shared space.' ],
                        ] )
                    )
                )
                . lts_v2_section(
                    'The day',
                    'What a child’s day looks like',
                    '',
                    lts_v2_steps( [
                        [ 'Arrival and free play', 'A calm welcome, and play that helps the child move from home to school.' ],
                        [ 'Morning circle', 'A greeting, the date, and a short story that brings the class together.' ],
                        [ 'Language or hands-on activity', 'Guided work on letters or numbers, with room to try.' ],
                        [ 'Break and lunch', 'Time to eat, rest, and take care of themselves, with the teacher close by.' ],
                        [ 'Outdoor play and closing story', 'Energy out, then a calming story before going home.' ],
                    ] )
                    . lts_v2_note( 'Age range and detailed hours are confirmed by the school office.' )
                )
                . lts_v2_cta(
                    'Is your child ready for kindergarten?',
                    'Message us on WhatsApp or book a visit, and we will explain available places and the admissions steps.',
                    [
                        [ 'Ask about admissions', '/en/admissions/', 'primary' ],
                        [ 'Book a visit', '/en/contact/', 'ghost' ],
                    ]
                ),
        ],
    ];

    /* =====================================================================
     * PRIMARY
     * ================================================================== */
    $pages['primary'] = [
        'ar' => [
            'title'   => 'المرحلة الأساسية',
            'slug'    => 'primary-ar',
            'content' => lts_v2_pagehead( 'المرحلة الأساسية', 'أساس أكاديمي متين، وشخصية تتشكّل بثبات.', 'المراحل التعليمية' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'نظرة عامة',
                        'مرحلة تبني المعرفة والاعتماد على النفس',
                        lts_v2_prose( [
                            'في المرحلة الأساسية ينتقل الطفل من التعلّم باللعب إلى التعلّم المنظّم. نبني المهارات الأساسية في اللغة والرياضيات والعلوم، ونعلّمه كيف ينظّم وقته ويتحمّل مسؤولية عمله.',
                            'لا نترك التقدّم للحظ. لدينا نقاط تقييم واضحة، وتواصل منتظم مع الأهل، وخطة دعم عندما يحتاج الطالب وقتاً إضافياً في مهارة معينة.',
                        ] )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'محاور التعلّم',
                        'ثلاثة محاور أساسية',
                        '',
                        lts_v2_grid( [
                            lts_v2_card( 'اللغات', 'العربية والإنجليزية: قراءة وكتابة وتعبير شفهي، بخطوات متدرجة وممارسة يومية.' ),
                            lts_v2_card( 'الرياضيات والعلوم', 'فهم للمفاهيم قبل الحفظ، وتطبيق عملي يربط الدرس بالحياة.' ),
                            lts_v2_card( 'القيم والمهارات', 'المسؤولية، والتعاون، والتفكير النقدي، والاعتناء بالآخرين.' ),
                        ] )
                    )
                )
                . lts_v2_section(
                    'المتابعة',
                    'كيف نتابع تقدّم الطالب؟',
                    '',
                    lts_v2_features( [
                        [ 'تقييم مستمر', 'أعمال صفية واختبارات قصيرة تعطي صورة حقيقية عن التقدّم، لا صورة يوم واحد.' ],
                        [ 'تواصل مع الأسرة', 'تقارير دورية، وملاحظات واضحة عن نقاط القوة وما يحتاج إلى عمل.' ],
                        [ 'دعم فردي', 'مجموعات صغيرة أو وقت إضافي للطالب الذي يحتاج دعماً في مهارة محددة.' ],
                    ] )
                    . lts_v2_note( 'الصفوف والشعب المتاحة تُعتمد من إدارة المدرسة.' )
                )
                . lts_v2_cta(
                    'انتقل إلى المرحلة الأساسية بثقة',
                    'نسعد بالإجابة عن أسئلتكم حول الصفوف المتاحة والمستندات المطلوبة.',
                    [
                        [ 'ابدأ طلب الالتحاق', '/admissions-ar/', 'primary' ],
                        [ 'الرسوم الدراسية', '/fees-ar/', 'ghost' ],
                    ]
                ),
        ],
        'en' => [
            'title'   => 'Primary School',
            'slug'    => 'primary',
            'content' => lts_v2_pagehead( 'Primary School', 'A strong academic base, and a character that takes shape with steadiness.', 'Our stages' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'Overview',
                        'Building knowledge and independence',
                        lts_v2_prose( [
                            'In primary, children move from learning through play to structured learning. We build core skills in language, maths, and science, and teach students how to organise their time and take responsibility for their work.',
                            'Progress is not left to chance. We have clear assessment points, regular contact with families, and a support plan when a student needs more time on a particular skill.',
                        ] )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'Learning areas',
                        'Three core areas',
                        '',
                        lts_v2_grid( [
                            lts_v2_card( 'Languages', 'Arabic and English: reading, writing, and speaking, in graded steps with daily practice.' ),
                            lts_v2_card( 'Maths and science', 'Understanding concepts before memorising, with practical work that links lessons to life.' ),
                            lts_v2_card( 'Values and skills', 'Responsibility, collaboration, critical thinking, and care for others.' ),
                        ] )
                    )
                )
                . lts_v2_section(
                    'Follow-up',
                    'How we track progress',
                    '',
                    lts_v2_features( [
                        [ 'Ongoing assessment', 'Classwork and short checks that show real progress, not a single day’s result.' ],
                        [ 'Family communication', 'Regular reports, and clear notes on strengths and on what needs work.' ],
                        [ 'Individual support', 'Small groups or extra time for a student who needs help with a specific skill.' ],
                    ] )
                    . lts_v2_note( 'Available grades and sections are confirmed by the school office.' )
                )
                . lts_v2_cta(
                    'Move into primary with confidence',
                    'We are happy to answer questions about available grades and required documents.',
                    [
                        [ 'Start an application', '/en/admissions/', 'primary' ],
                        [ 'Tuition fees', '/en/fees/', 'ghost' ],
                    ]
                ),
        ],
    ];

    /* =====================================================================
     * ACADEMICS
     * ================================================================== */
    $pages['academics'] = [
        'ar' => [
            'title'   => 'الأكاديميات',
            'slug'    => 'academics-ar',
            'content' => lts_v2_pagehead( 'الأكاديميات', 'منهج متوازن، وطريقة تدريس تُشرك الطالب في الدرس.', 'التعليم' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'منهجنا',
                        'الفهم أولاً، ثم الحفظ',
                        lts_v2_prose( [
                            'نبني الدرس على الفهم: نبدأ من سؤال أو مثال قريب من حياة الطفل، ثم نصل إلى القاعدة، ثم نطبّقها. الحفظ يأتي بعد الفهم، لا بدلاً عنه.',
                            'نوازن بين المواد الأساسية والمهارات الحياتية، لأن الطالب يحتاج الاثنين: نتيجة جيدة، وقدرة على التعامل مع الناس والمواقف.',
                        ] )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'المواد',
                        'ما يتعلمه الطالب',
                        '',
                        lts_v2_grid( [
                            lts_v2_card( 'اللغة العربية', 'قراءة وفهم، تعبير كتابي، وقواعد تُبنى تدريجياً مع ممارسة يومية.' ),
                            lts_v2_card( 'اللغة الإنجليزية', 'أساس متين في المفردات والقراءة والتعبير، بمنهج يناسب كل مرحلة.' ),
                            lts_v2_card( 'الرياضيات والعلوم', 'مفاهيم واضحة، وحل مسائل، وتجارب عملية تنمّي التفكير.' ),
                            lts_v2_card( 'القيم والمهارات', 'احترام، مسؤولية، تعاون، وتفكير نقدي ضمن الحياة اليومية للمدرسة.' ),
                        ] )
                    )
                )
                . lts_v2_section(
                    'التدريس',
                    'كيف نتعلّم في الصف؟',
                    '',
                    lts_v2_features( [
                        [ 'تعلّم نشط', 'أنشطة قصيرة تُشرك الطالب في الدرس بدل الاستماع فقط.' ],
                        [ 'تقييم واضح', 'معايير معروفة للطالب والأهل، وملاحظات محددة لا درجات بلا شرح.' ],
                        [ 'متابعة فردية', 'انتباه لمستوى كل طالب، ودعم إضافي عند الحاجة.' ],
                    ] )
                    . lts_v2_note( 'تفاصيل المنهج المعتمد والكتب تُستكمل من إدارة المدرسة.' )
                )
                . lts_v2_cta(
                    'أسئلة عن المنهج؟',
                    'نوضّح لكم المواد وطريقة التدريس عند الزيارة أو عبر واتساب.',
                    [
                        [ 'تواصل معنا', '/contact-ar/', 'primary' ],
                        [ 'حياة الطالب', '/student-life-ar/', 'ghost' ],
                    ]
                ),
        ],
        'en' => [
            'title'   => 'Academics',
            'slug'    => 'academics',
            'content' => lts_v2_pagehead( 'Academics', 'A balanced curriculum, and teaching that brings students into the lesson.', 'Teaching' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'Our approach',
                        'Understanding first, then memory',
                        lts_v2_prose( [
                            'We build lessons on understanding: start from a question or an example close to a child’s life, arrive at the rule, then apply it. Memory comes after understanding, not instead of it.',
                            'We balance core subjects with life skills, because a student needs both: a good result, and the ability to work with people and situations.',
                        ] )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'Subjects',
                        'What students learn',
                        '',
                        lts_v2_grid( [
                            lts_v2_card( 'Arabic', 'Reading and comprehension, written expression, and grammar built gradually with daily practice.' ),
                            lts_v2_card( 'English', 'A solid base in vocabulary, reading, and expression, with a curriculum suited to each stage.' ),
                            lts_v2_card( 'Maths and science', 'Clear concepts, problem solving, and practical experiments that build thinking.' ),
                            lts_v2_card( 'Values and skills', 'Respect, responsibility, collaboration, and critical thinking within the school day.' ),
                        ] )
                    )
                )
                . lts_v2_section(
                    'Teaching',
                    'How we learn in class',
                    '',
                    lts_v2_features( [
                        [ 'Active learning', 'Short activities that involve students in the lesson rather than only listening.' ],
                        [ 'Clear assessment', 'Criteria students and families understand, and specific notes rather than unexplained marks.' ],
                        [ 'Individual follow-up', 'Attention to each student’s level, with extra support when needed.' ],
                    ] )
                    . lts_v2_note( 'Approved curriculum and textbook details will be completed by the school office.' )
                )
                . lts_v2_cta(
                    'Questions about the curriculum?',
                    'We are happy to explain subjects and teaching during a visit or over WhatsApp.',
                    [
                        [ 'Contact us', '/en/contact/', 'primary' ],
                        [ 'Student life', '/en/student-life/', 'ghost' ],
                    ]
                ),
        ],
    ];

    /* =====================================================================
     * STUDENT LIFE
     * ================================================================== */
    $pages['student-life'] = [
        'ar' => [
            'title'   => 'حياة الطالب',
            'slug'    => 'student-life-ar',
            'content' => lts_v2_pagehead( 'حياة الطالب', 'المدرسة ليست حصصاً فقط؛ إنها مكان يصنع ذكريات.', 'خارج الصف' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'نظرة عامة',
                        'التعلّم يحدث خارج الصف أيضاً',
                        lts_v2_prose( [
                            'نؤمن أن الأنشطة ليست إضافة تجميلية. من خلالها يتعلّم الطالب التعاون، وتنظيم الوقت، والظهور أمام الآخرين، واكتشاف شيء يحبه.',
                            'نحرص أن يجد كل طالب مكانه: من يحب الرياضة، ومن يحب القراءة، ومن يحب العمل اليدوي أو المسرح أو النشاط العام.',
                        ] )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'الأنشطة',
                        'ماذا يحدث في المدرسة؟',
                        '',
                        lts_v2_grid( [
                            lts_v2_card( 'أنشطة صفية ولا صفية', 'برامج متنوعة خلال العام تنمّي المواهب وتمنح الطالب تجربة خارج الكتاب.' ),
                            lts_v2_card( 'فعاليات موسمية', 'احتفالات ومناسبات تجمع الطلاب والأهل وتصنع ذكريات المدرسة.' ),
                            lts_v2_card( 'الإرشاد والدعم', 'متابعة سلوكية وإرشاد يعزّز الثقة والانتماء ويحمي العلاقات داخل الصف.' ),
                        ] )
                    )
                )
                . lts_v2_section(
                    'اليوم المدرسي',
                    'إيقاع يوم متوازن',
                    '',
                    lts_v2_steps( [
                        [ 'صباح منظّم', 'وصول وترحيب، ثم طابور وحصص أساسية والطالب في أفضل حالاته.' ],
                        [ 'حصص أساسية', 'تركيز على اللغة والرياضيات والعلوم في الفترة الأكثر نشاطاً.' ],
                        [ 'استراحة ونشاط', 'طعام، حركة، ونشاط جماعي يخفف الضغط ويعيد الطاقة.' ],
                        [ 'ختام ومتابعة', 'مراجعة سريعة، وتنظيم الواجب، وملاحظات المعلّم عند الحاجة.' ],
                    ] )
                )
                . lts_v2_cta(
                    'تعالوا وشاهدوا الحياة في المدرسة',
                    'الزيارة تعطيكم صورة حقيقية عن يوم الطالب أكثر من أي وصف.',
                    [
                        [ 'احجز زيارة', '/contact-ar/', 'primary' ],
                        [ 'المراحل التعليمية', '/primary-ar/', 'ghost' ],
                    ]
                ),
        ],
        'en' => [
            'title'   => 'Student Life',
            'slug'    => 'student-life',
            'content' => lts_v2_pagehead( 'Student Life', 'School is not only lessons. It is a place that makes memories.', 'Beyond the classroom' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'Overview',
                        'Learning happens outside the classroom too',
                        lts_v2_prose( [
                            'Activities are not decoration. Through them, students learn to collaborate, organise time, stand in front of others, and discover something they love.',
                            'We make sure every student finds a place: the one who loves sport, the one who loves reading, and the one who loves making, acting, or leading.',
                        ] )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'Activities',
                        'What happens at school',
                        '',
                        lts_v2_grid( [
                            lts_v2_card( 'Classroom and after-school activities', 'Programmes across the year that grow talents and give students an experience beyond the textbook.' ),
                            lts_v2_card( 'Seasonal events', 'Celebrations that bring students and families together and create school memories.' ),
                            lts_v2_card( 'Guidance and support', 'Behaviour follow-up and guidance that build confidence and belonging, and protect relationships in class.' ),
                        ] )
                    )
                )
                . lts_v2_section(
                    'The school day',
                    'A balanced rhythm',
                    '',
                    lts_v2_steps( [
                        [ 'An ordered morning', 'Arrival and welcome, then assembly and core lessons while students are at their best.' ],
                        [ 'Core lessons', 'Focus on language, maths, and science in the most active part of the day.' ],
                        [ 'Break and activity', 'Food, movement, and a group activity that releases pressure and restores energy.' ],
                        [ 'Close and follow-up', 'A quick review, homework organisation, and teacher notes when needed.' ],
                    ] )
                )
                . lts_v2_cta(
                    'Come and see school life',
                    'A visit gives you a truer picture of a student’s day than any description.',
                    [
                        [ 'Book a visit', '/en/contact/', 'primary' ],
                        [ 'Our stages', '/en/primary/', 'ghost' ],
                    ]
                ),
        ],
    ];

    /* =====================================================================
     * ADMISSIONS
     * ================================================================== */
    $pages['admissions'] = [
        'ar' => [
            'title'   => 'القبول والتسجيل',
            'slug'    => 'admissions-ar',
            'content' => lts_v2_pagehead( 'القبول والتسجيل', 'خطوات واضحة، ودعم في كل مرحلة.', 'انضم إلينا' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'نظرة عامة',
                        'التسجيل يبدأ بمحادثة قصيرة',
                        lts_v2_prose( [
                            'لا نحتاج إجراءات معقّدة. راسلونا أو اتصلوا بنا، وسنوضّح المقاعد المتاحة في الصف المطلوب، والرسوم، والمستندات، وموعد الزيارة.',
                            'نفضّل أن يزور الطفل المدرسة قبل التسجيل، ليرى المكان ويشعر به. الزيارة لا تلزم، لكنها تساعد الجميع على اتخاذ قرار مرتاح.',
                        ] )
                        . lts_v2_note( 'المواعيد والمستندات النهائية تُعتمد من إدارة المدرسة.' )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'خطوات التسجيل',
                        'من أول رسالة إلى مقعد مؤكد',
                        '',
                        lts_v2_steps( [
                            [ 'تواصل معنا', 'واتساب أو هاتف أو بريد إلكتروني. اسأل عن الصف والمقاعد المتاحة.' ],
                            [ 'زيارة المدرسة', 'تعريف بالبيئة الصفية، ولقاء قصير مع المسؤول عن التسجيل.' ],
                            [ 'تقديم الطلب', 'تعبئة نموذج التسجيل وإرفاق المستندات المطلوبة.' ],
                            [ 'تأكيد التسجيل', 'مراجعة الطلب، وتسديد الرسوم، وتثبيت المقعد.' ],
                        ] )
                    )
                )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'المستندات',
                        'ما تحتاج تجهيزه',
                        lts_v2_list( [
                            'صورة عن شهادة ميلاد الطالب.',
                            'صورة عن هوية ولي الأمر.',
                            'كشف علامات آخر سنة دراسية، إن وجد.',
                            'صور شخصية حديثة للطالب.',
                            'شهادة التحصينات، إن كانت مطلوبة.',
                        ] )
                        . lts_v2_note( 'تختلف المستندات حسب الصف. يُرجى تأكيد القائمة عند التواصل.' )
                    )
                )
                . lts_v2_section(
                    'أسئلة متكررة',
                    'أسئلة تصلنا كثيراً',
                    '',
                    lts_v2_faq( 'متى يفتح التسجيل؟', 'يُعلن موعد التسجيل لكل عام دراسي. تواصل معنا على واتساب للتأكد من الموعد الحالي والمقاعد المتاحة.' )
                    . lts_v2_faq( 'هل يوجد اختبار قبول؟', 'قد يُطلب لقاء تعريفي أو تقييم بسيط حسب الصف. تُحدد التفاصيل عند التواصل مع الإدارة.' )
                    . lts_v2_faq( 'هل تتوفر مواصلات؟', 'تُحدد خدمة المواصلات حسب المنطقة وعدد الطلبات. اسأل الإدارة عند التسجيل.' )
                    . lts_v2_faq( 'كيف تُدفع الرسوم؟', 'تُعرض تفاصيل الرسوم وطرق الدفع في صفحة الرسوم، ويُعتمد الجدول النهائي من الإدارة.' )
                )
                . lts_v2_cta(
                    'جاهز للبدء؟',
                    'أرسل لنا رسالة على واتساب فيها اسم الطالب والصف المطلوب، وسنكمل معك الباقي.',
                    [
                        [ 'راسلنا على واتساب', 'https://wa.me/962796040713', 'primary' ],
                        [ 'الرسوم الدراسية', '/fees-ar/', 'ghost' ],
                    ]
                ),
        ],
        'en' => [
            'title'   => 'Admissions',
            'slug'    => 'admissions',
            'content' => lts_v2_pagehead( 'Admissions', 'Clear steps, with support at every stage.', 'Join us' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'Overview',
                        'Admissions start with a short conversation',
                        lts_v2_prose( [
                            'There is no complicated process. Message or call us and we will explain available places in the grade you need, the fees, the documents, and a time to visit.',
                            'We prefer that a child visits before enrolling, to see the place and feel it. The visit is not compulsory, but it helps everyone decide with confidence.',
                        ] )
                        . lts_v2_note( 'Final dates and document requirements are confirmed by the school office.' )
                    )
                )
                . lts_v2_band(
                    lts_v2_section(
                        'How to apply',
                        'From first message to confirmed place',
                        '',
                        lts_v2_steps( [
                            [ 'Get in touch', 'WhatsApp, phone, or email. Ask about the grade and available places.' ],
                            [ 'Visit the school', 'An introduction to the classrooms, and a short meeting with admissions.' ],
                            [ 'Submit the application', 'Complete the form and attach the required documents.' ],
                            [ 'Confirm enrolment', 'Review the application, pay the fees, and secure the place.' ],
                        ] )
                    )
                )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'Documents',
                        'What to prepare',
                        lts_v2_list( [
                            'A copy of the child’s birth certificate.',
                            'A copy of the guardian’s ID.',
                            'Last school report, if available.',
                            'Recent passport photos of the child.',
                            'Vaccination record, if required.',
                        ] )
                        . lts_v2_note( 'Requirements vary by grade. Please confirm the list when you contact us.' )
                    )
                )
                . lts_v2_section(
                    'FAQ',
                    'Questions we hear often',
                    '',
                    lts_v2_faq( 'When does admissions open?', 'Admissions dates are announced for each academic year. Message us on WhatsApp to confirm the current dates and available places.' )
                    . lts_v2_faq( 'Is there an entrance test?', 'A short meeting or simple assessment may be requested depending on the grade. Details are confirmed by the office.' )
                    . lts_v2_faq( 'Is transport available?', 'Transport depends on the area and the number of requests. Please ask the office at enrolment.' )
                    . lts_v2_faq( 'How are fees paid?', 'Fee details and payment methods are shown on the fees page. The final schedule is confirmed by the school.' )
                )
                . lts_v2_cta(
                    'Ready to begin?',
                    'Send us a WhatsApp message with the child’s name and the grade you need, and we will take it from there.',
                    [
                        [ 'Message us on WhatsApp', 'https://wa.me/962796040713', 'primary' ],
                        [ 'Tuition fees', '/en/fees/', 'ghost' ],
                    ]
                ),
        ],
    ];

    /* =====================================================================
     * FEES
     * ================================================================== */
    $pages['fees'] = [
        'ar' => [
            'title'   => 'الرسوم الدراسية',
            'slug'    => 'fees-ar',
            'content' => lts_v2_pagehead( 'الرسوم الدراسية', 'جدول توضيحي بانتظار اعتماد الإدارة للعام الدراسي القادم.', 'التسجيل' )
                . lts_v2_section(
                    'الرسوم',
                    'الرسوم السنوية',
                    '',
                    lts_v2_note( 'القيم أدناه توضيحية بالدينار الأردني، وليست رسوماً نهائية. يُرجى تأكيدها مع الإدارة.' )
                    . '<!-- wp:table {"className":"lts-table"} --><figure class="wp-block-table lts-table"><table><thead><tr><th>المرحلة</th><th>الرسوم السنوية (دينار)</th></tr></thead><tbody>'
                    . lts_v2_tr( [ 'رياض الأطفال', '1,500' ] )
                    . lts_v2_tr( [ 'المرحلة الأساسية (1–3)', '1,800' ] )
                    . lts_v2_tr( [ 'المرحلة الأساسية (4–6)', '2,000' ] )
                    . '</tbody></table><figcaption>قيم توضيحية — تُعتمد الرسوم النهائية من إدارة المدرسة.</figcaption></figure><!-- /wp:table -->'
                )
                . lts_v2_band(
                    lts_v2_section(
                        'التفاصيل',
                        'ماذا تشمل الرسوم؟',
                        '',
                        lts_v2_list( [
                            'الكتب والمناهج الدراسية.',
                            'الأنشطة الصفية والبرامج الداخلية.',
                            'المتابعة والتقييم خلال العام.',
                        ] )
                        . lts_v2_note( 'تختلف التفاصيل حسب الصف. اسأل الإدارة عن بنود الرسوم قبل التسجيل.' )
                    )
                )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'الدفع',
                        'طرق الدفع',
                        lts_v2_prose( [
                            'تُدفع الرسوم على دفعات محددة خلال العام الدراسي، ويُسلَّم إيصال رسمي لكل دفعة.',
                            'يمكن الاتفاق على ترتيب مناسب للحالات الخاصة بالتنسيق مع الإدارة قبل بداية العام.',
                        ] )
                        . lts_v2_note( 'طرق الدفع والمواعيد النهائية تُعتمد من الإدارة.' )
                    )
                )
                . lts_v2_cta(
                    'للاستفسار عن الرسوم',
                    'راسلونا على واتساب وسنرسل لكم جدول الرسوم المعتمد للصف المطلوب.',
                    [
                        [ 'اسأل عن الرسوم', 'https://wa.me/962796040713', 'primary' ],
                        [ 'القبول والتسجيل', '/admissions-ar/', 'ghost' ],
                    ]
                ),
        ],
        'en' => [
            'title'   => 'Tuition Fees',
            'slug'    => 'fees',
            'content' => lts_v2_pagehead( 'Tuition Fees', 'An indicative table, pending the school’s approval for the coming year.', 'Admissions' )
                . lts_v2_section(
                    'Fees',
                    'Annual fees',
                    '',
                    lts_v2_note( 'The values below are indicative, in Jordanian dinars, and are not final. Please confirm with the school office.' )
                    . '<!-- wp:table {"className":"lts-table"} --><figure class="wp-block-table lts-table"><table><thead><tr><th>Stage</th><th>Annual fee (JOD)</th></tr></thead><tbody>'
                    . lts_v2_tr( [ 'Kindergarten', '1,500' ] )
                    . lts_v2_tr( [ 'Primary (Grades 1–3)', '1,800' ] )
                    . lts_v2_tr( [ 'Primary (Grades 4–6)', '2,000' ] )
                    . '</tbody></table><figcaption>Indicative values — final fees are confirmed by the school office.</figcaption></figure><!-- /wp:table -->'
                )
                . lts_v2_band(
                    lts_v2_section(
                        'Details',
                        'What the fees cover',
                        '',
                        lts_v2_list( [
                            'Textbooks and curriculum materials.',
                            'Classroom activities and in-school programmes.',
                            'Ongoing assessment and follow-up during the year.',
                        ] )
                        . lts_v2_note( 'Details vary by grade. Please ask the office about what is included before enrolling.' )
                    )
                )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'Payment',
                        'Payment methods',
                        lts_v2_prose( [
                            'Fees are paid in set instalments during the school year, and an official receipt is issued for each payment.',
                            'Where needed, a suitable arrangement can be agreed with the office before the year begins.',
                        ] )
                        . lts_v2_note( 'Payment methods and deadlines are confirmed by the school office.' )
                    )
                )
                . lts_v2_cta(
                    'Ask about fees',
                    'Message us on WhatsApp and we will send the approved fee schedule for the grade you need.',
                    [
                        [ 'Ask about fees', 'https://wa.me/962796040713', 'primary' ],
                        [ 'Admissions', '/en/admissions/', 'ghost' ],
                    ]
                ),
        ],
    ];

    /* =====================================================================
     * CONTACT
     * ================================================================== */
    $pages['contact'] = [
        'ar' => [
            'title'   => 'تواصل معنا',
            'slug'    => 'contact-ar',
            'content' => lts_v2_pagehead( 'تواصل معنا', 'نسعد بالإجابة عن أسئلتكم، ويسهل علينا أن نسمع منكم مباشرة.', 'نحن قريبون' )
                . lts_v2_section(
                    'التواصل',
                    'أسرع طريقة للوصول إلينا',
                    '',
                    lts_v2_group(
                        'lts-contact-grid',
                        lts_v2_contact_card( 'واتساب', 'راسلنا مباشرة', '+962 79 604 0713', 'أسرع قناة للاستفسارات وحجز الزيارات.', 'افتح واتساب', 'https://wa.me/962796040713' )
                        . lts_v2_contact_card( 'البريد الإلكتروني', 'للاستفسارات التفصيلية', 'ahmad@lts.edu.jo', 'مناسب للمستندات والأسئلة التي تحتاج تفصيلاً.', 'أرسل بريداً', 'mailto:ahmad@lts.edu.jo' )
                        . lts_v2_contact_card( 'الهاتف', 'خلال ساعات الدوام', '(06) 505 8865', 'اتصل بنا وسنحوّلك للشخص المسؤول.', 'اتصل الآن', 'tel:+96265058865' )
                        . lts_v2_contact_card( 'زيارة المدرسة', 'شارع بيتا 12، طبربور', 'عمّان، الأردن', 'نرحّب بالزيارات خلال ساعات الدوام.', 'الموقع على الخريطة', 'https://goo.gl/maps/8Kikpuvevx5FbrnJA' )
                    )
                )
                . lts_v2_band(
                    lts_v2_group(
                        'lts-split',
                        lts_v2_group( 'lts-split__rail', lts_v2_eyebrow( 'الدوام' ) . lts_v2_h( 'ساعات الدوام' ) . lts_v2_p( 'نستقبل الزيارات والاتصالات خلال الساعات التالية.', 'lts-section__lede' ) )
                        . lts_v2_group(
                            'lts-prose',
                            lts_v2_hours_table( [
                                [ 'الأحد–الثلاثاء', '7:00 ص – 2:30 م' ],
                                [ 'الأربعاء–الخميس', '7:00 ص – 3:30 م' ],
                                [ 'الجمعة', 'مغلق' ],
                                [ 'السبت', '9:00 ص – 2:00 م' ],
                            ] )
                        )
                    )
                )
                . lts_v2_section(
                    'تابعنا',
                    'آخر الأخبار من المدرسة',
                    '',
                    lts_v2_links_list( [
                        'إنستغرام' => 'https://www.instagram.com/loulouat.tareq/',
                        'فيسبوك' => 'https://www.facebook.com/loulouat.tareq/',
                        'تيك توك' => 'https://www.tiktok.com/@loulouat.tareq',
                        'يوتيوب' => 'https://www.youtube.com/@Loulouat_tareq',
                    ] )
                    . lts_v2_note( 'للاستفسار عن التسجيل، راسلنا على واتساب وسنوجّهك للشخص المسؤول.' )
                ),
        ],
        'en' => [
            'title'   => 'Contact Us',
            'slug'    => 'contact',
            'content' => lts_v2_pagehead( 'Contact Us', 'We are glad to answer your questions, and it is easy to reach us directly.', 'We are close by' )
                . lts_v2_section(
                    'Contact',
                    'The quickest way to reach us',
                    '',
                    lts_v2_group(
                        'lts-contact-grid',
                        lts_v2_contact_card( 'WhatsApp', 'Message us directly', '+962 79 604 0713', 'The fastest channel for questions and booking a visit.', 'Open WhatsApp', 'https://wa.me/962796040713' )
                        . lts_v2_contact_card( 'Email', 'For detailed questions', 'ahmad@lts.edu.jo', 'Best for documents and questions that need detail.', 'Send an email', 'mailto:ahmad@lts.edu.jo' )
                        . lts_v2_contact_card( 'Phone', 'During school hours', '(06) 505 8865', 'Call us and we will connect you to the right person.', 'Call now', 'tel:+96265058865' )
                        . lts_v2_contact_card( 'Visit the school', 'Beta St 12, Tabarbour', 'Amman, Jordan', 'Visits are welcome during school hours.', 'View on the map', 'https://goo.gl/maps/8Kikpuvevx5FbrnJA' )
                    )
                )
                . lts_v2_band(
                    lts_v2_group(
                        'lts-split',
                        lts_v2_group( 'lts-split__rail', lts_v2_eyebrow( 'Hours' ) . lts_v2_h( 'School hours' ) . lts_v2_p( 'We welcome visits and calls during the hours below.', 'lts-section__lede' ) )
                        . lts_v2_group(
                            'lts-prose',
                            lts_v2_hours_table( [
                                [ 'Sunday–Tuesday', '7:00 AM – 2:30 PM' ],
                                [ 'Wednesday–Thursday', '7:00 AM – 3:30 PM' ],
                                [ 'Friday', 'Closed' ],
                                [ 'Saturday', '9:00 AM – 2:00 PM' ],
                            ] )
                        )
                    )
                )
                . lts_v2_section(
                    'Follow us',
                    'News from the school',
                    '',
                    lts_v2_links_list( [
                        'Instagram' => 'https://www.instagram.com/loulouat.tareq/',
                        'Facebook' => 'https://www.facebook.com/loulouat.tareq/',
                        'TikTok' => 'https://www.tiktok.com/@loulouat.tareq',
                        'YouTube' => 'https://www.youtube.com/@Loulouat_tareq',
                    ] )
                    . lts_v2_note( 'For admissions, message us on WhatsApp and we will direct you to the right person.' )
                ),
        ],
    ];

    /* =====================================================================
     * PRIVACY
     * ================================================================== */
    $pages['privacy'] = [
        'ar' => [
            'title'   => 'سياسة الخصوصية',
            'slug'    => 'privacy-policy-ar',
            'content' => lts_v2_pagehead( 'سياسة الخصوصية', 'كيف نتعامل مع المعلومات التي تصلنا عبر الموقع.', 'معلومات قانونية' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'سياسة الخصوصية',
                        'خصوصيتكم تهمنا',
                        lts_v2_prose( [
                            'لا يجمع هذا الموقع بيانات شخصية حساسة. المعلومات التي تصلنا تكون عبر قنوات التواصل المباشرة: الهاتف، واتساب، أو البريد الإلكتروني.',
                            'نستخدم المعلومات التي ترسلها فقط للرد على استفسارك أو متابعة طلب التسجيل، ولا نشاركها مع جهات خارجية لأغراض تسويقية.',
                        ] )
                        . lts_v2_h( 'المعلومات التي نتلقاها', 2, 'lts-card__title' )
                        . lts_v2_prose( [
                            'عند التواصل معنا قد نتلقى الاسم، ورقم الهاتف، والبريد الإلكتروني، وأي تفاصيل ترسلها عن الطالب.',
                        ] )
                        . lts_v2_h( 'كيف نستخدمها', 2, 'lts-card__title' )
                        . lts_v2_prose( [
                            'نستخدمها للرد على الاستفسار، وتنظيم الزيارات، وإكمال إجراءات التسجيل، والتواصل بشأن الطالب.',
                        ] )
                        . lts_v2_h( 'ملفات تعريف الارتباط', 2, 'lts-card__title' )
                        . lts_v2_prose( [
                            'قد يستخدم الموقع ملفات تعريف ارتباط تقنية ضرورية لعمل الصفحات. يمكنك ضبطها من إعدادات المتصفح.',
                        ] )
                        . lts_v2_h( 'مواقع خارجية', 2, 'lts-card__title' )
                        . lts_v2_prose( [
                            'قد تحتوي بعض الصفحات على روابط لخدمات خارجية مثل خرائط Google أو منصات التواصل. لكل خدمة سياسة خصوصية خاصة بها.',
                        ] )
                        . lts_v2_h( 'التواصل معنا', 2, 'lts-card__title' )
                        . lts_v2_prose( [
                            'لأي سؤال عن الخصوصية، راسلنا على ahmad@lts.edu.jo.',
                        ] )
                        . lts_v2_note( 'نص توضيحي — يُستبدل بالسياسة المعتمدة من المدرسة.' )
                    )
                ),
        ],
        'en' => [
            'title'   => 'Privacy Policy',
            'slug'    => 'privacy-policy',
            'content' => lts_v2_pagehead( 'Privacy Policy', 'How we handle the information that reaches us through this website.', 'Legal' )
                . lts_v2_section(
                    '',
                    '',
                    '',
                    lts_v2_split(
                        'Privacy',
                        'Your privacy matters to us',
                        lts_v2_prose( [
                            'This website does not collect sensitive personal data. Information reaches us through direct channels: phone, WhatsApp, or email.',
                            'We use what you send only to answer your question or follow up on an application, and we do not share it with outside parties for marketing.',
                        ] )
                        . lts_v2_h( 'Information we receive', 2, 'lts-card__title' )
                        . lts_v2_prose( [
                            'When you contact us we may receive a name, phone number, email address, and any details you send about a student.',
                        ] )
                        . lts_v2_h( 'How we use it', 2, 'lts-card__title' )
                        . lts_v2_prose( [
                            'We use it to answer your question, arrange visits, complete enrolment, and communicate about a student.',
                        ] )
                        . lts_v2_h( 'Cookies', 2, 'lts-card__title' )
                        . lts_v2_prose( [
                            'The site may use technical cookies needed for pages to work. You can control them in your browser settings.',
                        ] )
                        . lts_v2_h( 'External sites', 2, 'lts-card__title' )
                        . lts_v2_prose( [
                            'Some pages may link to external services such as Google Maps or social platforms. Each service has its own privacy policy.',
                        ] )
                        . lts_v2_h( 'Contact us', 2, 'lts-card__title' )
                        . lts_v2_prose( [
                            'For any privacy question, email ahmad@lts.edu.jo.',
                        ] )
                        . lts_v2_note( 'Placeholder — to be replaced with the school’s approved policy.' )
                    )
                ),
        ],
    ];

    /* ---------------------------------------------------------------------
     * Write pages
     * ------------------------------------------------------------------ */
    /* Block markup must survive kses when running without a user. */
    if ( ! function_exists( 'kses_remove_filters' ) ) {
        require_once ABSPATH . WPINC . '/kses.php';
    }
    kses_remove_filters();

    $created = [];
    foreach ( $pages as $key => $pair ) {
        $ids = [];
        foreach ( [ 'ar', 'en' ] as $lang ) {
            $info = $pair[ $lang ];
            $existing = get_page_by_path( $info['slug'] );
            $post_id  = 0;
            if ( $existing ) {
                $post_id = $existing->ID;
                wp_update_post( [
                    'ID'           => $post_id,
                    'post_title'   => $info['title'],
                    'post_content' => $info['content'],
                    'post_status'  => 'publish',
                ] );
            } else {
                $post_id = wp_insert_post( [
                    'post_title'   => $info['title'],
                    'post_name'    => $info['slug'],
                    'post_content' => $info['content'],
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                ] );
            }
            if ( $post_id && ! is_wp_error( $post_id ) ) {
                pll_set_post_language( $post_id, $lang );
                $ids[ $lang ] = $post_id;
            }
        }
        if ( isset( $ids['ar'], $ids['en'] ) ) {
            pll_save_post_translations( $ids );
            $created[ $key ] = $ids;
        }
    }

    /* Front page (Polylang maps the translation for /en/). */
    if ( isset( $created['home']['ar'] ) ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $created['home']['ar'] );
    }

    /* Menus ---------------------------------------------------------------- */
    $menus = [
        'ar' => wp_get_nav_menu_object( 'القائمة الرئيسية' ),
        'en' => wp_get_nav_menu_object( 'Main Menu' ),
    ];
    foreach ( $menus as $lang => $menu ) {
        if ( ! $menu ) {
            continue;
        }
        $menu_id = $menu->term_id;
        $items   = wp_get_nav_menu_items( $menu_id );
        $wanted  = [ 'home', 'about', 'kindergarten', 'primary', 'academics', 'student-life', 'admissions', 'fees', 'contact' ];

        if ( ! $items ) {
            foreach ( $wanted as $page_key ) {
                if ( empty( $created[ $page_key ][ $lang ] ) ) {
                    continue;
                }
                wp_update_nav_menu_item( $menu_id, 0, [
                    'menu-item-object-id' => $created[ $page_key ][ $lang ],
                    'menu-item-object'    => 'page',
                    'menu-item-type'      => 'post_type',
                    'menu-item-status'    => 'publish',
                ] );
            }
        }
        if ( function_exists( 'pll_set_term_language' ) ) {
            pll_set_term_language( $menu_id, $lang );
        }
    }

    $ar_menu = $menus['ar'] ? $menus['ar']->term_id : 0;
    $en_menu = $menus['en'] ? $menus['en']->term_id : 0;

    if ( $ar_menu && $en_menu && function_exists( 'pll_save_term_translations' ) ) {
        pll_save_term_translations( [ 'ar' => $ar_menu, 'en' => $en_menu ] );
    }

    $locations = get_theme_mod( 'nav_menu_locations', [] );
    if ( ! is_array( $locations ) ) {
        $locations = [];
    }
    $locations['menu_1']          = $en_menu;
    $locations['menu_1___ar']     = $ar_menu;
    $locations['menu_1___en']     = $en_menu;
    $locations['menu_mobile']     = $en_menu;
    $locations['menu_mobile___ar'] = $ar_menu;
    $locations['menu_mobile___en'] = $en_menu;
    $locations['menu_2']          = $en_menu;
    $locations['menu_2___ar']     = $ar_menu;
    $locations['menu_2___en']     = $en_menu;
    set_theme_mod( 'nav_menu_locations', $locations );

    /* Polylang stores per-language menu locations in its own option. */
    $polylang = get_option( 'polylang', [] );
    if ( ! is_array( $polylang ) ) {
        $polylang = [];
    }
    if ( ! isset( $polylang['nav_menus'] ) || ! is_array( $polylang['nav_menus'] ) ) {
        $polylang['nav_menus'] = [];
    }
    $theme = get_option( 'stylesheet' );
    foreach ( [ 'menu_1', 'menu_2', 'menu_mobile' ] as $location ) {
        $polylang['nav_menus'][ $theme ][ $location ] = [
            'ar' => $ar_menu,
            'en' => $en_menu,
        ];
    }
    update_option( 'polylang', $polylang );

    /* Palette + page title + Blocksy CSS cache. */
    set_theme_mod( 'colorPalette', [
        'color1' => [ 'color' => '#123A2E' ],
        'color2' => [ 'color' => '#0C2A21' ],
        'color3' => [ 'color' => '#1A1A1A' ],
        'color4' => [ 'color' => '#1A1A1A' ],
        'color5' => [ 'color' => '#E3D9C8' ],
        'color6' => [ 'color' => '#F4EFE6' ],
        'color7' => [ 'color' => '#F4EFE6' ],
        'color8' => [ 'color' => '#FFFDF8' ],
    ] );
    set_theme_mod( 'single_page_hero_enabled', 'no' );

    delete_transient( 'blocksy_dynamic_styles_descriptor' );

    update_option( 'lts_pages_v2_done', 1 );
}, 25 );
