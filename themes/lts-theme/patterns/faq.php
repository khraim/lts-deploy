<?php
/**
 * Pattern: LTS FAQ.
 *
 * @package lts-theme
 */
register_block_pattern(
    'lts/faq',
    [
        'title'      => __( 'LTS FAQ', 'lts-theme' ),
        'categories' => [ 'lts' ],
        'content'    => '
<!-- wp:group {"className":"lts-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group lts-section">
  <!-- wp:heading {"className":"lts-section__title"} --><h2 class="wp-block-heading lts-section__title">Frequently asked questions</h2><!-- /wp:heading -->
  <!-- wp:details --><details class="wp-block-details"><summary>What ages do you accept?</summary><p>Kindergarten (4–5) and Primary (Grades 1–6).</p></details><!-- /wp:details -->
  <!-- wp:details --><details class="wp-block-details"><summary>Is the school bilingual?</summary><p>Yes — Arabic and English, with Polylang powering the two language versions of the site.</p></details><!-- /wp:details -->
  <!-- wp:details --><details class="wp-block-details"><summary>How do I apply?</summary><p>Complete the online admissions form on the Admissions page.</p></details><!-- /wp:details -->
</div>
<!-- /wp:group -->
',
    ]
);