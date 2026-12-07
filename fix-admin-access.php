<?php
// Fix admin access: deactivate Solid Security and reset admin role.
require '/var/www/html/wp-load.php';
// Deactivate Solid Security
deactivate_plugins( 'better-wp-security/better-wp-security.php' );
echo "Solid Security deactivated\n";
// Reset admin user role
$user = get_user_by( 'login', 'admin' );
if ( $user ) {
    $user->set_role( 'administrator' );
    echo "Admin role set for user: admin\n";
}
// Remove Solid Security's user groups override
delete_option( 'itsec_user_groups' );
echo "User groups cleared\n";
unlink( __FILE__ );
?>