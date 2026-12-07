<?php
// Debug: dump admin user role.
add_action( 'init', function () {
    $user = get_user_by( 'login', 'admin' );
    if ( $user ) {
        error_log( 'Admin user role: ' . implode( ', ', $user->roles ) );
        error_log( 'Admin user caps: ' . implode( ', ', array_keys( $user->allcaps ) ) );
    } else {
        error_log( 'Admin user not found' );
    }
}, 1 );
