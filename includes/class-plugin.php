<?php
/**
 * Singleton plugin loader.
 *
 * @package Elementor_Advanced_Parallax_Pro
 */

namespace Elementor_Advanced_Parallax_Pro;

// Abort if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Plugin
 *
 * Central orchestrator that initialises all subsystems.
 */
final class Plugin {

    /**
     * Singleton instance.
     *
     * @var Plugin|null
     */
    private static $instance = null;

    /**
     * Assets Manager instance.
     *
     * @var Assets_Manager
     */
    public $assets;

    /**
     * Elementor Integration instance.
     *
     * @var Elementor_Integration
     */
    public $elementor;

    /**
     * Presets Manager instance.
     *
     * @var Presets_Manager
     */
    public $presets;

    /**
     * Return the singleton instance.
     *
     * @return Plugin
     */
    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor — private to enforce singleton.
     */
    private function __construct() {
        $this->init_subsystems();
        $this->register_hooks();
    }

    /**
     * Prevent cloning.
     */
    private function __clone() {}

    /**
     * Prevent unserialization.
     *
     * @throws \Exception Always.
     */
    public function __wakeup() {
        throw new \Exception( 'Cannot unserialise singleton.' );
    }

    /*------------------------------------------------------------------
     * Initialisation
     *-----------------------------------------------------------------*/

    /**
     * Boot subsystems.
     */
    private function init_subsystems() {
        $this->assets    = new Assets_Manager();
        $this->presets   = new Presets_Manager();
        $this->elementor = new Elementor_Integration();
    }

    /**
     * Register global WordPress hooks.
     */
    private function register_hooks() {

        // Add "Settings" link on the plugins list page.
        add_filter( 'plugin_action_links_' . EAPP_PLUGIN_BASE, array( $this, 'add_action_links' ) );
    }

    /**
     * Add plugin action links.
     *
     * @param array $links Existing links.
     * @return array
     */
    public function add_action_links( $links ) {
        $custom = array(
            '<a href="https://developer.example.com/docs/elementor-advanced-parallax-pro" target="_blank" rel="noopener">' . esc_html__( 'Docs', 'elementor-advanced-parallax-pro' ) . '</a>',
        );
        return array_merge( $custom, $links );
    }
}
