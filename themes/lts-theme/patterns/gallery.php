<?php
/**
 * Pattern: LTS Gallery (image grid).
 *
 * @package lts-theme
 */
register_block_pattern(
    'lts/gallery',
    [
        'title'      => __( 'LTS Gallery', 'lts-theme' ),
        'categories' => [ 'lts' ],
        'content'    => '
<!-- wp:group {"className":"lts-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group lts-section">
  <!-- wp:heading {"className":"lts-section__title"} --><h2 class="wp-block-heading lts-section__title">Life at LTS</h2><!-- /wp:heading -->
  <!-- wp:gallery {"columns":3,"linkTo":"none"} -->
  <figure class="wp-block-gallery has-nested-images columns-3 is-cropped">
    <!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="" alt=""/></figure><!-- /wp:image -->
    <!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="" alt=""/></figure><!-- /wp:image -->
    <!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="" alt=""/></figure><!-- /wp:image -->
    <!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="" alt=""/></figure><!-- /wp:image -->
    <!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="" alt=""/></figure><!-- /wp:image -->
    <!-- wp:image {"sizeSlug":"large"} --><figure class="wp-block-image size-large"><img src="" alt=""/></figure><!-- /wp:image -->
  </figure>
  <!-- /wp:gallery -->
</div>
<!-- /wp:group -->
',
    ]
);