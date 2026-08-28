<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

class Roles {

    public static function create_roles(): void {
        // Create fms_user role
        add_role( 'fms_user', 'FMS User', [
            'read'           => true,
            'fms_ask_fatwa'  => true,
        ]);

        // Create fms_staff role
        add_role( 'fms_staff', 'FMS Staff', [
            'read'                => true,
            'fms_manage_fatwas'   => true,
            'fms_answer_fatwas'   => true,
            'fms_publish_fatwas'  => true,
            'edit_posts'          => true,
            'edit_others_posts'   => true,
            'publish_posts'       => true,
            'read_private_posts'  => true,
            'edit_published_posts'=> true,
        ]);

        // Give admin the staff caps too
        $admin = get_role( 'administrator' );
        if ( $admin ) {
            $admin->add_cap( 'fms_manage_fatwas' );
            $admin->add_cap( 'fms_answer_fatwas' );
            $admin->add_cap( 'fms_publish_fatwas' );
            $admin->add_cap( 'fms_ask_fatwa' );
        }

        // Give subscriber the user cap
        $subscriber = get_role( 'subscriber' );
        if ( $subscriber ) {
            $subscriber->add_cap( 'fms_ask_fatwa' );
        }
    }

    public static function remove_roles(): void {
        remove_role( 'fms_user' );
        remove_role( 'fms_staff' );

        // Remove custom capabilities from core roles
        $fms_caps = [ 'fms_manage_fatwas', 'fms_answer_fatwas', 'fms_publish_fatwas', 'fms_ask_fatwa' ];
        foreach ( [ 'administrator', 'subscriber' ] as $role_name ) {
            $role = get_role( $role_name );
            if ( $role ) {
                foreach ( $fms_caps as $cap ) {
                    $role->remove_cap( $cap );
                }
            }
        }
    }
}
