<?php
/**
 * Uninstall handler — runs when the plugin is deleted from WP Admin.
 *
 * @package Elementor_Advanced_Parallax_Pro
 */

// Abort if not called by WordPress.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

/*------------------------------------------------------------------
 * Clean up plugin options.
 *-----------------------------------------------------------------*/
delete_option( 'eapp_version' );
delete_option( 'eapp_settings' );

/*------------------------------------------------------------------
 * Clean up post meta stored by the plugin.
 *-----------------------------------------------------------------*/
global $wpdb;

// Remove all Elementor meta that stores our parallax settings.
// Elementor stores widget/section settings inside serialised post meta
// (_elementor_data), so we don't touch that — it is managed by Elementor.
// We only remove any standalone meta keys our plugin may have added.
$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    "DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '_eapp_%'"
);

/*------------------------------------------------------------------
 * Clean up transients.
 *-----------------------------------------------------------------*/
$wpdb->query( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_eapp_%' OR option_name LIKE '_transient_timeout_eapp_%'"
);
