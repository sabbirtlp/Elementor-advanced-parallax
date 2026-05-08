/**
 * Elementor Advanced Parallax Pro — Multi-Layer Engine
 *
 * Manages dynamic parallax layer creation, ordering, independent speeds,
 * image/gradient/SVG/colour layers, and z-index management.
 *
 * @package Elementor_Advanced_Parallax_Pro
 * @version 1.0.0
 */

( function () {
    'use strict';

    const lerp  = ( a, b, t ) => a + ( b - a ) * t;
    const clamp = ( v, lo, hi ) => Math.min( Math.max( v, lo ), hi );

    /* =================================================================
     * LayerStack — manages parallax layers inside a container
     * ================================================================= */

    class LayerStack {
        /**
         * @param {HTMLElement} container  The parent element.
         * @param {Array}       layers     Array of layer config objects.
         * @param {Object}      opts       Global options.
         */
        constructor( container, layers = [], opts = {} ) {
            this.container  = container;
            this.smoothness = opts.smoothness || 0.06;
            this.perspective = opts.perspective || 1000;
            this.layerInstances = [];

            // Ensure container is positioned.
            const pos = getComputedStyle( container ).position;
            if ( pos === 'static' ) container.style.position = 'relative';
            container.style.overflow     = 'hidden';
            container.style.perspective  = this.perspective + 'px';
            container.style.transformStyle = 'preserve-3d';

            this._buildLayers( layers );
        }

        /**
         * Build DOM elements for each layer definition.
         *
         * @param {Array} layers
         */
        _buildLayers( layers ) {
            // Sort by z-index ascending so DOM order matches.
            const sorted = [ ...layers ].sort( ( a, b ) => ( a.zIndex || 0 ) - ( b.zIndex || 0 ) );

            sorted.forEach( ( cfg ) => {
                const el = document.createElement( 'div' );
                el.className = 'eapp-layer';
                el.setAttribute( 'aria-hidden', 'true' );

                // Base styles.
                Object.assign( el.style, {
                    position:            'absolute',
                    inset:               '-20%',
                    width:               '140%',
                    height:              '140%',
                    pointerEvents:       'none',
                    willChange:          'transform',
                    backfaceVisibility:  'hidden',
                    zIndex:              String( cfg.zIndex || 0 ),
                    opacity:             String( cfg.opacity ?? 1 ),
                    transition:          'none',
                } );

                // Background by type.
                switch ( cfg.type ) {
                    case 'image':
                        if ( cfg.image ) {
                            el.style.backgroundImage    = `url(${ cfg.image })`;
                            el.style.backgroundSize     = 'cover';
                            el.style.backgroundPosition = 'center';
                            el.style.backgroundRepeat   = 'no-repeat';
                        }
                        break;
                    case 'gradient':
                        if ( cfg.gradient ) el.style.background = cfg.gradient;
                        break;
                    case 'svg':
                        if ( cfg.svg ) el.innerHTML = cfg.svg;
                        break;
                    case 'color':
                    default:
                        if ( cfg.color ) el.style.backgroundColor = cfg.color;
                        break;
                }

                // Blur layer support.
                if ( cfg.blur && cfg.blur > 0 ) {
                    el.style.filter = `blur(${ cfg.blur }px)`;
                }

                this.container.insertBefore( el, this.container.firstChild );

                this.layerInstances.push( {
                    el,
                    speed:   cfg.speed || 3,
                    current: { x: 0, y: 0, z: 0 },
                    target:  { x: 0, y: 0, z: 0 },
                } );
            } );
        }

        /**
         * Set target scroll offset for all layers.
         *
         * @param {number} scrollProgress  Normalised 0–1.
         * @param {string} direction       'up' | 'down'.
         */
        updateScroll( scrollProgress, direction ) {
            const centered = ( scrollProgress - 0.5 ) * 2;

            this.layerInstances.forEach( ( layer ) => {
                layer.target.y = centered * layer.speed * 40;
            } );
        }

        /**
         * Set target mouse offset for all layers.
         *
         * @param {number} normX  -1 to 1.
         * @param {number} normY  -1 to 1.
         */
        updateMouse( normX, normY ) {
            this.layerInstances.forEach( ( layer ) => {
                layer.target.x = normX * layer.speed * 15;
                layer.target.y += normY * layer.speed * 10;
            } );
        }

        /** Per-frame interpolation & render. */
        tick() {
            const f = this.smoothness;
            this.layerInstances.forEach( ( layer ) => {
                layer.current.x = lerp( layer.current.x, layer.target.x, f );
                layer.current.y = lerp( layer.current.y, layer.target.y, f );

                layer.el.style.transform =
                    `translate3d(${ layer.current.x.toFixed(2) }px, ${ layer.current.y.toFixed(2) }px, 0)`;
            } );
        }

        /** Remove all layers and clean up. */
        destroy() {
            this.layerInstances.forEach( ( layer ) => layer.el.remove() );
            this.layerInstances = [];
            this.container.style.perspective = '';
            this.container.style.transformStyle = '';
        }
    }

    // Expose.
    window.EAPPLayerStack = LayerStack;
} )();
