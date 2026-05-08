<?php
/**
 * Smart asset loading — enqueue CSS/JS only when parallax effects are active.
 *
 * @package Elementor_Advanced_Parallax_Pro
 */

namespace Elementor_Advanced_Parallax_Pro;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Assets_Manager
 */
class Assets_Manager {

    /**
     * Constructor.
     */
    public function __construct() {
        // Register assets on both frontend and preview contexts.
        add_action( 'wp_enqueue_scripts', array( $this, 'register_frontend_assets' ) );

        // Editor panel assets.
        add_action( 'elementor/editor/after_enqueue_scripts', array( $this, 'enqueue_editor_assets' ) );

        // Preview iframe — always load so effects render in editor.
        add_action( 'elementor/preview/enqueue_scripts', array( $this, 'enqueue_preview_assets' ) );
        add_action( 'elementor/preview/enqueue_styles', array( $this, 'enqueue_preview_styles' ) );

        // Frontend — conditional loading.
        add_action( 'elementor/frontend/after_enqueue_scripts', array( $this, 'maybe_enqueue_frontend' ) );
    }

    /*------------------------------------------------------------------
     * Registration
     *-----------------------------------------------------------------*/

    /**
     * Register (but don't enqueue) frontend assets.
     */
    public function register_frontend_assets() {

        wp_register_style(
            'eapp-parallax',
            EAPP_PLUGIN_URL . 'assets/css/parallax.css',
            array(),
            EAPP_VERSION
        );

        // Main parallax engine — pure vanilla JS, no jQuery dependency.
        wp_register_script(
            'eapp-parallax-engine',
            EAPP_PLUGIN_URL . 'assets/js/parallax-engine.js',
            array(),
            EAPP_VERSION,
            true
        );

        wp_register_script(
            'eapp-scroll-engine',
            EAPP_PLUGIN_URL . 'assets/js/scroll-engine.js',
            array(),
            EAPP_VERSION,
            true
        );

        wp_register_script(
            'eapp-mouse-engine',
            EAPP_PLUGIN_URL . 'assets/js/mouse-engine.js',
            array(),
            EAPP_VERSION,
            true
        );

        wp_register_script(
            'eapp-layer-engine',
            EAPP_PLUGIN_URL . 'assets/js/layer-engine.js',
            array(),
            EAPP_VERSION,
            true
        );
    }

    /*------------------------------------------------------------------
     * Editor panel
     *-----------------------------------------------------------------*/

    /**
     * Enqueue scripts in the Elementor editor panel.
     */
    public function enqueue_editor_assets() {

        wp_enqueue_style(
            'eapp-editor',
            EAPP_PLUGIN_URL . 'assets/css/editor.css',
            array(),
            EAPP_VERSION
        );

        wp_enqueue_script(
            'eapp-editor',
            EAPP_PLUGIN_URL . 'assets/js/editor.js',
            array( 'elementor-editor', 'jquery' ),
            EAPP_VERSION,
            true
        );

        wp_localize_script( 'eapp-editor', 'eappEditor', array(
            'presets' => Presets_Manager::get_presets(),
            'i18n'    => array(
                'panelTitle'  => __( 'Advanced Parallax Pro', 'elementor-advanced-parallax-pro' ),
                'presetLabel' => __( 'Apply Preset', 'elementor-advanced-parallax-pro' ),
            ),
        ) );
    }

    /*------------------------------------------------------------------
     * Preview iframe — always load for editor preview
     *-----------------------------------------------------------------*/

    /**
     * Enqueue styles in the preview iframe.
     */
    public function enqueue_preview_styles() {
        wp_enqueue_style( 'eapp-parallax' );
    }

    /**
     * Enqueue all engines inside the Elementor preview iframe.
     */
    public function enqueue_preview_assets() {
        // Ensure registered.
        $this->register_frontend_assets();

        wp_enqueue_style( 'eapp-parallax' );
        wp_enqueue_script( 'eapp-parallax-engine' );
        wp_enqueue_script( 'eapp-scroll-engine' );
        wp_enqueue_script( 'eapp-mouse-engine' );
        wp_enqueue_script( 'eapp-layer-engine' );

        wp_localize_script( 'eapp-parallax-engine', 'eappConfig', array(
            'isEditor' => true,
        ) );
    }

    /*------------------------------------------------------------------
     * Frontend — conditional
     *-----------------------------------------------------------------*/

    /**
     * Only enqueue on frontend pages that actually use parallax effects.
     */
    public function maybe_enqueue_frontend() {

        // Skip if inside Elementor preview — already handled.
        if ( \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
            return;
        }

        $post_id = get_the_ID();
        if ( ! $post_id ) {
            return;
        }

        $elementor_data = get_post_meta( $post_id, '_elementor_data', true );
        if ( empty( $elementor_data ) ) {
            return;
        }

        // Fast string search for our enable flag.
        if ( false === strpos( $elementor_data, '"eapp_enable":"yes"' ) &&
             false === strpos( $elementor_data, '"eapp_enable": "yes"' ) ) {
            return;
        }

        // Page uses parallax — enqueue.
        wp_enqueue_style( 'eapp-parallax' );
        wp_enqueue_script( 'eapp-parallax-engine' );
        wp_enqueue_script( 'eapp-scroll-engine' );
        wp_enqueue_script( 'eapp-mouse-engine' );
        wp_enqueue_script( 'eapp-layer-engine' );

        wp_localize_script( 'eapp-parallax-engine', 'eappConfig', array(
            'isEditor' => false,
        ) );
    }
}
