<?php
// Update siteurl and home to HTTPS
require '/var/www/html/wp-load.php';
$home = getenv('WP_HOME') ?: 'https://lts-staging.khraim.me';
update_option('siteurl', $home);
update_option('home', $home);
echo "Updated siteurl and home to: $home\n";
