<?php
// Debug: dump WP constants
require '/var/www/html/wp-load.php';
echo "WP_HOME: " . (defined('WP_HOME') ? WP_HOME : 'NOT DEFINED') . "\n";
echo "WP_SITEURL: " . (defined('WP_SITEURL') ? WP_SITEURL : 'NOT DEFINED') . "\n";
echo "WP_CONTENT_URL: " . (defined('WP_CONTENT_URL') ? WP_CONTENT_URL : 'NOT DEFINED') . "\n";
echo "is_ssl: " . (is_ssl() ? 'true' : 'false') . "\n";
echo "siteurl option: " . get_option('siteurl') . "\n";
echo "home option: " . get_option('home') . "\n";
?>