<?php
/**
 * Pattern: LTS Stats (30 years, students, etc.).
 *
 * @package lts-theme
 */
register_block_pattern(
    'lts/stats',
    [
        'title'      => __( 'LTS Stats', 'lts-theme' ),
        'categories' => [ 'lts' ],
        'content'    => '
<!-- wp:group {"className":"lts-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group lts-section">
  <!-- wp:group {"className":"lts-grid","layout":{"type":"constrained"}} -->
  <div class="wp-block-group lts-grid">
    <!-- wp:group {"className":"lts-card"} --><div class="wp-block-group lts-card"><p style="font-size:2.5rem;font-family:Fraunces,serif;color:var(--lts-forest);margin:0">30+</p><p class="lts-card__body">Years of service</p></div><!-- /wp:group -->
    <!-- wp:group {"className":"lts-card"} --><div class="wp-block-group lts-card"><p style="font-size:2.5rem;font-family:Fraunces,serif;color:var(--lts-forest);margin:0">2</p><p class="lts-card__body">Programs (KG &amp; Primary)</p></div><!-- /wp:group -->
    <!-- wp:group {"className":"lts-card"} --><div class="wp-block-group lts-card"><p style="font-size:2.5rem;font-family:Fraunces,serif;color:var(--lts-forest);margin:0">1</p><p class="lts-card__body">Campus in Tabarbour</p></div><!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</div>
<!-- /wp:group -->
',
    ]
);