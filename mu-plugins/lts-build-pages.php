<?php
/**
 * Build initial LTS pages (AR/EN) with dummy content. Runs once.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
    if ( get_option( 'lts_pages_built_v1' ) ) { return; }
    if ( ! function_exists( 'pll_set_post_language' ) || ! function_exists( 'pll_save_post_translations' ) ) { return; }
    if ( ! function_exists( 'PLL' ) ) { return; }
    $pll = PLL();
    if ( ! $pll || ! isset( $pll->model ) ) { return; }
    $langs = $pll->model->get_languages_list();
    $slugs = array_map( function($l){ return $l->slug; }, $langs );
    if ( ! in_array('ar', $slugs, true) || ! in_array('en', $slugs, true) ) { return; }
    if ( ! function_exists('is_blog_installed') || ! is_blog_installed() ) { return; }

    $common_css = '';
    $hero = function($title, $lede, $cta1, $href1, $cta2, $href2) {
        return "<!-- wp:group {\"className\":\"lts-hero\",\"layout\":{\"type\":\"constrained\"}} -->\n<div class=\"wp-block-group lts-hero\"><!-- wp:heading {\"level\":1,\"className\":\"lts-hero__title\"} --><h1 class=\"wp-block-heading lts-hero__title\">".esc_html($title)."</h1><!-- /wp:heading --><!-- wp:paragraph {\"className\":\"lts-hero__lede\"} --><p class=\"lts-hero__lede\">".esc_html($lede)."</p><!-- /wp:paragraph --><!-- wp:buttons --><div class=\"wp-block-buttons\"><!-- wp:button {\"className\":\"lts-btn lts-btn--primary\"} --><div class=\"wp-block-button lts-btn lts-btn--primary\"><a class=\"wp-block-button__link wp-element-button\" href=\"".esc_url($href1)."\">".esc_html($cta1)."</a></div><!-- /wp:button --><!-- wp:button {\"className\":\"lts-btn lts-btn--ghost\"} --><div class=\"wp-block-button lts-btn lts-btn--ghost\"><a class=\"wp-block-button__link wp-element-button\" href=\"".esc_url($href2)."\">".esc_html($cta2)."</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div>\n<!-- /wp:group -->";
    };
    $section = function($title, $body) {
        return "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"className\":\"lts-section__title\"} --><h2 class=\"wp-block-heading lts-section__title\">".esc_html($title)."</h2><!-- /wp:heading -->".$body."</div><!-- /wp:group -->";
    };
    $p = function($text){ return "<!-- wp:paragraph --><p>".esc_html($text)."</p><!-- /wp:paragraph -->"; };
    $card = function($title,$body){ return "<!-- wp:group {\"className\":\"lts-card\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-card\"><!-- wp:heading {\"level\":3,\"className\":\"lts-card__title\"} --><h3 class=\"wp-block-heading lts-card__title\">".esc_html($title)."</h3><!-- /wp:heading --><!-- wp:paragraph {\"className\":\"lts-card__body\"} --><p class=\"lts-card__body\">".esc_html($body)."</p><!-- /wp:paragraph --></div><!-- /wp:group -->"; };
    $grid = function($cards){ return "<!-- wp:group {\"className\":\"lts-grid\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-grid\">".implode("\n",$cards)."</div><!-- /wp:group -->"; };
    $cta = function($title,$body,$btn,$href){ return "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\" style=\"text-align:center\"><!-- wp:heading {\"className\":\"lts-section__title\"} --><h2 class=\"wp-block-heading lts-section__title\">".esc_html($title)."</h2><!-- /wp:heading --><!-- wp:paragraph --><p>".esc_html($body)."</p><!-- /wp:paragraph --><!-- wp:buttons {\"layout\":{\"type\":\"flex\",\"justifyContent\":\"center\"}} --><div class=\"wp-block-buttons\"><!-- wp:button {\"className\":\"lts-btn lts-btn--primary\"} --><div class=\"wp-block-button lts-btn lts-btn--primary\"><a class=\"wp-block-button__link wp-element-button\" href=\"".esc_url($href)."\">".esc_html($btn)."</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group -->"; };

    $pages = [
        'home' => [
            'ar' => ['title'=>'الرئيسية','slug'=>'home-ar','content'=>
                $hero('مدارس لؤلؤة طارق','تعليم واثق وبيئة دافئة تنمّي فضول الطالب من الروضة إلى المرحلة الأساسية.','قدّم طلب الالتحاق','/admissions-ar/','احجز زيارة','/contact-ar/') .
                $section('رسالتنا', $p('نوفّر بيئة تعليمية آمنة ومحفّزة تساعد كل طالب على التعلم بثقة واكتشاف قدراته. (نص تجريبي يُستبدل بمحتوى المدرسة).')) .
                $section('مراحلنا التعليمية', $grid([
                    $card('رياض الأطفال','برنامج تأسيسي يركّز على اللعب الهادف والمهارات الأولى. (نص تجريبي)'),
                    $card('المرحلة الأساسية','تعليم متوازن يبني المعرفة والمهارة والشخصية. (نص تجريبي)'),
                    $card('حياة الطالب','أنشطة ومتابعة يومية تدعم النمو الأكاديمي والاجتماعي. (نص تجريبي)'),
                ])) .
                $section('لماذا عائلاتنا تختارنا؟', $grid([
                    $card('رعاية قريبة','تواصل واضح مع الأسرة ومتابعة لكل طالب.'),
                    $card('بيئة آمنة','مساحة مدرسية منظمة تهتم بسلامة الطالب وراحته.'),
                    $card('تعلم متوازن','اهتمام بالتحصيل والقيم والمهارات معاً.'),
                ])) .
                $cta('ابدأ رحلة طفلك معنا','التسجيل مفتوح للعام الدراسي القادم. يسعدنا استقبال استفسارك.','تواصل مع القبول','/contact-ar/')
            ],
            'en' => ['title'=>'Home','slug'=>'home','content'=>
                $hero('Luolouat Tariq Schools','A warm, confident learning environment from kindergarten to primary.','Apply for admission','/en/admissions/','Book a visit','/en/contact/') .
                $section('Our mission', $p('We provide a safe, encouraging environment where every child learns with confidence and curiosity. (Placeholder copy to be replaced by school content.)')) .
                $section('Our programs', $grid([
                    $card('Kindergarten','A foundation built on purposeful play and early skills. (Placeholder)'),
                    $card('Primary','Balanced learning that builds knowledge, skills, and character. (Placeholder)'),
                    $card('Student life','Daily activities and care that support academic and social growth. (Placeholder)'),
                ])) .
                $section('Why families choose us', $grid([
                    $card('Close care','Clear communication with families and attention to every student.'),
                    $card('Safe environment','An organized campus that puts student wellbeing first.'),
                    $card('Balanced learning','Academics, values, and skills growing together.'),
                ])) .
                $cta('Start your child’s journey','Admissions are open for the coming academic year. We’re happy to help.','Contact admissions','/en/contact/')
            ],
        ],
        'about' => [
            'ar' => ['title'=>'من نحن','slug'=>'about-ar','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">من نحن</h1><!-- /wp:heading -->".$p('مدارس لؤلؤة طارق مجتمع تعليمي في طبربور، عمّان، يخدم العائلات منذ سنوات. (نص تجريبي يُستبدل بنبذة المدرسة المعتمدة).')."</div><!-- /wp:group -->" .
                $section('كلمة الإدارة', $p('نؤمن أن كل طفل يستحق بداية قوية وتعليماً يحترم فرديته. (نص تجريبي — يُستبدل بكلمة المدير/ة).')) .
                $section('قيمنا', $grid([
                    $card('الاحترام','نتعامل بلطف ومسؤولية داخل المدرسة وخارجها.'),
                    $card('الفضول','نشجّع السؤال والاكتشاف والتعلم النشط.'),
                    $card('الشراكة','نرى الأسرة شريكاً أساسياً في رحلة الطالب.'),
                ]))
            ],
            'en' => ['title'=>'About Us','slug'=>'about','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">About Us</h1><!-- /wp:heading -->".$p('Luolouat Tariq Schools is a learning community in Tabarbour, Amman, serving families for years. (Placeholder to be replaced with the school’s approved profile.)')."</div><!-- /wp:group -->" .
                $section('A word from leadership', $p('We believe every child deserves a strong start and an education that respects their individuality. (Placeholder — to be replaced with the principal’s message.)')) .
                $section('Our values', $grid([
                    $card('Respect','We act with kindness and responsibility in and beyond school.'),
                    $card('Curiosity','We encourage questions, discovery, and active learning.'),
                    $card('Partnership','We see families as essential partners in every child’s journey.'),
                ]))
            ],
        ],
        'kindergarten' => [
            'ar' => ['title'=>'رياض الأطفال','slug'=>'kindergarten-ar','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">رياض الأطفال</h1><!-- /wp:heading -->".$p('بداية دافئة تبني حب التعلم من خلال اللعب والاكتشاف. (نص تجريبي)')."</div><!-- /wp:group -->" .
                $section('ماذا يتعلم الطفل؟', $grid([
                    $card('اللغة والتواصل','قصص، حروف، وتعبير بسيط يومي.'),
                    $card('الأرقام والاستكشاف','أنشطة حسّية تبني مفاهيم مبكرة.'),
                    $card('المهارات الاجتماعية','اللعب الجماعي، المشاركة، والاستقلالية.'),
                ])) . $p('الفئة العمرية: يُحدَّد لاحقاً وفق تسجيل المدرسة. (نص تجريبي)')
            ],
            'en' => ['title'=>'Kindergarten','slug'=>'kindergarten','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">Kindergarten</h1><!-- /wp:heading -->".$p('A warm start that builds a love of learning through play and discovery. (Placeholder)')."</div><!-- /wp:group -->" .
                $section('What children learn', $grid([
                    $card('Language & communication','Stories, letters, and everyday expression.'),
                    $card('Numbers & exploration','Hands-on activities that build early concepts.'),
                    $card('Social skills','Group play, sharing, and growing independence.'),
                ])) . $p('Age range: to be confirmed by the school. (Placeholder)')
            ],
        ],
        'primary' => [
            'ar' => ['title'=>'المرحلة الأساسية','slug'=>'primary-ar','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">المرحلة الأساسية</h1><!-- /wp:heading -->".$p('مرحلة تبني الأساس الأكاديمي والشخصي بخطوات واضحة. (نص تجريبي)')."</div><!-- /wp:group -->" .
                $section('محاور التعلم', $grid([
                    $card('اللغات','العربية والإنجليزية بمهارات قراءة وكتابة متدرجة.'),
                    $card('الرياضيات والعلوم','فهم عميق للمفاهيم مع تطبيق عملي.'),
                    $card('القيم والمهارات','مسؤولية، تعاون، وتفكير نقدي.'),
                ])) . $p('الصفوف: تُحدَّد لاحقاً وفق هيكل المدرسة. (نص تجريبي)')
            ],
            'en' => ['title'=>'Primary School','slug'=>'primary','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">Primary School</h1><!-- /wp:heading -->".$p('A stage that builds strong academic and personal foundations, step by step. (Placeholder)')."</div><!-- /wp:group -->" .
                $section('Learning areas', $grid([
                    $card('Languages','Arabic and English with growing reading and writing skills.'),
                    $card('Math & science','Clear understanding of concepts through hands-on practice.'),
                    $card('Values & skills','Responsibility, collaboration, and critical thinking.'),
                ])) . $p('Grade levels: to be confirmed by the school. (Placeholder)')
            ],
        ],
        'academics' => [
            'ar' => ['title'=>'الأكاديميات','slug'=>'academics-ar','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">الأكاديميات</h1><!-- /wp:heading -->".$p('منهج متوازن يدعم التحصيل والمهارات والقيم. (نص تجريبي — يُستبدل بتفاصيل المنهج المعتمد).')."</div><!-- /wp:group -->" .
                $section('كيف نتعلّم', $grid([
                    $card('تعلم نشط','أنشطة صفية تشرك الطالب في الدرس.'),
                    $card('متابعة مستمرة','تقييم واضح وتواصل مع الأسرة.'),
                    $card('دعم فردي','انتباه لمستوى كل طالب واحتياجاته.'),
                ]))
            ],
            'en' => ['title'=>'Academics','slug'=>'academics','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">Academics</h1><!-- /wp:heading -->".$p('A balanced approach that supports achievement, skills, and values. (Placeholder — to be replaced with the approved curriculum details.)')."</div><!-- /wp:group -->" .
                $section('How we learn', $grid([
                    $card('Active learning','Classroom activities that keep students engaged.'),
                    $card('Ongoing follow-up','Clear assessment and regular family communication.'),
                    $card('Individual support','Attention to each student’s level and needs.'),
                ]))
            ],
        ],
        'student-life' => [
            'ar' => ['title'=>'حياة الطالب','slug'=>'student-life-ar','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">حياة الطالب</h1><!-- /wp:heading -->".$p('يوم مدرسي متوازن يجمع التعلم والنشاط والمرح. (نص تجريبي)')."</div><!-- /wp:group -->" .
                $section('أنشطة وفعاليات', $grid([
                    $card('أنشطة صفية ولا صفية','برامج متنوعة تنمّي المواهب.'),
                    $card('فعاليات موسمية','احتفالات ومناسبات تجمع الأسرة المدرسية.'),
                    $card('بيئة داعمة','إرشاد ومتابعة تعزز الثقة والانتماء.'),
                ]))
            ],
            'en' => ['title'=>'Student Life','slug'=>'student-life','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">Student Life</h1><!-- /wp:heading -->".$p('A balanced school day that brings together learning, activity, and joy. (Placeholder)')."</div><!-- /wp:group -->" .
                $section('Activities & events', $grid([
                    $card('Clubs & activities','A variety of programs that grow talents.'),
                    $card('Seasonal events','Celebrations that bring the school community together.'),
                    $card('A supportive environment','Guidance and care that build confidence and belonging.'),
                ]))
            ],
        ],
        'admissions' => [
            'ar' => ['title'=>'القبول والتسجيل','slug'=>'admissions-ar','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">القبول والتسجيل</h1><!-- /wp:heading -->".$p('نرحّب بانضمامكم إلى مدارس لؤلؤة طارق. خطوات واضحة ومساعدة في كل مرحلة. (نص تجريبي)')."</div><!-- /wp:group -->" .
                $section('خطوات التسجيل', $grid([
                    $card('1. تواصل معنا','اتصل أو راسلنا لحجز موعد أو طرح الأسئلة.'),
                    $card('2. زيارة المدرسة','تعرّف على البيئة التعليمية والتقِ بفريقنا.'),
                    $card('3. إكمال الطلب','قدّم نموذج التسجيل والمستندات المطلوبة.'),
                ])) .
                $section('الرسوم', $p('تُعرض تفاصيل الرسوم في صفحة الرسوم. (قيم تجريبية حالياً).') . "<!-- wp:buttons --><div class=\"wp-block-buttons\"><!-- wp:button {\"className\":\"lts-btn lts-btn--primary\"} --><div class=\"wp-block-button lts-btn lts-btn--primary\"><a class=\"wp-block-button__link wp-element-button\" href=\"/fees-ar/\">عرض الرسوم</a></div><!-- /wp:button --></div><!-- /wp:buttons -->") .
                $cta('جاهز للبدء؟','تواصل معنا وسنرشدك خطوة بخطوة.','تواصل معنا','/contact-ar/')
            ],
            'en' => ['title'=>'Admissions','slug'=>'admissions','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">Admissions</h1><!-- /wp:heading -->".$p('We welcome your family to Luolouat Tariq Schools. Clear steps and support at every stage. (Placeholder)')."</div><!-- /wp:group -->" .
                $section('How to apply', $grid([
                    $card('1. Get in touch','Call or message us to book a visit or ask a question.'),
                    $card('2. Visit the school','See the learning environment and meet our team.'),
                    $card('3. Complete the application','Submit the form and the required documents.'),
                ])) .
                $section('Fees', $p('Fee details are listed on the fees page. (Dummy values for now).') . "<!-- wp:buttons --><div class=\"wp-block-buttons\"><!-- wp:button {\"className\":\"lts-btn lts-btn--primary\"} --><div class=\"wp-block-button lts-btn lts-btn--primary\"><a class=\"wp-block-button__link wp-element-button\" href=\"/en/fees/\">View fees</a></div><!-- /wp:button --></div><!-- /wp:buttons -->") .
                $cta('Ready to begin?','Reach out and we’ll guide you step by step.','Contact us','/en/contact/')
            ],
        ],
        'fees' => [
            'ar' => ['title'=>'الرسوم الدراسية','slug'=>'fees-ar','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">الرسوم الدراسية</h1><!-- /wp:heading -->".$p('الرسوم أدناه إرشادية (نص تجريبي) وسيتم اعتمادها من الإدارة.')."</div><!-- /wp:group -->" .
                $section('الرسوم السنوية (تجريبية)', "<!-- wp:table {\"className\":\"lts-table\"} --><figure class=\"wp-block-table lts-table\"><table><thead><tr><th>المرحلة</th><th>الرسوم السنوية (دينار)</th></tr></thead><tbody><tr><td>رياض الأطفال</td><td>1,500</td></tr><tr><td>المرحلة الأساسية (1–3)</td><td>1,800</td></tr><tr><td>المرحلة الأساسية (4–6)</td><td>2,000</td></tr></tbody></table></figure><!-- /wp:table -->" . $p('للتفاصيل الدقيقة يرجى التواصل مع الإدارة.'))
            ],
            'en' => ['title'=>'Tuition Fees','slug'=>'fees','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">Tuition Fees</h1><!-- /wp:heading -->".$p('The fees below are indicative (dummy) and will be confirmed by the school.')."</div><!-- /wp:group -->" .
                $section('Annual fees (dummy)', "<!-- wp:table {\"className\":\"lts-table\"} --><figure class=\"wp-block-table lts-table\"><table><thead><tr><th>Stage</th><th>Annual fee (JOD)</th></tr></thead><tbody><tr><td>Kindergarten</td><td>1,500</td></tr><tr><td>Primary (Grades 1–3)</td><td>1,800</td></tr><tr><td>Primary (Grades 4–6)</td><td>2,000</td></tr></tbody></table></figure><!-- /wp:table -->" . $p('For exact details, please contact the administration.'))
            ],
        ],
        'contact' => [
            'ar' => ['title'=>'تواصل معنا','slug'=>'contact-ar','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">تواصل معنا</h1><!-- /wp:heading -->".$p('يسعدنا الرد على استفساراتكم.')."<!-- wp:paragraph --><p><strong>الهاتف / واتساب:</strong> <a class=\"lts-phone\" href=\"https://wa.me/962796040713\" target=\"_blank\" rel=\"noopener\">+962 79 604 0713</a></p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>البريد الإلكتروني:</strong> <a href=\"mailto:ahmad@lts.edu.jo\">ahmad@lts.edu.jo</a></p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>الهاتف الأرضي:</strong> <span class=\"lts-phone\">(06) 505 8865</span></p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>العنوان:</strong> شارع بيتا 12، طبربور، عمّان، الأردن</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>ساعات الدوام:</strong> الأحد–الثلاثاء 7:00 ص–2:30 م · الأربعاء–الخميس 7:00 ص–3:30 م · الجمعة مغلق · السبت 9:00 ص–2:00 م</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>الموقع:</strong> <a href=\"https://goo.gl/maps/8Kikpuvevx5FbrnJA\" target=\"_blank\" rel=\"noopener\">عرض على خرائط Google</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->"
            ],
            'en' => ['title'=>'Contact Us','slug'=>'contact','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">Contact Us</h1><!-- /wp:heading -->".$p('We’re happy to answer your questions.')."<!-- wp:paragraph --><p><strong>Phone / WhatsApp:</strong> <a class=\"lts-phone\" href=\"https://wa.me/962796040713\" target=\"_blank\" rel=\"noopener\">+962 79 604 0713</a></p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>Email:</strong> <a href=\"mailto:ahmad@lts.edu.jo\">ahmad@lts.edu.jo</a></p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>Landline:</strong> <span class=\"lts-phone\">(06) 505 8865</span></p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>Address:</strong> Beta St 12, Tabarbour, Amman, Jordan</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>Hours:</strong> Sun–Tue 7:00 AM–2:30 PM · Wed–Thu 7:00 AM–3:30 PM · Fri closed · Sat 9:00 AM–2:00 PM</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><strong>Location:</strong> <a href=\"https://goo.gl/maps/8Kikpuvevx5FbrnJA\" target=\"_blank\" rel=\"noopener\">View on Google Maps</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->"
            ],
        ],
        'privacy' => [
            'ar' => ['title'=>'سياسة الخصوصية','slug'=>'privacy-policy-ar','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">سياسة الخصوصية</h1><!-- /wp:heading -->".$p('هذا نص تجريبي لسياسة الخصوصية. سيتم استبداله بالسياسة المعتمدة من المدرسة.').$p('لا نجمع بيانات شخصية حساسة عبر هذا الموقع. يتم التواصل عبر الهاتف أو البريد الإلكتروني أو نماذج Google عند توفرها.')."</div><!-- /wp:group -->"
            ],
            'en' => ['title'=>'Privacy Policy','slug'=>'privacy-policy','content'=>
                "<!-- wp:group {\"className\":\"lts-section\",\"layout\":{\"type\":\"constrained\"}} --><div class=\"wp-block-group lts-section\"><!-- wp:heading {\"level\":1,\"className\":\"lts-section__title\"} --><h1 class=\"wp-block-heading lts-section__title\">Privacy Policy</h1><!-- /wp:heading -->".$p('This is placeholder privacy policy text. It will be replaced with the school’s approved policy.').$p('We do not collect sensitive personal data through this website. Contact happens via phone, email, or Google Forms when available.')."</div><!-- /wp:group -->"
            ],
        ],
    ];

    $created = [];
    foreach ( $pages as $key => $pair ) {
        $ids = [];
        foreach ( ['ar','en'] as $lang ) {
            $pinfo = $pair[$lang];
            // reuse existing by slug if present
            $existing = get_page_by_path( $pinfo['slug'] );
            if ( $existing ) {
                $post_id = $existing->ID;
                wp_update_post([ 'ID'=>$post_id, 'post_title'=>$pinfo['title'], 'post_content'=>$pinfo['content'], 'post_status'=>'publish' ]);
            } else {
                $post_id = wp_insert_post([
                    'post_title'   => $pinfo['title'],
                    'post_name'    => $pinfo['slug'],
                    'post_content' => $pinfo['content'],
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                ]);
            }
            if ( $post_id && ! is_wp_error($post_id) ) {
                pll_set_post_language( $post_id, $lang );
                $ids[$lang] = $post_id;
            }
        }
        if ( isset($ids['ar'], $ids['en']) ) {
            pll_save_post_translations( $ids );
            $created[$key] = $ids;
        }
    }

    // Front page = home (per language)
    if ( isset($created['home']['ar']) ) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $created['home']['ar']);
    }
    // Polylang handles per-language front page via page_on_front translation; set en front too
    if ( isset($created['home']['en']) ) {
        update_option('page_on_front', $created['home']['en']); // will be adjusted below
    }
    // Correct approach: set front page to AR page, Polylang maps translation
    if ( isset($created['home']['ar']) ) {
        update_option('page_on_front', $created['home']['ar']);
    }

    // Menu
    $menu_name_ar = 'القائمة الرئيسية';
    $menu_name_en = 'Main Menu';
    $menu_ar = wp_get_nav_menu_object($menu_name_ar);
    if ( ! $menu_ar ) { $menu_ar_id = wp_create_nav_menu($menu_name_ar); } else { $menu_ar_id = $menu_ar->term_id; }
    $menu_en = wp_get_nav_menu_object($menu_name_en);
    if ( ! $menu_en ) { $menu_en_id = wp_create_nav_menu($menu_name_en); } else { $menu_en_id = $menu_en->term_id; }

    $order = ['home','about','kindergarten','primary','academics','student-life','admissions','fees','contact'];
    foreach ( ['ar' => $menu_ar_id, 'en' => $menu_en_id] as $lang => $mid ) {
        if ( ! $mid || is_wp_error($mid) ) continue;
        // clear existing items
        $items = wp_get_nav_menu_items($mid);
        if ( $items ) { foreach ($items as $it) { wp_delete_post($it->ID, true); } }
        foreach ($order as $key) {
            if ( empty($created[$key][$lang]) ) continue;
            wp_update_nav_menu_item($mid, 0, [
                'menu-item-object-id' => $created[$key][$lang],
                'menu-item-object'    => 'page',
                'menu-item-type'      => 'post_type',
                'menu-item-status'    => 'publish',
            ]);
        }
        if ( function_exists('pll_set_term_language') ) { pll_set_term_language($mid, $lang); }
    }
    if ( function_exists('pll_save_term_translations') ) {
        pll_save_term_translations(['ar'=>$menu_ar_id,'en'=>$menu_en_id]);
    }

    // Assign menus to Blocksy locations for both languages
    $locations = get_theme_mod('nav_menu_locations', []);
    if ( ! is_array($locations) ) { $locations = []; }
    $locations['menu_1'] = $menu_en_id; // default/en
    $locations['menu_1___ar'] = $menu_ar_id;
    $locations['menu_1___en'] = $menu_en_id;
    // also set header menu for polylang's own location mapping
    $locations['menu_mobile'] = $menu_en_id;
    $locations['menu_mobile___ar'] = $menu_ar_id;
    $locations['menu_mobile___en'] = $menu_en_id;
    set_theme_mod('nav_menu_locations', $locations);

    // Blocksy header: add language switcher to middle row end, keep menu/search
    $header = get_theme_mod('header_placements', null);
    if ( is_array($header) && isset($header['sections']) ) {
        foreach ($header['sections'] as &$sec) {
            if ( ! isset($sec['items']) ) continue;
            foreach (['desktop','mobile'] as $device ) {
                if ( ! isset($sec['items'][$device]) ) continue;
                foreach ($sec['items'][$device] as $row => &$slots) {
                    if ( ! is_array($slots) ) continue;
                    foreach (['start','middle','end'] as $slot) {
                        if ( ! isset($slots[$slot]) || ! is_array($slots[$slot]) ) continue;
                        // ensure language-switcher present in desktop middle-row end
                    }
                }
            }
            // desktop middle row: add language-switcher near end if missing
            if ( isset($sec['items']['desktop']['middle-row']['end']) && is_array($sec['items']['desktop']['middle-row']['end']) ) {
                $end = &$sec['items']['desktop']['middle-row']['end'];
                $has = false;
                foreach ($end as $it) { if (is_array($it) && ($it['id'] ?? '') === 'language-switcher') $has = true; if ($it === 'language-switcher') $has = true; }
                if ( ! $has ) { $end[] = ['id' => 'language-switcher']; }
            }
            // mobile: add to top/middle end if missing
            if ( isset($sec['items']['mobile']['middle-row']['end']) && is_array($sec['items']['mobile']['middle-row']['end']) ) {
                $endm = &$sec['items']['mobile']['middle-row']['end'];
                $has = false;
                foreach ($endm as $it) { $iid = is_array($it) ? ($it['id'] ?? '') : $it; if ($iid === 'language-switcher') $has = true; }
                if ( ! $has ) { array_unshift($endm, ['id' => 'language-switcher']); }
            }
        }
        unset($sec);
        set_theme_mod('header_placements', $header);
    }

    // Set Elementor-like? no. Blocksy global colors via theme_mod palette
    $palette = get_theme_mod('colorPalette', []);
    if ( ! is_array($palette) ) { $palette = []; }
    $palette['color1'] = ['color' => '#123A2E'];
    $palette['color2'] = ['color' => '#0C2A21'];
    $palette['color3'] = ['color' => '#1A1A1A'];
    $palette['color4'] = ['color' => '#1A1A1A'];
    $palette['color5'] = ['color' => '#E3D9C8'];
    $palette['color6'] = ['color' => '#F4EFE6'];
    $palette['color7'] = ['color' => '#F4EFE6'];
    $palette['color8'] = ['color' => '#FFFFFF'];
    set_theme_mod('colorPalette', $palette);

    if ( function_exists('pll_default_language') ) {
        // ensure default is ar
        $opts = get_option('polylang', []);
        if (is_array($opts)) { $opts['default_lang'] = 'ar'; update_option('polylang', $opts); }
    }

    // Cleanup default WP content
    $hello = get_page_by_path('hello-world', OBJECT, 'post');
    if ($hello) wp_trash_post($hello->ID);
    $sample = get_page_by_path('sample-page', OBJECT, 'page');
    if ($sample && !isset($created['home'])) wp_trash_post($sample->ID);
    elseif ($sample) wp_trash_post($sample->ID);

    update_option('lts_pages_built_v1', 1);
}, 20 );
