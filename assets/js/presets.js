/**
 * Elementor Advanced Parallax Pro — Preset Configurations
 *
 * Standalone preset definitions that can be consumed by both PHP and JS.
 * The editor.js reads these via wp_localize_script.
 *
 * @package Elementor_Advanced_Parallax_Pro
 * @version 1.0.0
 */

( function () {
    'use strict';

    /**
     * Quick-apply helper: given a preset key, returns the CSS custom
     * properties to inject for the preview.
     */
    const presetCSS = {
        glassmorphism_float: {
            '--eapp-float-amplitude': '12px',
            '--eapp-float-speed':     '4s',
            '--eapp-backdrop-blur':   '12px',
        },
        cosmic_depth: {
            '--eapp-perspective':  '1200px',
            '--eapp-depth-shift':  '60px',
            '--eapp-rotate-range': '8deg',
        },
        soft_floating_cards: {
            '--eapp-float-amplitude': '8px',
            '--eapp-float-speed':     '5s',
        },
        hero_zoom_motion: {
            '--eapp-zoom-scale':  '1.25',
            '--eapp-zoom-origin': 'center center',
        },
        luxury_tilt: {
            '--eapp-tilt-max':     '15deg',
            '--eapp-perspective':  '1000px',
            '--eapp-tilt-smooth':  '0.1',
        },
        cinematic_layers: {
            '--eapp-perspective':    '1500px',
            '--eapp-layer-blur':     '2px',
            '--eapp-layer-depth':    '80px',
        },
        neon_motion: {
            '--eapp-mouse-depth':   '30px',
            '--eapp-mouse-smooth':  '0.08',
        },
        modern_saas_depth: {
            '--eapp-scroll-depth':  '40px',
            '--eapp-perspective':   '1000px',
            '--eapp-opacity-range': '0.7, 1',
        },
    };

    /**
     * Apply CSS variables to an element for a given preset.
     *
     * @param {HTMLElement} el     Target element.
     * @param {string}      preset Preset key.
     */
    window.eappApplyPresetCSS = function ( el, preset ) {
        const vars = presetCSS[ preset ];
        if ( ! vars ) return;

        Object.entries( vars ).forEach( ( [ prop, value ] ) => {
            el.style.setProperty( prop, value );
        } );
    };
} )();
