<?php
/**
 * Pattern: LTS Values (4-up).
 *
 * @package lts-theme
 */
register_block_pattern(
    'lts/values',
    [
        'title'      => __( 'LTS Values', 'lts-theme' ),
        'categories' => [ 'lts' ],
        'content'    => '
<!-- wp:group {"className":"lts-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group lts-section">
  <!-- wp:heading {"className":"lts-section__title"} --><h2 class="wp-block-heading lts-section__title">What we stand for</h2><!-- /wp:heading -->
  <!-- wp:group {"className":"lts-grid","layout":{"type":"constrained"}} -->
  <div class="wp-block-group lts-grid">
    <!-- wp:group {"className":"lts-card"} --><div class="wp-block-group lts-card"><h3 class="lts-card__title">Care</h3><p class="lts-card__body">Every child is known by name and nurtured as an individual.</p></div><!-- /wp:group -->
    <!-- wp:group {"className":"lts-card"} --><div class="wp-block-group lts-card"><h3 class="lts-card__title">Rigour</h3><p class="lts-card__body">High expectations in Arabic, English, maths and science.</p></div><!-- /wp:group -->
    <!-- wp:group {"className":"lts-card"} --><div class="wp-block-group lts-card"><h3 class="lts-card__title">Character</h3><p class="lts-card__body">Respect, responsibility and service to others.</p></div><!-- /wp:group -->
    <!-- wp:group {"className":"lts-card"} --><div class="wp-block-group lts-card"><h3 class="lts-card__title">Curiosity</h3><p class="lts-card__body">Questions are welcome; discovery is celebrated.</p></div><!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</div>
<!-- /wp:group -->
',
    ]
);