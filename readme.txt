=== Elementor Advanced Parallax Pro ===
Contributors: developerstudio
Tags: elementor, parallax, animation, scroll, mouse, 3d, depth, floating, tilt
Requires at least: 5.8
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Ultra-smooth, GPU-accelerated parallax effects for Elementor — mouse move, scroll parallax, 3D depth, floating animations, tilt hover, multi-layer parallax, and cinematic motion presets.

== Description ==

**Elementor Advanced Parallax Pro** adds premium-grade, GPU-accelerated motion effects to any Elementor section, container, column, or widget. Zero jQuery dependency, ultra-lightweight, and production-ready.

= Key Features =

* **10 Effect Types** — Mouse Move, Scroll Parallax, 3D Depth, Floating Animation, Tilt Hover, Multi-Layer Parallax, Zoom on Scroll, Rotate on Scroll, Blur Depth, Opacity Motion
* **8 Premium Presets** — Glassmorphism Float, Cosmic Depth, Soft Floating Cards, Hero Zoom Motion, Luxury Tilt, Cinematic Layers, Neon Motion, Modern SaaS Depth
* **Multi-Layer System** — Stack unlimited parallax layers with independent speeds, images, gradients, SVGs, and z-index ordering
* **Mouse Interactive Effects** — Cursor-follow, magnetic hover, depth illusion, inertia motion
* **Scroll Animation Engine** — IntersectionObserver + requestAnimationFrame for zero-jank performance
* **Responsive Controls** — Per-device settings with mobile/tablet disable toggles and custom breakpoints
* **Adaptive Performance** — Automatically reduces intensity on low-end devices
* **Accessibility** — Full `prefers-reduced-motion` support
* **Smart Asset Loading** — CSS/JS enqueued only on pages that use parallax effects
* **Live Editor Preview** — Effects work in real-time inside the Elementor editor

= Performance =

* requestAnimationFrame animation loop
* GPU-only transforms (translate3d, rotate3d)
* IntersectionObserver for lazy element activation
* Debounced resize, throttled scroll/mouse
* CSS containment and layer isolation
* Memory cleanup on destroy

== Installation ==

1. Upload the `elementor-advanced-parallax-pro` folder to `/wp-content/plugins/`
2. Activate the plugin through the **Plugins** menu in WordPress
3. Open any page with Elementor
4. Select a section, container, column, or widget
5. Go to **Advanced → ✦ Advanced Parallax Pro**
6. Enable the toggle and choose your effect

== Frequently Asked Questions ==

= Does it work with Elementor containers? =
Yes. The plugin supports classic sections, Flexbox containers, columns, and widgets.

= Does it need jQuery? =
No. The entire animation engine is vanilla JavaScript with zero dependencies.

= Will it slow down my site? =
No. Assets are only loaded on pages that use parallax effects, and the animation engine uses GPU-accelerated transforms with requestAnimationFrame.

= Does it support accessibility? =
Yes. The plugin fully respects `prefers-reduced-motion` and disables all effects when enabled.

== Changelog ==

= 1.0.0 =
* Initial release
* 10 effect types
* 8 premium presets
* Multi-layer system
* Mouse interactive engine
* Scroll animation engine
* Responsive controls
* Adaptive performance mode
* Full accessibility support
