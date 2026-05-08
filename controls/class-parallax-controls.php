<?php
/**
 * Registers all Elementor panel controls for the parallax system.
 *
 * @package Elementor_Advanced_Parallax_Pro
 */

namespace Elementor_Advanced_Parallax_Pro;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Parallax_Controls
 */
class Parallax_Controls {

    /**
     * Register all controls on a given element.
     *
     * @param \Elementor\Element_Base $element The Elementor element.
     */
    public function register( $element ) {

        $element->start_controls_section( 'eapp_section', array(
            'label' => __( '✦ Advanced Parallax Pro', 'elementor-advanced-parallax-pro' ),
            'tab'   => Controls_Manager::TAB_ADVANCED,
        ) );

        /*-- Enable Toggle --*/
        $element->add_control( 'eapp_enable', array(
            'label'        => __( 'Enable Parallax', 'elementor-advanced-parallax-pro' ),
            'type'         => Controls_Manager::SWITCHER,
            'default'      => '',
            'label_on'     => __( 'On', 'elementor-advanced-parallax-pro' ),
            'label_off'    => __( 'Off', 'elementor-advanced-parallax-pro' ),
            'return_value' => 'yes',
            'render_type'  => 'template',
            'frontend_available' => true,
        ) );

        /*-- Preset Selector --*/
        $element->add_control( 'eapp_preset', array(
            'label'       => __( 'Apply Preset', 'elementor-advanced-parallax-pro' ),
            'type'        => Controls_Manager::SELECT,
            'default'     => '',
            'options'     => $this->get_preset_options(),
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_preset_divider', array(
            'type' => Controls_Manager::DIVIDER,
            'condition' => array( 'eapp_enable' => 'yes' ),
        ) );

        /*-- Effect Type --*/
        $element->add_control( 'eapp_effect_type', array(
            'label'   => __( 'Effect Type', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'scroll_parallax',
            'options' => array(
                'scroll_parallax' => __( 'Scroll Parallax', 'elementor-advanced-parallax-pro' ),
                'bg_parallax'     => __( 'Background Parallax (Henrybuilt)', 'elementor-advanced-parallax-pro' ),
                'scroll_reveal'   => __( 'Scroll Reveal Fade-Up', 'elementor-advanced-parallax-pro' ),
                'mouse_move'      => __( 'Mouse Move', 'elementor-advanced-parallax-pro' ),
                '3d_depth'        => __( '3D Depth', 'elementor-advanced-parallax-pro' ),
                'floating'        => __( 'Floating Animation', 'elementor-advanced-parallax-pro' ),
                'tilt_hover'      => __( 'Tilt Hover', 'elementor-advanced-parallax-pro' ),
                'multi_layer'     => __( 'Multi-Layer Parallax', 'elementor-advanced-parallax-pro' ),
                'zoom_scroll'     => __( 'Zoom on Scroll', 'elementor-advanced-parallax-pro' ),
                'rotate_scroll'   => __( 'Rotate on Scroll', 'elementor-advanced-parallax-pro' ),
                'blur_depth'      => __( 'Blur Depth', 'elementor-advanced-parallax-pro' ),
                'opacity_motion'  => __( 'Opacity Motion', 'elementor-advanced-parallax-pro' ),
            ),
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        /*-- Motion Controls --*/
        $this->register_motion_controls( $element );

        /*-- Layer Controls --*/
        $this->register_layer_controls( $element );

        /*-- Responsive Controls --*/
        $this->register_responsive_controls( $element );

        $element->end_controls_section();
    }

    /**
     * Register motion / physics sliders.
     *
     * @param \Elementor\Element_Base $element The element.
     */
    private function register_motion_controls( $element ) {

        $element->add_control( 'eapp_motion_heading', array(
            'label'     => __( 'Motion Controls', 'elementor-advanced-parallax-pro' ),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
            'condition' => array( 'eapp_enable' => 'yes' ),
        ) );

        $element->add_control( 'eapp_speed', array(
            'label'   => __( 'Speed', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 1, 'max' => 20, 'step' => 1 ) ),
            'default' => array( 'size' => 5, 'unit' => 'px' ),
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_direction', array(
            'label'   => __( 'Direction', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'both',
            'options' => array(
                'vertical'   => __( 'Vertical', 'elementor-advanced-parallax-pro' ),
                'horizontal' => __( 'Horizontal', 'elementor-advanced-parallax-pro' ),
                'both'       => __( 'Both', 'elementor-advanced-parallax-pro' ),
            ),
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_depth', array(
            'label'   => __( 'Depth', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 0, 'max' => 100, 'step' => 1 ) ),
            'default' => array( 'size' => 30, 'unit' => 'px' ),
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_scale', array(
            'label'   => __( 'Scale', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 0.5, 'max' => 2, 'step' => 0.01 ) ),
            'default' => array( 'size' => 1, 'unit' => 'px' ),
            'condition'   => array(
                'eapp_enable' => 'yes',
                'eapp_effect_type' => array( 'zoom_scroll', '3d_depth', 'tilt_hover' ),
            ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_rotation', array(
            'label'   => __( 'Rotation (deg)', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 0, 'max' => 360, 'step' => 1 ) ),
            'default' => array( 'size' => 0, 'unit' => 'px' ),
            'condition'   => array(
                'eapp_enable' => 'yes',
                'eapp_effect_type' => array( 'rotate_scroll', '3d_depth', 'tilt_hover' ),
            ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_smoothness', array(
            'label'   => __( 'Smoothness', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 0, 'max' => 100, 'step' => 1 ) ),
            'default' => array( 'size' => 80, 'unit' => 'px' ),
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_sensitivity', array(
            'label'   => __( 'Sensitivity', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 1, 'max' => 100, 'step' => 1 ) ),
            'default' => array( 'size' => 50, 'unit' => 'px' ),
            'condition'   => array(
                'eapp_enable' => 'yes',
                'eapp_effect_type' => array( 'mouse_move', 'tilt_hover', '3d_depth' ),
            ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_perspective', array(
            'label'   => __( 'Perspective (px)', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 100, 'max' => 3000, 'step' => 50 ) ),
            'default' => array( 'size' => 1000, 'unit' => 'px' ),
            'condition'   => array(
                'eapp_enable' => 'yes',
                'eapp_effect_type' => array( '3d_depth', 'tilt_hover', 'multi_layer' ),
            ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_transition_duration', array(
            'label'   => __( 'Transition Duration (ms)', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 100, 'max' => 10000, 'step' => 100 ) ),
            'default' => array( 'size' => 3000, 'unit' => 'px' ),
            'condition'   => array(
                'eapp_enable' => 'yes',
                'eapp_effect_type' => array( 'floating' ),
            ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_blur_amount', array(
            'label'   => __( 'Blur Amount (px)', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 0, 'max' => 20, 'step' => 1 ) ),
            'default' => array( 'size' => 0, 'unit' => 'px' ),
            'condition'   => array(
                'eapp_enable' => 'yes',
                'eapp_effect_type' => array( 'blur_depth', 'multi_layer' ),
            ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_opacity_min', array(
            'label'   => __( 'Opacity Min (%)', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 0, 'max' => 100, 'step' => 1 ) ),
            'default' => array( 'size' => 100, 'unit' => 'px' ),
            'condition'   => array(
                'eapp_enable' => 'yes',
                'eapp_effect_type' => array( 'opacity_motion', 'zoom_scroll', 'blur_depth', 'scroll_reveal' ),
            ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_opacity_max', array(
            'label'   => __( 'Opacity Max (%)', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 0, 'max' => 100, 'step' => 1 ) ),
            'default' => array( 'size' => 100, 'unit' => 'px' ),
            'condition'   => array(
                'eapp_enable' => 'yes',
                'eapp_effect_type' => array( 'opacity_motion', 'zoom_scroll', 'blur_depth' ),
            ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_easing', array(
            'label'   => __( 'Easing Curve', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'easeOutCubic',
            'options' => array(
                'linear'        => 'Linear',
                'easeInQuad'    => 'Ease In Quad',
                'easeOutQuad'   => 'Ease Out Quad',
                'easeInOutQuad' => 'Ease In-Out Quad',
                'easeOutCubic'  => 'Ease Out Cubic',
                'easeInOutCubic'=> 'Ease In-Out Cubic',
                'easeOutExpo'   => 'Ease Out Expo',
                'spring'        => 'Spring Physics',
            ),
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_delay', array(
            'label'   => __( 'Motion Delay (ms)', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 0, 'max' => 2000, 'step' => 50 ) ),
            'default' => array( 'size' => 0, 'unit' => 'px' ),
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_custom_class', array(
            'label'       => __( 'Custom CSS Class', 'elementor-advanced-parallax-pro' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => '',
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );
    }

    /**
     * Register multi-layer controls.
     *
     * @param \Elementor\Element_Base $element The element.
     */
    private function register_layer_controls( $element ) {

        $element->add_control( 'eapp_layers_heading', array(
            'label'     => __( 'Parallax Layers', 'elementor-advanced-parallax-pro' ),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
            'condition' => array(
                'eapp_enable'      => 'yes',
                'eapp_effect_type' => 'multi_layer',
            ),
        ) );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control( 'layer_type', array(
            'label'   => __( 'Layer Type', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'image',
            'options' => array(
                'image'    => __( 'Image', 'elementor-advanced-parallax-pro' ),
                'gradient' => __( 'Gradient', 'elementor-advanced-parallax-pro' ),
                'svg'      => __( 'SVG Shape', 'elementor-advanced-parallax-pro' ),
                'color'    => __( 'Solid Color', 'elementor-advanced-parallax-pro' ),
            ),
        ) );

        $repeater->add_control( 'layer_image', array(
            'label'     => __( 'Image', 'elementor-advanced-parallax-pro' ),
            'type'      => Controls_Manager::MEDIA,
            'condition' => array( 'layer_type' => 'image' ),
        ) );

        $repeater->add_control( 'layer_gradient', array(
            'label'     => __( 'Gradient CSS', 'elementor-advanced-parallax-pro' ),
            'type'      => Controls_Manager::TEXT,
            'default'   => 'linear-gradient(135deg, rgba(102,126,234,0.5), rgba(118,75,162,0.5))',
            'condition' => array( 'layer_type' => 'gradient' ),
        ) );

        $repeater->add_control( 'layer_color', array(
            'label'     => __( 'Color', 'elementor-advanced-parallax-pro' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => 'rgba(0,0,0,0.1)',
            'condition' => array( 'layer_type' => 'color' ),
        ) );

        $repeater->add_control( 'layer_speed', array(
            'label'   => __( 'Speed', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => -20, 'max' => 20, 'step' => 1 ) ),
            'default' => array( 'size' => 3, 'unit' => 'px' ),
        ) );

        $repeater->add_control( 'layer_zindex', array(
            'label'   => __( 'Z-Index', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::NUMBER,
            'default' => 0,
            'min'     => -10,
            'max'     => 100,
        ) );

        $repeater->add_control( 'layer_opacity', array(
            'label'   => __( 'Opacity', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::SLIDER,
            'range'   => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
            'default' => array( 'size' => 1, 'unit' => 'px' ),
        ) );

        $element->add_control( 'eapp_layers', array(
            'label'       => __( 'Layers', 'elementor-advanced-parallax-pro' ),
            'type'        => Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'title_field' => '{{{ layer_type }}}',
            'condition'   => array(
                'eapp_enable'      => 'yes',
                'eapp_effect_type' => 'multi_layer',
            ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );
    }

    /**
     * Register responsive / device controls.
     *
     * @param \Elementor\Element_Base $element The element.
     */
    private function register_responsive_controls( $element ) {

        $element->add_control( 'eapp_responsive_heading', array(
            'label'     => __( 'Responsive Settings', 'elementor-advanced-parallax-pro' ),
            'type'      => Controls_Manager::HEADING,
            'separator' => 'before',
            'condition' => array( 'eapp_enable' => 'yes' ),
        ) );

        $element->add_control( 'eapp_disable_mobile', array(
            'label'        => __( 'Disable on Mobile', 'elementor-advanced-parallax-pro' ),
            'type'         => Controls_Manager::SWITCHER,
            'default'      => '',
            'label_on'     => __( 'Yes', 'elementor-advanced-parallax-pro' ),
            'label_off'    => __( 'No', 'elementor-advanced-parallax-pro' ),
            'return_value' => 'yes',
            'condition'    => array( 'eapp_enable' => 'yes' ),
            'render_type'  => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_disable_tablet', array(
            'label'        => __( 'Disable on Tablet', 'elementor-advanced-parallax-pro' ),
            'type'         => Controls_Manager::SWITCHER,
            'default'      => '',
            'label_on'     => __( 'Yes', 'elementor-advanced-parallax-pro' ),
            'label_off'    => __( 'No', 'elementor-advanced-parallax-pro' ),
            'return_value' => 'yes',
            'condition'    => array( 'eapp_enable' => 'yes' ),
            'render_type'  => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_mobile_breakpoint', array(
            'label'   => __( 'Mobile Breakpoint (px)', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::NUMBER,
            'default' => 767,
            'min'     => 320,
            'max'     => 1024,
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_tablet_breakpoint', array(
            'label'   => __( 'Tablet Breakpoint (px)', 'elementor-advanced-parallax-pro' ),
            'type'    => Controls_Manager::NUMBER,
            'default' => 1024,
            'min'     => 600,
            'max'     => 1440,
            'condition'   => array( 'eapp_enable' => 'yes' ),
            'render_type' => 'template',
            'frontend_available' => true,
        ) );

        $element->add_control( 'eapp_adaptive_performance', array(
            'label'        => __( 'Adaptive Performance', 'elementor-advanced-parallax-pro' ),
            'description'  => __( 'Automatically reduce effect intensity on lower-end devices.', 'elementor-advanced-parallax-pro' ),
            'type'         => Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'label_on'     => __( 'On', 'elementor-advanced-parallax-pro' ),
            'label_off'    => __( 'Off', 'elementor-advanced-parallax-pro' ),
            'return_value' => 'yes',
            'condition'    => array( 'eapp_enable' => 'yes' ),
            'render_type'  => 'template',
            'frontend_available' => true,
        ) );
    }

    /**
     * Build preset options for the select dropdown.
     *
     * @return array
     */
    private function get_preset_options() {
        $presets = Presets_Manager::get_presets();
        $options = array( '' => __( '— Select Preset —', 'elementor-advanced-parallax-pro' ) );
        foreach ( $presets as $key => $preset ) {
            $options[ $key ] = $preset['label'];
        }
        return $options;
    }
}
