<?php
/**
 * Pattern: LTS Hero (home)
 *
 * @package lts-theme
 */
register_block_pattern(
    'lts/hero-home',
    [
        'title'       => __( 'LTS Hero', 'lts-theme' ),
        'categories'  => [ 'lts' ],
        'description' => __( 'Full-width hero with title, lede and two CTAs.', 'lts-theme' ),
        'content'     => '
<!-- wp:group {"className":"lts-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group lts-hero">
  <!-- wp:heading {"level":1,"className":"lts-hero__title"} -->
  <h1 class="wp-block-heading lts-hero__title">Luolouat Tariq Schools</h1>
  <!-- /wp:heading -->
  <!-- wp:paragraph {"className":"lts-hero__lede"} -->
  <p class="lts-hero__lede">Thirty years of nurturing confident, curious learners in Tabarbour, Amman.</p>
  <!-- /wp:paragraph -->
  <!-- wp:buttons -->
  <div class="wp-block-buttons">
    <!-- wp:button {"className":"lts-btn lts-btn--primary"} -->
    <div class="wp-block-button lts-btn lts-btn--primary"><a class="wp-block-button__link wp-element-button" href="/admissions/">Apply for admission</a></div>
    <!-- /wp:button -->
    <!-- wp:button {"className":"lts-btn lts-btn--ghost"} -->
    <div class="wp-block-button lts-btn lts-btn--ghost"><a class="wp-block-button__link wp-element-button" href="/about/">Discover our school</a></div>
    <!-- /wp:button -->
  </div>
  <!-- /wp:buttons -->
</div>
<!-- /wp:group -->
',
    ]
);