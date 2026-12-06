<?php
/**
 * Pattern: LTS Contact block.
 *
 * @package lts-theme
 */
register_block_pattern(
    'lts/contact-block',
    [
        'title'      => __( 'LTS Contact Block', 'lts-theme' ),
        'categories' => [ 'lts' ],
        'content'    => '
<!-- wp:group {"className":"lts-section","layout":{"type":"constrained"}} -->
<div class="wp-block-group lts-section">
  <!-- wp:heading {"className":"lts-section__title"} --><h2 class="wp-block-heading lts-section__title">Contact us</h2><!-- /wp:heading -->
  <!-- wp:paragraph --><p><strong>Phone / WhatsApp:</strong> <a class="lts-phone" href="https://wa.me/962796040713" target="_blank" rel="noopener">+962 79 604 0713</a></p><!-- /wp:paragraph -->
  <!-- wp:paragraph --><p><strong>Email:</strong> <a href="mailto:ahmad@lts.edu.jo">ahmad@lts.edu.jo</a></p><!-- /wp:paragraph -->
  <!-- wp:paragraph --><p><strong>Address:</strong> Beta St 12, Amman, Jordan</p><!-- /wp:paragraph -->
  <!-- wp:paragraph --><p><strong>Hours:</strong> Sun–Tue 7:00 AM–2:30 PM · Wed–Thu 7:00 AM–3:30 PM · Fri closed · Sat 9:00 AM–2:00 PM</p><!-- /wp:paragraph -->
  <!-- wp:paragraph --><p><strong>Location:</strong> <a href="https://goo.gl/maps/8Kikpuvevx5FbrnJA" target="_blank" rel="noopener">View on Google Maps</a></p><!-- /wp:paragraph -->
  <!-- wp:paragraph --><p><strong>Social:</strong> <a href="https://www.instagram.com/loulouat.tareq" target="_blank" rel="noopener">Instagram</a> · <a href="https://www.facebook.com/loulouat.tareq" target="_blank" rel="noopener">Facebook</a> · <a href="https://www.tiktok.com/@loulouat.tareq" target="_blank" rel="noopener">TikTok</a> · <a href="https://www.youtube.com/@Loulouat_tareq" target="_blank" rel="noopener">YouTube</a></p><!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
',
    ]
);