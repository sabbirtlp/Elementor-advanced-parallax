/**
 * Elementor Advanced Parallax Pro — Main Animation Engine v1.2.0
 *
 * GPU-accelerated parallax with rAF + IntersectionObserver.
 * Works in both frontend AND Elementor editor preview iframe.
 *
 * Key fix: bg_parallax creates a separate background layer so
 * the background moves independently of content (Henrybuilt-style).
 *
 * @package Elementor_Advanced_Parallax_Pro
 */
( function () {
    'use strict';

    const clamp = ( v, min, max ) => Math.min( Math.max( v, min ), max );
    const lerp  = ( a, b, t ) => a + ( b - a ) * t;

    const prefersReducedMotion = () =>
        window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

    const isLowEnd = () =>
        ( navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 2 ) ||
        ( navigator.deviceMemory && navigator.deviceMemory <= 2 );

    /* ================================================================
     * EAPPInstance — manages one parallax element
     * ================================================================ */

    class EAPPInstance {
        constructor( el ) {
            this.el = el;
            this.config = {};
            this.isVisible = false;
            this.isDestroyed = false;
            this.hasRevealed = false;
            this.bgLayer = null; // For bg_parallax — separate background div.

            this.current = { x: 0, y: 0, z: 0, rX: 0, rY: 0, rZ: 0, scale: 1, blur: 0, opacity: 1 };
            this.target  = { x: 0, y: 0, z: 0, rX: 0, rY: 0, rZ: 0, scale: 1, blur: 0, opacity: 1 };
            this.bgCur   = { y: 0 };
            this.bgTgt   = { y: 0 };

            this.floatPhase = Math.random() * Math.PI * 2;
            this.layerEls = null;

            this._parseConfig();
            if ( this.isDestroyed ) return;

            this._applyCSS();
            this._initBgParallax();
            this._initLayers();
            this._initScrollReveal();
        }

        /* ---- Config ---- */
        _parseConfig() {
            try {
                this.config = JSON.parse( this.el.dataset.eappParallax || '{}' );
            } catch ( e ) {
                this.config = {};
                this.isDestroyed = true;
                return;
            }

            if ( ! this.config.effect ) { this.isDestroyed = true; return; }

            const w = window.innerWidth;
            if ( this.config.disableMobile === 'yes' && w <= ( this.config.mobileBreak || 767 ) ) { this.isDestroyed = true; return; }
            if ( this.config.disableTablet === 'yes' && w > ( this.config.mobileBreak || 767 ) && w <= ( this.config.tabletBreak || 1024 ) ) { this.isDestroyed = true; return; }

            if ( this.config.adaptivePerf === 'yes' && isLowEnd() ) {
                this.config.speed = ( this.config.speed || 5 ) * 0.5;
                this.config.depth = ( this.config.depth || 30 ) * 0.5;
            }

            this.lerpFactor = 1 - clamp( ( this.config.smoothness || 80 ) / 100, 0, 0.99 );
        }

        /* ---- Base CSS ---- */
        _applyCSS() {
            const s = this.el.style;
            const eff = this.config.effect;

            // Only add will-change for effects that transform the element itself.
            if ( eff !== 'bg_parallax' ) {
                s.willChange = 'transform, opacity, filter';
                s.backfaceVisibility = 'hidden';
                s.webkitBackfaceVisibility = 'hidden';
            }

            s.transformStyle = 'preserve-3d';

            if ( [ '3d_depth', 'tilt_hover', 'multi_layer' ].includes( eff ) ) {
                s.perspective = ( this.config.perspective || 1000 ) + 'px';
            }
        }

        /* ---- Background Parallax (Henrybuilt-style) ---- */
        _initBgParallax() {
            if ( this.config.effect !== 'bg_parallax' ) return;

            // Make section overflow hidden + relative so the bg layer can move.
            this.el.style.overflow = 'hidden';
            const pos = getComputedStyle( this.el ).position;
            if ( pos === 'static' ) this.el.style.position = 'relative';

            // Read existing background from the element.
            const cs = getComputedStyle( this.el );
            const bgImage = cs.backgroundImage;
            const bgColor = cs.backgroundColor;

            // Create a parallax background layer.
            const layer = document.createElement( 'div' );
            layer.className = 'eapp-bg-parallax-layer';
            layer.setAttribute( 'aria-hidden', 'true' );
            layer.style.cssText = [
                'position: absolute',
                'top: -15%',
                'left: 0',
                'width: 100%',
                'height: 130%',
                'pointer-events: none',
                'will-change: transform',
                'backface-visibility: hidden',
                '-webkit-backface-visibility: hidden',
                'z-index: 0',
                'background-size: cover',
                'background-position: center center',
                'background-repeat: no-repeat',
            ].join( ';' );

            // Transfer the background to the layer.
            if ( bgImage && bgImage !== 'none' ) {
                layer.style.backgroundImage = bgImage;
                // Remove bg from original element so it doesn't double-show.
                this.el.style.backgroundImage = 'none';
            } else if ( bgColor && bgColor !== 'rgba(0, 0, 0, 0)' ) {
                layer.style.backgroundColor = bgColor;
                this.el.style.backgroundColor = 'transparent';
            }

            // Also check for Elementor's background overlay.
            const overlay = this.el.querySelector( '.elementor-background-overlay' );

            // Insert as first child.
            this.el.insertBefore( layer, this.el.firstChild );

            // Make sure content sits above the bg layer.
            const contentChildren = Array.from( this.el.children );
            contentChildren.forEach( ( child ) => {
                if ( child === layer ) return;
                const cPos = getComputedStyle( child ).position;
                if ( cPos === 'static' ) {
                    child.style.position = 'relative';
                }
                if ( ! child.style.zIndex || child.style.zIndex === 'auto' ) {
                    child.style.zIndex = '1';
                }
            } );

            this.bgLayer = layer;
        }

        /* ---- Multi-Layer ---- */
        _initLayers() {
            if ( this.config.effect !== 'multi_layer' || ! this.config.layers ) return;
            const pos = getComputedStyle( this.el ).position;
            if ( pos === 'static' ) this.el.style.position = 'relative';
            this.el.style.overflow = 'hidden';

            this.layerEls = [];
            ( this.config.layers || [] ).forEach( ( layer ) => {
                const div = document.createElement( 'div' );
                div.className = 'eapp-layer';
                div.setAttribute( 'aria-hidden', 'true' );
                div.style.cssText = 'position:absolute;inset:-20%;width:140%;height:140%;pointer-events:none;will-change:transform;z-index:' + ( layer.zIndex || 0 ) + ';opacity:' + ( layer.opacity != null ? layer.opacity : 1 ) + ';backface-visibility:hidden;';

                if ( layer.type === 'image' && layer.image ) {
                    div.style.backgroundImage = 'url(' + layer.image + ')';
                    div.style.backgroundSize = 'cover';
                    div.style.backgroundPosition = 'center';
                } else if ( layer.type === 'gradient' && layer.gradient ) {
                    div.style.background = layer.gradient;
                } else if ( layer.type === 'color' && layer.color ) {
                    div.style.backgroundColor = layer.color;
                }

                this.el.insertBefore( div, this.el.firstChild );
                this.layerEls.push( { el: div, speed: layer.speed || 3, cur: { x: 0, y: 0 }, tgt: { x: 0, y: 0 } } );
            } );
        }

        /* ---- Scroll Reveal init ---- */
        _initScrollReveal() {
            if ( this.config.effect !== 'scroll_reveal' ) return;
            this.current.opacity = 0;
            this.target.opacity = 0;
            this.current.y = this.config.depth || 50;
            this.target.y = this.config.depth || 50;
            this.el.style.opacity = '0';
            this.el.style.transform = 'translate3d(0, ' + ( this.config.depth || 50 ) + 'px, 0)';
        }

        /* ---- Scroll update ---- */
        updateScroll( progress ) {
            if ( this.isDestroyed || ! this.isVisible ) return;
            const c = this.config;
            const sp = c.speed || 5;
            const depth = c.depth || 30;
            const centered = ( progress - 0.5 ) * 2; // -1 to 1

            switch ( c.effect ) {
                case 'scroll_parallax': {
                    const d = c.direction || 'both';
                    if ( d === 'vertical' || d === 'both' )   this.target.y = centered * depth * sp * 0.1;
                    if ( d === 'horizontal' || d === 'both' ) this.target.x = centered * depth * sp * 0.05;
                    break;
                }

                case 'bg_parallax': {
                    // Move only the background layer, NOT the element.
                    const ratio = sp / 10; // 0.1 – 2.0
                    this.bgTgt.y = centered * depth * ratio;
                    break;
                }

                case 'scroll_reveal': {
                    if ( ! this.hasRevealed && progress > 0.12 ) {
                        this.hasRevealed = true;
                        this.target.opacity = 1;
                        this.target.y = 0;
                    }
                    break;
                }

                case 'zoom_scroll': {
                    const maxScale = c.scale || 1.25;
                    this.target.scale = 1 + progress * ( maxScale - 1 );
                    this.target.opacity = lerp( c.opacityMin != null ? c.opacityMin : 1, c.opacityMax != null ? c.opacityMax : 1, progress );
                    break;
                }

                case 'rotate_scroll':
                    this.target.rZ = centered * ( c.rotation || 15 );
                    break;

                case 'blur_depth':
                    this.target.blur = ( 1 - progress ) * ( c.blurAmount || 5 );
                    this.target.opacity = lerp( c.opacityMin != null ? c.opacityMin : 1, c.opacityMax != null ? c.opacityMax : 1, progress );
                    break;

                case 'opacity_motion':
                    this.target.opacity = lerp( c.opacityMin != null ? c.opacityMin : 0, c.opacityMax != null ? c.opacityMax : 1, progress );
                    this.target.y = centered * depth * 0.3;
                    break;

                case 'multi_layer':
                    if ( this.layerEls ) {
                        this.layerEls.forEach( ( l ) => { l.tgt.y = centered * l.speed * depth * 0.15; } );
                    }
                    break;

                case '3d_depth':
                    this.target.y = centered * depth * sp * 0.08;
                    this.target.rX = centered * ( c.rotation || 5 ) * -1;
                    this.target.scale = 1 + progress * ( ( c.scale || 1.05 ) - 1 );
                    break;
            }
        }

        /* ---- Mouse update ---- */
        updateMouse( mx, my ) {
            if ( this.isDestroyed || ! this.isVisible ) return;
            const c = this.config;
            const sens = ( c.sensitivity || 50 ) / 100;

            switch ( c.effect ) {
                case 'mouse_move': {
                    const d = c.depth || 30;
                    if ( c.direction !== 'vertical' )   this.target.x = mx * d * sens;
                    if ( c.direction !== 'horizontal' ) this.target.y = my * d * sens;
                    break;
                }
                case 'tilt_hover':
                    this.target.rX = -my * ( c.rotation || 15 ) * sens;
                    this.target.rY =  mx * ( c.rotation || 15 ) * sens;
                    this.target.scale = c.scale || 1.05;
                    break;
                case '3d_depth':
                    this.target.x  = mx * ( c.depth || 30 ) * sens * 0.3;
                    this.target.y  = my * ( c.depth || 30 ) * sens * 0.3;
                    this.target.rX = -my * ( c.rotation || 5 ) * sens;
                    this.target.rY =  mx * ( c.rotation || 5 ) * sens;
                    break;
            }
        }

        /* ---- Per-frame tick ---- */
        tick( ts ) {
            if ( this.isDestroyed ) return;
            const f = this.lerpFactor;

            // Floating auto-animation.
            if ( this.config.effect === 'floating' ) {
                const dur = ( this.config.transitionDuration || 3000 ) / 1000;
                const t = ( ts / 1000 ) / dur;
                const amp = ( this.config.depth || 10 ) * ( this.config.speed || 3 ) * 0.1;
                const dir = this.config.direction || 'both';
                if ( dir === 'vertical'   || dir === 'both' ) this.target.y = Math.sin( ( t + this.floatPhase ) * Math.PI * 2 ) * amp;
                if ( dir === 'horizontal' || dir === 'both' ) this.target.x = Math.cos( ( t + this.floatPhase ) * Math.PI * 2 ) * amp * 0.6;
            }

            // Use slower lerp for scroll_reveal (smooth entrance).
            const rf = this.config.effect === 'scroll_reveal' ? 0.035 : f;

            this.current.x       = lerp( this.current.x,       this.target.x,       f );
            this.current.y       = lerp( this.current.y,       this.target.y,       rf );
            this.current.z       = lerp( this.current.z,       this.target.z,       f );
            this.current.rX      = lerp( this.current.rX,      this.target.rX,      f );
            this.current.rY      = lerp( this.current.rY,      this.target.rY,      f );
            this.current.rZ      = lerp( this.current.rZ,      this.target.rZ,      f );
            this.current.scale   = lerp( this.current.scale,   this.target.scale,   f );
            this.current.blur    = lerp( this.current.blur,    this.target.blur,    f );
            this.current.opacity = lerp( this.current.opacity, this.target.opacity, rf );

            // Apply transforms to element (for most effects).
            if ( this.config.effect !== 'bg_parallax' ) {
                this.el.style.transform = 'translate3d(' + this.current.x.toFixed(2) + 'px,' + this.current.y.toFixed(2) + 'px,' + this.current.z.toFixed(2) + 'px) rotateX(' + this.current.rX.toFixed(2) + 'deg) rotateY(' + this.current.rY.toFixed(2) + 'deg) rotateZ(' + this.current.rZ.toFixed(2) + 'deg) scale(' + this.current.scale.toFixed(4) + ')';
                this.el.style.opacity = clamp( this.current.opacity, 0, 1 ).toFixed(3);
                if ( this.current.blur > 0.01 ) {
                    this.el.style.filter = 'blur(' + this.current.blur.toFixed(1) + 'px)';
                } else {
                    this.el.style.filter = '';
                }
            }

            // Background parallax — only move the bg layer.
            if ( this.bgLayer ) {
                this.bgCur.y = lerp( this.bgCur.y, this.bgTgt.y, f );
                this.bgLayer.style.transform = 'translate3d(0,' + this.bgCur.y.toFixed(2) + 'px,0)';
            }

            // Multi-layer interpolation.
            if ( this.layerEls ) {
                this.layerEls.forEach( ( l ) => {
                    l.cur.x = lerp( l.cur.x, l.tgt.x, f );
                    l.cur.y = lerp( l.cur.y, l.tgt.y, f );
                    l.el.style.transform = 'translate3d(' + l.cur.x.toFixed(2) + 'px,' + l.cur.y.toFixed(2) + 'px,0)';
                } );
            }
        }

        /* ---- Cleanup ---- */
        destroy() {
            this.isDestroyed = true;
            this.el.style.transform = '';
            this.el.style.willChange = '';
            this.el.style.opacity = '';
            this.el.style.filter = '';
            if ( this.bgLayer ) {
                // Restore original background.
                const bgImg = this.bgLayer.style.backgroundImage;
                const bgCol = this.bgLayer.style.backgroundColor;
                if ( bgImg && bgImg !== 'none' ) this.el.style.backgroundImage = bgImg;
                if ( bgCol ) this.el.style.backgroundColor = bgCol;
                this.bgLayer.remove();
                this.bgLayer = null;
            }
            if ( this.layerEls ) { this.layerEls.forEach( ( l ) => l.el.remove() ); this.layerEls = null; }
        }
    }

    /* ================================================================
     * EAPPManager — global orchestrator
     * ================================================================ */

    class EAPPManager {
        constructor() {
            this.instances = [];
            this.isRunning = false;
            this.observer  = null;
            this._mx = 0;
            this._my = 0;
            this._boundTick = this._tick.bind( this );
            this._resizeTimer = null;
        }

        init() {
            if ( prefersReducedMotion() ) return;
            this._collect();
            if ( ! this.instances.length ) return;
            this._observe();
            this._bind();
            this._start();
        }

        refresh() {
            this.destroy();
            this.init();
        }

        _collect() {
            const els = document.querySelectorAll( '[data-eapp-parallax]' );
            const seen = new Set();

            els.forEach( ( el ) => {
                if ( seen.has( el ) ) return;
                seen.add( el );
                const inst = new EAPPInstance( el );
                if ( ! inst.isDestroyed ) this.instances.push( inst );
            } );
        }

        _observe() {
            this.observer = new IntersectionObserver( ( entries ) => {
                entries.forEach( ( e ) => {
                    const inst = this.instances.find( ( i ) => i.el === e.target );
                    if ( inst ) inst.isVisible = e.isIntersecting;
                } );
            }, { rootMargin: '20% 0px', threshold: 0 } );
            this.instances.forEach( ( i ) => this.observer.observe( i.el ) );
        }

        _bind() {
            this._scrollHandler = () => { this._handleScroll(); };
            this._mouseHandler  = ( e ) => { this._mx = ( e.clientX / window.innerWidth ) * 2 - 1; this._my = ( e.clientY / window.innerHeight ) * 2 - 1; };
            this._resizeHandler = () => { clearTimeout( this._resizeTimer ); this._resizeTimer = setTimeout( () => this.refresh(), 300 ); };

            window.addEventListener( 'scroll', this._scrollHandler, { passive: true } );
            window.addEventListener( 'mousemove', this._mouseHandler, { passive: true } );
            window.addEventListener( 'resize', this._resizeHandler );
        }

        _handleScroll() {
            const vh = window.innerHeight;
            this.instances.forEach( ( inst ) => {
                if ( ! inst.isVisible ) return;
                const rect = inst.el.getBoundingClientRect();
                const progress = clamp( 1 - ( rect.top / ( vh + rect.height ) ), 0, 1 );
                inst.updateScroll( progress );
            } );
        }

        _start() {
            if ( this.isRunning ) return;
            this.isRunning = true;
            this._tick( performance.now() );
        }

        _tick( ts ) {
            if ( ! this.isRunning ) return;
            this._handleScroll();
            this.instances.forEach( ( inst ) => {
                if ( inst.isVisible || inst.config.effect === 'floating' ) {
                    if ( [ 'mouse_move', 'tilt_hover', '3d_depth' ].includes( inst.config.effect ) ) {
                        inst.updateMouse( this._mx, this._my );
                    }
                    inst.tick( ts );
                }
            } );
            requestAnimationFrame( this._boundTick );
        }

        destroy() {
            this.isRunning = false;
            if ( this.observer ) { this.observer.disconnect(); this.observer = null; }
            window.removeEventListener( 'scroll', this._scrollHandler );
            window.removeEventListener( 'mousemove', this._mouseHandler );
            window.removeEventListener( 'resize', this._resizeHandler );
            this.instances.forEach( ( i ) => i.destroy() );
            this.instances = [];
        }
    }

    /* ================================================================
     * Bootstrap — works on frontend AND in Elementor preview iframe
     * ================================================================ */

    var manager = new EAPPManager();

    function boot() {
        // Small delay to ensure Elementor has finished rendering data attributes.
        setTimeout( function () { manager.init(); }, 50 );
    }

    if ( document.readyState === 'loading' ) {
        document.addEventListener( 'DOMContentLoaded', boot );
    } else {
        boot();
    }

    // Elementor preview hooks — refresh when elements are edited.
    function hookElementor() {
        if ( ! window.elementorFrontend || ! window.elementorFrontend.hooks ) return;
        window.elementorFrontend.hooks.addAction( 'frontend/element_ready/global', function () {
            setTimeout( function () { manager.refresh(); }, 200 );
        } );
    }

    // Try immediately.
    if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
        hookElementor();
    }

    // Also listen for init event (covers the case where elementorFrontend loads later).
    document.addEventListener( 'DOMContentLoaded', function () {
        if ( window.elementorFrontend && window.elementorFrontend.hooks ) hookElementor();
    } );

    // jQuery fallback for Elementor init event.
    if ( typeof jQuery !== 'undefined' ) {
        jQuery( window ).on( 'elementor/frontend/init', hookElementor );
    }

    // Listen for manual refresh from editor.js.
    window.addEventListener( 'eapp-refresh', function () { manager.refresh(); } );

    // Expose globally.
    window.EAPPManager = manager;

} )();
