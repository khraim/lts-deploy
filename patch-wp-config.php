<?php
// Patch wp-config.php created by the web installer so it works behind HTTPS reverse proxy.
$path = '/var/www/html/wp-config.php';
if ( ! file_exists( $path ) ) { exit(0); }
$c = file_get_contents( $path );
$marker = '/* LTS proxy/URL fix */';
if ( strpos( $c, $marker ) !== false ) { echo "wp-config already patched\n"; exit(0); }
$inject = <<<INJECT

{$marker}
\$__lts_home = getenv('WP_HOME') ?: getenv('WP_SITEURL');
if (\$__lts_home) { define('WP_HOME', \$__lts_home); define('WP_SITEURL', \$__lts_home); }
if (!defined('FORCE_SSL_ADMIN')) { define('FORCE_SSL_ADMIN', false); }
\$_SERVER['HTTPS'] = 'on';
\$_SERVER['SERVER_PORT'] = 443;
\$_SERVER['REQUEST_SCHEME'] = 'https';

INJECT;
$needle = "/* That's all, stop editing! Happy publishing. */";
if ( strpos( $c, $needle ) === false ) { echo "wp-config marker not found\n"; exit(0); }
file_put_contents( $path, str_replace( $needle, $inject . $needle, $c ) );
echo "wp-config patched\n";
