/**
 * Elementor Advanced Parallax Pro — Scroll Animation Engine
 *
 * Standalone scroll-tracking utility that uses IntersectionObserver +
 * requestAnimationFrame for zero-jank scroll-driven animations.
 *
 * @package Elementor_Advanced_Parallax_Pro
 * @version 1.0.0
 */

( function () {
    'use strict';

    /* =================================================================
     * ScrollTimeline — tracks per-element scroll progress
     * ================================================================= */

    class ScrollTimeline {
        /**
         * @param {Object} opts
         * @param {HTMLElement} opts.element      Target element.
         * @param {Function}   opts.onProgress    Callback( progress:0-1, direction:'up'|'down' ).
         * @param {string}     [opts.rootMargin]  IntersectionObserver rootMargin.
         * @param {boolean}    [opts.reverse]     Allow reverse-scrolling animation.
         */
        constructor( opts ) {
            this.el          = opts.element;
            this.onProgress  = opts.onProgress;
            this.rootMargin  = opts.rootMargin || '0px 0px';
            this.reverse     = opts.reverse !== false;
            this.isVisible   = false;
            this.lastScrollY = window.scrollY;
            this.direction   = 'down';
            this.destroyed   = false;

            this._initObserver();
        }

        /** Lazy observe: only compute scroll math while visible. */
        _initObserver() {
            this.observer = new IntersectionObserver(
                ( entries ) => {
                    entries.forEach( ( e ) => {
                        this.isVisible = e.isIntersecting;
                    } );
                },
                { rootMargin: this.rootMargin, threshold: [ 0, 0.1, 0.25, 0.5, 0.75, 1 ] }
            );
            this.observer.observe( this.el );
        }

        /**
         * Call on every rAF tick from the global loop.
         */
        tick() {
            if ( this.destroyed || ! this.isVisible ) return;

            const scrollY = window.scrollY;
            this.direction = scrollY >= this.lastScrollY ? 'down' : 'up';
            this.lastScrollY = scrollY;

            // If reverse is off and scrolling up, freeze.
            if ( ! this.reverse && this.direction === 'up' ) return;

            const rect = this.el.getBoundingClientRect();
            const vh   = window.innerHeight;

            // progress: 0 when element enters bottom, 1 when it exits top.
            const raw = 1 - ( rect.top + rect.height ) / ( vh + rect.height );
            const progress = Math.min( Math.max( raw, 0 ), 1 );

            this.onProgress( progress, this.direction );
        }

        destroy() {
            this.destroyed = true;
            if ( this.observer ) {
                this.observer.disconnect();
                this.observer = null;
            }
        }
    }

    /* =================================================================
     * ScrollEngine — manages multiple ScrollTimelines
     * ================================================================= */

    class ScrollEngine {
        constructor() {
            /** @type {ScrollTimeline[]} */
            this.timelines = [];
            this.running   = false;
            this._boundTick = this._tick.bind( this );
        }

        /**
         * Register a new scroll timeline.
         *
         * @param {Object} opts  Same as ScrollTimeline constructor.
         * @return {ScrollTimeline}
         */
        add( opts ) {
            const tl = new ScrollTimeline( opts );
            this.timelines.push( tl );
            if ( ! this.running ) this._start();
            return tl;
        }

        /**
         * Remove a timeline by element.
         *
         * @param {HTMLElement} el
         */
        remove( el ) {
            this.timelines = this.timelines.filter( ( tl ) => {
                if ( tl.el === el ) {
                    tl.destroy();
                    return false;
                }
                return true;
            } );
        }

        /** Start the rAF loop. */
        _start() {
            this.running = true;
            requestAnimationFrame( this._boundTick );
        }

        /** Per-frame tick. */
        _tick() {
            if ( ! this.running ) return;
            this.timelines.forEach( ( tl ) => tl.tick() );
            requestAnimationFrame( this._boundTick );
        }

        /** Full teardown. */
        destroy() {
            this.running = false;
            this.timelines.forEach( ( tl ) => tl.destroy() );
            this.timelines = [];
        }
    }

    // Expose globally.
    window.EAPPScrollEngine = new ScrollEngine();
} )();
