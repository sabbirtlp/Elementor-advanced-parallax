# Elementor Advanced Parallax Pro

> Ultra-smooth, GPU-accelerated parallax effects for Elementor — cinematic motion for modern websites.

---

## ✦ Features

| Feature | Description |
|---------|-------------|
| **10 Effect Types** | Mouse Move · Scroll Parallax · 3D Depth · Floating · Tilt Hover · Multi-Layer · Zoom · Rotate · Blur Depth · Opacity Motion |
| **8 Premium Presets** | Glassmorphism Float · Cosmic Depth · Soft Floating Cards · Hero Zoom · Luxury Tilt · Cinematic Layers · Neon Motion · Modern SaaS |
| **Multi-Layer System** | Image, gradient, SVG, and color layers with independent speeds and z-index ordering |
| **Mouse Effects** | Cursor-follow, magnetic hover, depth illusion, inertia physics |
| **Scroll Engine** | IntersectionObserver + rAF for jank-free scroll animations |
| **Responsive** | Per-device toggles, custom breakpoints, adaptive performance |
| **Accessible** | Full `prefers-reduced-motion` support |
| **Lightweight** | Smart asset loading — CSS/JS only on pages with parallax |

---

## 📦 Installation

### Method 1: WordPress Admin
1. Download the plugin zip
2. Go to **Plugins → Add New → Upload Plugin**
3. Upload and activate

### Method 2: Manual
1. Extract to `/wp-content/plugins/elementor-advanced-parallax-pro/`
2. Activate via **Plugins** menu

### Requirements
- WordPress 5.8+
- PHP 7.4+
- Elementor 3.5+

---

## 🎯 Usage

1. Open any page in the Elementor editor
2. Select a **section**, **container**, **column**, or **widget**
3. Navigate to **Advanced → ✦ Advanced Parallax Pro**
4. Toggle **Enable Parallax** on
5. Choose an **Effect Type** or apply a **Preset**
6. Fine-tune with the motion controls

---

## ⚡ Performance

- `requestAnimationFrame` animation loop
- GPU-only transforms (`translate3d`, `rotate3d`)
- `IntersectionObserver` for lazy activation
- Debounced resize, throttled scroll/mouse
- CSS `contain` and `isolation` for render optimization
- Smart enqueue — zero overhead on pages without effects

---

## 🏗 Architecture

```
elementor-advanced-parallax-pro/
├── elementor-advanced-parallax-pro.php   # Bootstrap + autoloader
├── uninstall.php                         # Cleanup on deletion
├── readme.txt                            # WordPress readme
├── includes/
│   ├── class-plugin.php                  # Singleton orchestrator
│   ├── class-assets-manager.php          # Smart asset loading
│   ├── class-elementor-integration.php   # Elementor hooks
│   └── class-presets-manager.php         # Preset library
├── controls/
│   └── class-parallax-controls.php       # All Elementor panel controls
├── render/
│   └── class-render-engine.php           # Data-attribute injection
├── assets/
│   ├── js/
│   │   ├── parallax-engine.js            # Main rAF animation engine
│   │   ├── scroll-engine.js              # Scroll timeline tracker
│   │   ├── mouse-engine.js               # Mouse interaction engine
│   │   ├── layer-engine.js               # Multi-layer manager
│   │   ├── presets.js                     # Preset CSS variables
│   │   └── editor.js                     # Editor panel integration
│   └── css/
│       ├── parallax.css                  # Frontend styles
│       └── editor.css                    # Editor panel theme
└── languages/
    └── elementor-advanced-parallax-pro.pot
```

---

## 🎨 Controls Reference

### Effect Types
| Effect | Trigger | Best For |
|--------|---------|----------|
| Mouse Move | Cursor position | Hero sections, cards |
| Scroll Parallax | Scroll position | Backgrounds, sections |
| 3D Depth | Scroll + mouse | Immersive heroes |
| Floating | Automatic | Cards, badges, icons |
| Tilt Hover | Mouse hover | Cards, images |
| Multi-Layer | Scroll | Cinematic backgrounds |
| Zoom on Scroll | Scroll position | Hero images |
| Rotate on Scroll | Scroll position | Decorative elements |
| Blur Depth | Scroll position | Background depth |
| Opacity Motion | Scroll position | Fade-in reveals |

### Motion Sliders
Speed · Direction · Depth · Scale · Rotation · Smoothness · Sensitivity · Perspective · Transition Duration · Blur Amount · Opacity Range · Easing Curve · Motion Delay

---

## ♿ Accessibility

The plugin fully respects the `prefers-reduced-motion` OS-level setting:
- All transforms disabled
- All animations stopped
- All filters removed
- Zero visual motion

---

## 📄 License

GPL-2.0+ — See [LICENSE](https://www.gnu.org/licenses/gpl-2.0.html)
