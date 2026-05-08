<?php
/**
 * Frontend rendering engine — injects data-attributes and layer markup.
 *
 * @package Elementor_Advanced_Parallax_Pro
 */

namespace Elementor_Advanced_Parallax_Pro;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Render_Engine
 */
class Render_Engine {

    /**
     * Inject data-eapp-* attributes on the element wrapper.
     *
     * @param \Elementor\Element_Base $element The element.
     */
    public function before_render( $element ) {

        $settings = $element->get_settings_for_display();

        if ( empty( $settings['eapp_enable'] ) || 'yes' !== $settings['eapp_enable'] ) {
            return;
        }

        $effect = ! empty( $settings['eapp_effect_type'] ) ? $settings['eapp_effect_type'] : 'scroll_parallax';

        // Safely extract slider values with fallbacks.
        $config = array(
            'effect'       => $effect,
            'speed'        => isset( $settings['eapp_speed']['size'] ) ? $settings['eapp_speed']['size'] : 5,
            'direction'    => ! empty( $settings['eapp_direction'] ) ? $settings['eapp_direction'] : 'both',
            'depth'        => isset( $settings['eapp_depth']['size'] ) ? $settings['eapp_depth']['size'] : 30,
            'scale'        => isset( $settings['eapp_scale']['size'] ) ? $settings['eapp_scale']['size'] : 1,
            'rotation'     => isset( $settings['eapp_rotation']['size'] ) ? $settings['eapp_rotation']['size'] : 0,
            'smoothness'   => isset( $settings['eapp_smoothness']['size'] ) ? $settings['eapp_smoothness']['size'] : 80,
            'sensitivity'  => isset( $settings['eapp_sensitivity']['size'] ) ? $settings['eapp_sensitivity']['size'] : 50,
            'perspective'  => isset( $settings['eapp_perspective']['size'] ) ? $settings['eapp_perspective']['size'] : 1000,
            'transitionDuration' => isset( $settings['eapp_transition_duration']['size'] ) ? $settings['eapp_transition_duration']['size'] : 3000,
            'blurAmount'   => isset( $settings['eapp_blur_amount']['size'] ) ? $settings['eapp_blur_amount']['size'] : 0,
            'opacityMin'   => ( isset( $settings['eapp_opacity_min']['size'] ) ? $settings['eapp_opacity_min']['size'] : 100 ) / 100,
            'opacityMax'   => ( isset( $settings['eapp_opacity_max']['size'] ) ? $settings['eapp_opacity_max']['size'] : 100 ) / 100,
            'easing'       => ! empty( $settings['eapp_easing'] ) ? $settings['eapp_easing'] : 'easeOutCubic',
            'delay'        => isset( $settings['eapp_delay']['size'] ) ? $settings['eapp_delay']['size'] : 0,
            'disableMobile'  => ! empty( $settings['eapp_disable_mobile'] ) ? $settings['eapp_disable_mobile'] : '',
            'disableTablet'  => ! empty( $settings['eapp_disable_tablet'] ) ? $settings['eapp_disable_tablet'] : '',
            'mobileBreak'    => ! empty( $settings['eapp_mobile_breakpoint'] ) ? $settings['eapp_mobile_breakpoint'] : 767,
            'tabletBreak'    => ! empty( $settings['eapp_tablet_breakpoint'] ) ? $settings['eapp_tablet_breakpoint'] : 1024,
            'adaptivePerf'   => ! empty( $settings['eapp_adaptive_performance'] ) ? $settings['eapp_adaptive_performance'] : 'yes',
            'customClass'    => ! empty( $settings['eapp_custom_class'] ) ? $settings['eapp_custom_class'] : '',
        );

        // Multi-layer data.
        if ( 'multi_layer' === $effect && ! empty( $settings['eapp_layers'] ) ) {
            $layers = array();
            foreach ( $settings['eapp_layers'] as $layer ) {
                $layers[] = array(
                    'type'     => isset( $layer['layer_type'] ) ? $layer['layer_type'] : 'color',
                    'image'    => isset( $layer['layer_image']['url'] ) ? $layer['layer_image']['url'] : '',
                    'gradient' => isset( $layer['layer_gradient'] ) ? $layer['layer_gradient'] : '',
                    'color'    => isset( $layer['layer_color'] ) ? $layer['layer_color'] : '',
                    'speed'    => isset( $layer['layer_speed']['size'] ) ? $layer['layer_speed']['size'] : 3,
                    'zIndex'   => isset( $layer['layer_zindex'] ) ? $layer['layer_zindex'] : 0,
                    'opacity'  => isset( $layer['layer_opacity']['size'] ) ? $layer['layer_opacity']['size'] : 1,
                );
            }
            $config['layers'] = $layers;
        }

        $element->add_render_attribute( '_wrapper', array(
            'data-eapp-parallax' => wp_json_encode( $config ),
            'class'              => 'eapp-parallax-element',
        ) );

        if ( ! empty( $config['customClass'] ) ) {
            $element->add_render_attribute( '_wrapper', 'class', sanitize_html_class( $config['customClass'] ) );
        }
    }

    /**
     * After render hook — layer DOM created by JS.
     *
     * @param \Elementor\Element_Base $element The element.
     */
    public function after_render( $element ) {
        // Layers are created dynamically by the JS engine.
    }
}
