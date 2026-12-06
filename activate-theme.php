<?php
// Activate lts-theme (child of blocksy) on startup.
require '/var/www/html/wp-load.php';
update_option( 'template', 'blocksy' );
update_option( 'stylesheet', 'lts-theme' );
echo "Theme activated: lts-theme (parent: blocksy)\n";
unlink( __FILE__ );
?>