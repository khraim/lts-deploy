<?php
/**
 * Pattern: LTS Programs grid (KG / Primary).
 *
 * @package lts-theme
 */
register_block_pattern(
    'lts/programs-grid',
    [
        'title'      => __( 'LTS Programs Grid', 'lts-theme' ),
        'categories' => [ 'lts' ],
        'content'    => '
<!-- wp:group {"className":"lts-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group lts-section">
  <!-- wp:heading {"className":"lts-section__title"} -->
  <h2 class="wp-block-heading lts-section__title">Our programs</h2>
  <!-- /wp:heading -->
  <!-- wp:group {"className":"lts-grid","layout":{"type":"constrained"}} -->
  <div class="wp-block-group lts-grid">
    <!-- wp:group {"className":"lts-card"} -->
    <div class="wp-block-group lts-card">
      <!-- wp:heading {"level":3,"className":"lts-card__title"} --><h3 class="wp-block-heading lts-card__title">Kindergarten</h3><!-- /wp:heading -->
      <!-- wp:paragraph {"className":"lts-card__body"} --><p class="lts-card__body">Ages 4–5. Play-based learning, Arabic and English immersion, and the first steps of reading and number sense.</p><!-- /wp:paragraph -->
      <!-- wp:paragraph --><p><a href="/kindergarten/">Learn more →</a></p><!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
    <!-- wp:group {"className":"lts-card"} -->
    <div class="wp-block-group lts-card">
      <!-- wp:heading {"level":3,"className":"lts-card__title"} --><h3 class="wp-block-heading lts-card__title">Primary School</h3><!-- /wp:heading -->
      <!-- wp:paragraph {"className":"lts-card__body"} --><p class="lts-card__body">Grades 1–6. A balanced curriculum of Arabic, English, maths, science and the arts, in small classes.</p><!-- /wp:paragraph -->
      <!-- wp:paragraph --><p><a href="/primary/">Learn more →</a></p><!-- /wp:paragraph -->
    </div>
    <!-- /wp:group -->
  </div>
  <!-- /wp:group -->
</div>
<!-- /wp:group -->
',
    ]
);