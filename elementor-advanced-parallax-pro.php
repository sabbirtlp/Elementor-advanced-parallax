<?php
/**
 * Plugin Name:       Elementor Advanced Parallax Pro
 * Plugin URI:        https://developer.example.com/elementor-advanced-parallax-pro
 * Description:       Ultra-smooth, GPU-accelerated parallax effects for Elementor — mouse move, scroll parallax, 3D depth, floating animations, tilt hover, multi-layer parallax, and cinematic motion presets.
 * Version:           1.0.0
 * Author:            Developer Studio
 * Author URI:        https://developer.example.com
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       elementor-advanced-parallax-pro
 * Domain Path:       /languages
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Tested up to:      6.7
 * Elementor tested up to: 3.25
 *
 * @package Elementor_Advanced_Parallax_Pro
 */

// Abort if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/*------------------------------------------------------------------
 * Constants
 *-----------------------------------------------------------------*/
define( 'EAPP_VERSION',     '1.0.0' );
define( 'EAPP_PLUGIN_FILE', __FILE__ );
define( 'EAPP_PLUGIN_DIR',  plugin_dir_path( __FILE__ ) );
define( 'EAPP_PLUGIN_URL',  plugin_dir_url( __FILE__ ) );
define( 'EAPP_PLUGIN_BASE', plugin_basename( __FILE__ ) );
define( 'EAPP_MIN_ELEMENTOR_VERSION', '3.5.0' );
define( 'EAPP_MIN_PHP_VERSION', '7.4' );

/*------------------------------------------------------------------
 * Autoloader
 *-----------------------------------------------------------------*/
spl_autoload_register( function ( $class ) {

    $namespace = 'Elementor_Advanced_Parallax_Pro\\';

    if ( 0 !== strpos( $class, $namespace ) ) {
        return;
    }

    $relative = str_replace( $namespace, '', $class );
    $relative = strtolower( $relative );
    $relative = str_replace( '_', '-', $relative );
    $relative = str_replace( '\\', DIRECTORY_SEPARATOR, $relative );

    $dirs = array( 'includes', 'controls', 'render' );

    foreach ( $dirs as $dir ) {
        $path = EAPP_PLUGIN_DIR . $dir . DIRECTORY_SEPARATOR . 'class-' . $relative . '.php';
        if ( file_exists( $path ) ) {
            require_once $path;
            return;
        }
    }
} );

/*------------------------------------------------------------------
 * Plugin activation hook
 *-----------------------------------------------------------------*/
register_activation_hook( __FILE__, function () {
    if ( version_compare( PHP_VERSION, EAPP_MIN_PHP_VERSION, '<' ) ) {
        deactivate_plugins( EAPP_PLUGIN_BASE );
        wp_die(
            sprintf(
                /* translators: %s: Minimum PHP version */
                esc_html__( 'Elementor Advanced Parallax Pro requires PHP %s or higher.', 'elementor-advanced-parallax-pro' ),
                EAPP_MIN_PHP_VERSION
            )
        );
    }
    update_option( 'eapp_version', EAPP_VERSION );
} );

/*------------------------------------------------------------------
 * Bootstrap
 *-----------------------------------------------------------------*/
add_action( 'plugins_loaded', function () {

    // Load text domain.
    load_plugin_textdomain(
        'elementor-advanced-parallax-pro',
        false,
        dirname( EAPP_PLUGIN_BASE ) . '/languages/'
    );

    // Elementor dependency check.
    if ( ! did_action( 'elementor/loaded' ) ) {
        add_action( 'admin_notices', function () {
            $message = esc_html__( 'Elementor Advanced Parallax Pro requires Elementor to be installed and activated.', 'elementor-advanced-parallax-pro' );
            printf( '<div class="notice notice-error"><p>%s</p></div>', $message ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        } );
        return;
    }

    // Elementor version check.
    if ( ! version_compare( ELEMENTOR_VERSION, EAPP_MIN_ELEMENTOR_VERSION, '>=' ) ) {
        add_action( 'admin_notices', function () {
            $message = sprintf(
                /* translators: %s: Minimum Elementor version */
                esc_html__( 'Elementor Advanced Parallax Pro requires Elementor %s or higher.', 'elementor-advanced-parallax-pro' ),
                EAPP_MIN_ELEMENTOR_VERSION
            );
            printf( '<div class="notice notice-error"><p>%s</p></div>', $message ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        } );
        return;
    }

    // Initialize the plugin singleton.
    \Elementor_Advanced_Parallax_Pro\Plugin::instance();

} );
