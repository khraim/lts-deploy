<?php
// Activate lts-theme on startup.
require '/var/www/html/wp-load.php';
switch_theme( 'blocksy', 'lts-theme' );
echo "Theme activated: lts-theme\n";
unlink( __FILE__ );
?>