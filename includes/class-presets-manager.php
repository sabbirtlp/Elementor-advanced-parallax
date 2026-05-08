<?php
/**
 * Premium presets library.
 *
 * @package Elementor_Advanced_Parallax_Pro
 */

namespace Elementor_Advanced_Parallax_Pro;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Presets_Manager
 */
class Presets_Manager {

    /**
     * Return all available presets.
     *
     * @return array
     */
    public static function get_presets() {

        $presets = array(

            /*-- Henrybuilt-Inspired Presets --*/

            'henrybuilt_scroll' => array(
                'label'    => __( 'Henrybuilt Scroll Depth', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-parallax',
                'category' => 'luxury',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => 'bg_parallax',
                    'eapp_speed'        => array( 'size' => 4, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 92, 'unit' => 'px' ),
                    'eapp_depth'        => array( 'size' => 40, 'unit' => 'px' ),
                    'eapp_direction'    => 'vertical',
                ),
            ),

            'henrybuilt_reveal' => array(
                'label'    => __( 'Henrybuilt Scroll Reveal', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-animation',
                'category' => 'luxury',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => 'scroll_reveal',
                    'eapp_speed'        => array( 'size' => 3, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 95, 'unit' => 'px' ),
                    'eapp_depth'        => array( 'size' => 50, 'unit' => 'px' ),
                ),
            ),

            'henrybuilt_zoom' => array(
                'label'    => __( 'Henrybuilt Subtle Zoom', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-zoom-in',
                'category' => 'luxury',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => 'zoom_scroll',
                    'eapp_speed'        => array( 'size' => 2, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 90, 'unit' => 'px' ),
                    'eapp_scale'        => array( 'size' => 1.08, 'unit' => 'px' ),
                    'eapp_opacity_min'  => array( 'size' => 85, 'unit' => 'px' ),
                    'eapp_opacity_max'  => array( 'size' => 100, 'unit' => 'px' ),
                ),
            ),

            /*-- Original Presets --*/

            'glassmorphism_float' => array(
                'label'    => __( 'Glassmorphism Float', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-parallax',
                'category' => 'creative',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => 'floating',
                    'eapp_speed'        => array( 'size' => 3, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 85, 'unit' => 'px' ),
                    'eapp_depth'        => array( 'size' => 20, 'unit' => 'px' ),
                    'eapp_direction'    => 'both',
                ),
            ),

            'cosmic_depth' => array(
                'label'    => __( 'Cosmic Depth', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-parallax',
                'category' => 'cinematic',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => '3d_depth',
                    'eapp_speed'        => array( 'size' => 5, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 90, 'unit' => 'px' ),
                    'eapp_depth'        => array( 'size' => 60, 'unit' => 'px' ),
                    'eapp_perspective'  => array( 'size' => 1200, 'unit' => 'px' ),
                    'eapp_rotation'     => array( 'size' => 8, 'unit' => 'px' ),
                    'eapp_scale'        => array( 'size' => 1.05, 'unit' => 'px' ),
                    'eapp_sensitivity'  => array( 'size' => 50, 'unit' => 'px' ),
                ),
            ),

            'soft_floating_cards' => array(
                'label'    => __( 'Soft Floating Cards', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-parallax',
                'category' => 'creative',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => 'floating',
                    'eapp_speed'        => array( 'size' => 2, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 95, 'unit' => 'px' ),
                    'eapp_depth'        => array( 'size' => 10, 'unit' => 'px' ),
                    'eapp_direction'    => 'vertical',
                    'eapp_transition_duration' => array( 'size' => 4000, 'unit' => 'px' ),
                ),
            ),

            'hero_zoom_motion' => array(
                'label'    => __( 'Hero Zoom Motion', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-zoom-in',
                'category' => 'hero',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => 'zoom_scroll',
                    'eapp_speed'        => array( 'size' => 4, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 80, 'unit' => 'px' ),
                    'eapp_scale'        => array( 'size' => 1.25, 'unit' => 'px' ),
                    'eapp_opacity_min'  => array( 'size' => 60, 'unit' => 'px' ),
                    'eapp_opacity_max'  => array( 'size' => 100, 'unit' => 'px' ),
                ),
            ),

            'luxury_tilt' => array(
                'label'    => __( 'Luxury Tilt', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-device-responsive',
                'category' => 'interactive',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => 'tilt_hover',
                    'eapp_speed'        => array( 'size' => 3, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 90, 'unit' => 'px' ),
                    'eapp_rotation'     => array( 'size' => 15, 'unit' => 'px' ),
                    'eapp_perspective'  => array( 'size' => 1000, 'unit' => 'px' ),
                    'eapp_sensitivity'  => array( 'size' => 40, 'unit' => 'px' ),
                ),
            ),

            'cinematic_layers' => array(
                'label'    => __( 'Cinematic Layers', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-post-navigation',
                'category' => 'cinematic',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => 'multi_layer',
                    'eapp_speed'        => array( 'size' => 6, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 85, 'unit' => 'px' ),
                    'eapp_depth'        => array( 'size' => 80, 'unit' => 'px' ),
                    'eapp_perspective'  => array( 'size' => 1500, 'unit' => 'px' ),
                    'eapp_blur_amount'  => array( 'size' => 2, 'unit' => 'px' ),
                ),
            ),

            'neon_motion' => array(
                'label'    => __( 'Neon Motion', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-animation',
                'category' => 'creative',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => 'mouse_move',
                    'eapp_speed'        => array( 'size' => 7, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 75, 'unit' => 'px' ),
                    'eapp_depth'        => array( 'size' => 30, 'unit' => 'px' ),
                    'eapp_sensitivity'  => array( 'size' => 60, 'unit' => 'px' ),
                ),
            ),

            'modern_saas_depth' => array(
                'label'    => __( 'Modern SaaS Depth', 'elementor-advanced-parallax-pro' ),
                'icon'     => 'eicon-parallax',
                'category' => 'hero',
                'settings' => array(
                    'eapp_enable'       => 'yes',
                    'eapp_effect_type'  => 'scroll_parallax',
                    'eapp_speed'        => array( 'size' => 5, 'unit' => 'px' ),
                    'eapp_smoothness'   => array( 'size' => 88, 'unit' => 'px' ),
                    'eapp_depth'        => array( 'size' => 40, 'unit' => 'px' ),
                    'eapp_direction'    => 'vertical',
                    'eapp_perspective'  => array( 'size' => 1000, 'unit' => 'px' ),
                    'eapp_opacity_min'  => array( 'size' => 70, 'unit' => 'px' ),
                    'eapp_opacity_max'  => array( 'size' => 100, 'unit' => 'px' ),
                ),
            ),
        );

        /**
         * Filter the available presets.
         *
         * @param array $presets Registered presets.
         */
        return apply_filters( 'eapp/presets', $presets );
    }
}
