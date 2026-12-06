<?php
/**
 * Pattern: LTS Admissions CTA.
 *
 * @package lts-theme
 */
register_block_pattern(
    'lts/cta-admissions',
    [
        'title'      => __( 'LTS Admissions CTA', 'lts-theme' ),
        'categories' => [ 'lts' ],
        'content'    => '
<!-- wp:group {"className":"lts-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group lts-section" style="text-align:center">
  <!-- wp:heading {"className":"lts-section__title"} --><h2 class="wp-block-heading lts-section__title">Ready to join LTS?</h2><!-- /wp:heading -->
  <!-- wp:paragraph --><p>Applications are open for the upcoming academic year. Complete the online form in a few minutes.</p><!-- /wp:paragraph -->
  <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
  <div class="wp-block-buttons">
    <!-- wp:button {"className":"lts-btn lts-btn--primary"} --><div class="wp-block-button lts-btn lts-btn--primary"><a class="wp-block-button__link wp-element-button" href="/admissions/">Start your application</a></div><!-- /wp:button -->
  </div>
  <!-- /wp:buttons -->
</div>
<!-- /wp:group -->
',
    ]
);