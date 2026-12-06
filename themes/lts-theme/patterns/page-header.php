<?php
/**
 * Pattern: LTS Page header (title + breadcrumb-ish lede).
 *
 * @package lts-theme
 */
register_block_pattern(
    'lts/page-header',
    [
        'title'      => __( 'LTS Page Header', 'lts-theme' ),
        'categories' => [ 'lts' ],
        'content'    => '
<!-- wp:group {"className":"lts-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group lts-section" style="padding-bottom:1rem">
  <!-- wp:heading {"level":1,"className":"lts-section__title"} --><h1 class="wp-block-heading lts-section__title">Page title</h1><!-- /wp:heading -->
  <!-- wp:paragraph --><p class="lts-card__body">A short description of this page.</p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
',
    ]
);