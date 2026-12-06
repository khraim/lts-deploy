<?php
/**
 * Pattern: LTS Mission / intro block.
 *
 * @package lts-theme
 */
register_block_pattern(
    'lts/intro-mission',
    [
        'title'      => __( 'LTS Mission', 'lts-theme' ),
        'categories' => [ 'lts' ],
        'content'    => '
<!-- wp:group {"className":"lts-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group lts-section">
  <!-- wp:heading {"className":"lts-section__title"} -->
  <h2 class="wp-block-heading lts-section__title">Our mission</h2>
  <!-- /wp:heading -->
  <!-- wp:paragraph -->
  <p>We believe every child carries a pearl of potential. Our role is to polish it — with knowledge, character and care — so it shines in the world.</p>
  <!-- /wp:paragraph -->
  <!-- wp:paragraph -->
  <p>From kindergarten through primary, we pair a rigorous Arabic-and-English curriculum with the warmth of a family school.</p>
  <!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
',
    ]
);