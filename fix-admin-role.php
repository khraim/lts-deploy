<?php
// Fix admin user role on startup.
require '/var/www/html/wp-load.php';
$user = get_user_by( 'login', 'admin' );
if ( $user ) {
    $user->set_role( 'administrator' );
    echo "Admin role set for user: admin\n";
}
// Also ensure the Polylang option is set.
$o = get_option( 'polylang', [] );
if ( ! is_array( $o ) ) $o = [];
$o['force_lang'] = 1;
$o['hide_default'] = 1;
$o['default_lang'] = 'ar';
$o['redirect_lang'] = 0;
$o['browser'] = 0;
update_option( 'polylang', $o );
flush_rewrite_rules( true );
echo "Polylang configured\n";
unlink( __FILE__ );
?>