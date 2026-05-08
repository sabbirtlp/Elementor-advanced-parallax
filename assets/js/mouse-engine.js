/**
 * Elementor Advanced Parallax Pro — Mouse Interactive Engine
 *
 * Handles cursor-follow, magnetic hover, depth illusion,
 * inertia motion, and smooth easing physics — all GPU-only transforms.
 *
 * @package Elementor_Advanced_Parallax_Pro
 * @version 1.0.0
 */

( function () {
    'use strict';

    const lerp = ( a, b, t ) => a + ( b - a ) * t;
    const clamp = ( v, lo, hi ) => Math.min( Math.max( v, lo ), hi );

    /* =================================================================
     * MouseTracker — normalised mouse position with inertia
     * ================================================================= */

    class MouseTracker {
        constructor() {
            this.raw    = { x: 0, y: 0 };
            this.smooth = { x: 0, y: 0 };
            this.velocity = { x: 0, y: 0 };
            this.inertia  = 0.08;  // Lerp factor.
            this._bound   = this._onMove.bind( this );

            window.addEventListener( 'mousemove', this._bound, { passive: true } );
        }

        _onMove( e ) {
            // Normalised -1 to 1.
            this.raw.x = ( e.clientX / window.innerWidth ) * 2 - 1;
            this.raw.y = ( e.clientY / window.innerHeight ) * 2 - 1;
        }

        /** Call every rAF frame. */
        tick() {
            const prevX = this.smooth.x;
            const prevY = this.smooth.y;

            this.smooth.x = lerp( this.smooth.x, this.raw.x, this.inertia );
            this.smooth.y = lerp( this.smooth.y, this.raw.y, this.inertia );

            // Velocity (for inertia effects).
            this.velocity.x = this.smooth.x - prevX;
            this.velocity.y = this.smooth.y - prevY;
        }

        destroy() {
            window.removeEventListener( 'mousemove', this._bound );
        }
    }

    /* =================================================================
     * MagneticHover — element pulls towards cursor when nearby
     * ================================================================= */

    class MagneticHover {
        /**
         * @param {HTMLElement} el
         * @param {Object}     opts
         * @param {number}     opts.strength   Pull strength (px).
         * @param {number}     opts.radius     Activation radius (px).
         * @param {number}     opts.smoothness Lerp factor 0-1.
         */
        constructor( el, opts = {} ) {
            this.el        = el;
            this.strength  = opts.strength || 30;
            this.radius    = opts.radius || 200;
            this.smoothness = opts.smoothness || 0.1;
            this.current   = { x: 0, y: 0 };
            this.target    = { x: 0, y: 0 };
            this.active    = false;

            this._onEnter = () => { this.active = true; };
            this._onLeave = () => {
                this.active = false;
                this.target.x = 0;
                this.target.y = 0;
            };

            el.addEventListener( 'mouseenter', this._onEnter );
            el.addEventListener( 'mouseleave', this._onLeave );
        }

        updateMouse( rawX, rawY, clientX, clientY ) {
            if ( ! this.active ) return;

            const rect = this.el.getBoundingClientRect();
            const cx = rect.left + rect.width / 2;
            const cy = rect.top + rect.height / 2;
            const dx = clientX - cx;
            const dy = clientY - cy;
            const dist = Math.sqrt( dx * dx + dy * dy );

            if ( dist < this.radius ) {
                const factor = ( 1 - dist / this.radius ) * this.strength;
                this.target.x = ( dx / dist ) * factor;
                this.target.y = ( dy / dist ) * factor;
            } else {
                this.target.x = 0;
                this.target.y = 0;
            }
        }

        tick() {
            this.current.x = lerp( this.current.x, this.target.x, this.smoothness );
            this.current.y = lerp( this.current.y, this.target.y, this.smoothness );
            this.el.style.transform = `translate3d(${ this.current.x.toFixed(2) }px, ${ this.current.y.toFixed(2) }px, 0)`;
        }

        destroy() {
            this.el.removeEventListener( 'mouseenter', this._onEnter );
            this.el.removeEventListener( 'mouseleave', this._onLeave );
            this.el.style.transform = '';
        }
    }

    /* =================================================================
     * DepthIllusion — cursor-relative depth parallax on child elements
     * ================================================================= */

    class DepthIllusion {
        /**
         * @param {HTMLElement} container
         * @param {Object}     opts
         * @param {number}     opts.maxShift   Max pixel shift.
         * @param {number}     opts.smoothness Lerp factor.
         */
        constructor( container, opts = {} ) {
            this.container  = container;
            this.maxShift   = opts.maxShift || 40;
            this.smoothness = opts.smoothness || 0.06;
            this.children   = [];

            // Auto-assign depth to direct children.
            const kids = Array.from( container.children );
            kids.forEach( ( child, i ) => {
                const depth = ( i + 1 ) / kids.length; // 0→1
                this.children.push( {
                    el: child,
                    depth,
                    current: { x: 0, y: 0 },
                    target:  { x: 0, y: 0 },
                } );
                child.style.willChange = 'transform';
                child.style.backfaceVisibility = 'hidden';
            } );
        }

        updateMouse( normX, normY ) {
            this.children.forEach( ( c ) => {
                c.target.x = normX * this.maxShift * c.depth;
                c.target.y = normY * this.maxShift * c.depth;
            } );
        }

        tick() {
            this.children.forEach( ( c ) => {
                c.current.x = lerp( c.current.x, c.target.x, this.smoothness );
                c.current.y = lerp( c.current.y, c.target.y, this.smoothness );
                c.el.style.transform = `translate3d(${ c.current.x.toFixed(2) }px, ${ c.current.y.toFixed(2) }px, 0)`;
            } );
        }

        destroy() {
            this.children.forEach( ( c ) => {
                c.el.style.transform = '';
                c.el.style.willChange = '';
            } );
            this.children = [];
        }
    }

    /* =================================================================
     * Expose classes
     * ================================================================= */

    window.EAPPMouseTracker  = MouseTracker;
    window.EAPPMagneticHover = MagneticHover;
    window.EAPPDepthIllusion = DepthIllusion;
} )();
