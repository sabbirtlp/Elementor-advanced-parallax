<?php
/**
 * Hooks into Elementor to register controls and render parallax attributes.
 *
 * @package Elementor_Advanced_Parallax_Pro
 */

namespace Elementor_Advanced_Parallax_Pro;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Elementor_Integration
 */
class Elementor_Integration {

    /**
     * Constructor.
     */
    public function __construct() {
        // Register controls on sections, containers, columns, and widgets.
        add_action( 'elementor/element/section/section_advanced/after_section_end', array( $this, 'register_controls' ), 10, 2 );
        add_action( 'elementor/element/container/section_layout/after_section_end', array( $this, 'register_controls' ), 10, 2 );
        add_action( 'elementor/element/column/section_advanced/after_section_end', array( $this, 'register_controls' ), 10, 2 );
        add_action( 'elementor/element/common/_section_style/after_section_end', array( $this, 'register_controls' ), 10, 2 );

        // Render data-attributes on the frontend element wrapper.
        add_action( 'elementor/frontend/section/before_render', array( $this, 'before_render' ) );
        add_action( 'elementor/frontend/container/before_render', array( $this, 'before_render' ) );
        add_action( 'elementor/frontend/column/before_render', array( $this, 'before_render' ) );
        add_action( 'elementor/frontend/widget/before_render', array( $this, 'before_render' ) );

        // Inject layer markup after the element opens.
        add_action( 'elementor/frontend/section/after_render', array( $this, 'after_render' ) );
        add_action( 'elementor/frontend/container/after_render', array( $this, 'after_render' ) );
    }

    /*------------------------------------------------------------------
     * Controls registration
     *-----------------------------------------------------------------*/

    /**
     * Register all parallax controls for an element.
     *
     * @param \Elementor\Element_Base $element The element.
     * @param array                   $args    Section args.
     */
    public function register_controls( $element, $args ) {
        $controls = new Parallax_Controls();
        $controls->register( $element );
    }

    /*------------------------------------------------------------------
     * Render
     *-----------------------------------------------------------------*/

    /**
     * Add data-* attributes to the element wrapper so the JS engine can
     * pick them up.
     *
     * @param \Elementor\Element_Base $element The element being rendered.
     */
    public function before_render( $element ) {
        $render = new Render_Engine();
        $render->before_render( $element );
    }

    /**
     * Inject additional markup (layer containers) after the element opens.
     *
     * @param \Elementor\Element_Base $element The element being rendered.
     */
    public function after_render( $element ) {
        $render = new Render_Engine();
        $render->after_render( $element );
    }
}
