/**
 * Elementor Advanced Parallax Pro — Editor Integration
 *
 * Runs inside the Elementor editor panel (NOT the preview iframe).
 * Handles preset application and forces preview refresh on changes.
 *
 * @package Elementor_Advanced_Parallax_Pro
 * @version 1.1.0
 */
( function ( $ ) {
    'use strict';

    if ( typeof elementor === 'undefined' ) return;

    /* =================================================================
     * Preset application
     * ================================================================= */

    elementor.hooks.addAction( 'panel/open_editor/section', bindPresetWatcher );
    elementor.hooks.addAction( 'panel/open_editor/container', bindPresetWatcher );
    elementor.hooks.addAction( 'panel/open_editor/column', bindPresetWatcher );
    elementor.hooks.addAction( 'panel/open_editor/widget', bindPresetWatcher );

    function bindPresetWatcher( panel, model, view ) {
        if ( ! model ) return;

        // Prevent duplicate listeners.
        model.off( 'change:settings:eapp_preset', applyPreset );
        model.on( 'change:settings:eapp_preset', applyPreset );

        function applyPreset( m, value ) {
            if ( ! value || ! window.eappEditor || ! window.eappEditor.presets ) return;

            const preset = window.eappEditor.presets[ value ];
            if ( ! preset || ! preset.settings ) return;

            const settings = model.get( 'settings' );
            Object.entries( preset.settings ).forEach( function ( pair ) {
                settings.set( pair[0], pair[1], { silent: true } );
            } );

            // Force re-render so data attributes get updated.
            settings.trigger( 'change' );
            refreshPreview();
        }
    }

    /* =================================================================
     * Live preview refresh — force the preview iframe to re-init
     * parallax engine whenever any eapp_ control changes.
     * Since render_type is now 'template', Elementor will re-render
     * the element HTML (injecting updated data-eapp-parallax).
     * We just need to tell the JS engine to re-scan after that.
     * ================================================================= */

    // Listen for Elementor re-render and refresh JS engine.
    elementor.channels.editor.on( 'change', function ( controlView ) {
        if ( ! controlView || ! controlView.model ) return;
        var name = controlView.model.get( 'name' ) || '';
        if ( name.indexOf( 'eapp_' ) !== 0 ) return;
        refreshPreview();
    } );

    function refreshPreview() {
        clearTimeout( window._eappRefreshTimer );
        window._eappRefreshTimer = setTimeout( function () {
            try {
                var previewFrame = elementor.$preview;
                if ( ! previewFrame || ! previewFrame[0] ) return;
                var previewWindow = previewFrame[0].contentWindow;
                if ( ! previewWindow ) return;

                // Method 1: Direct manager refresh.
                if ( previewWindow.EAPPManager && typeof previewWindow.EAPPManager.refresh === 'function' ) {
                    previewWindow.EAPPManager.refresh();
                    return;
                }

                // Method 2: Dispatch custom event.
                previewWindow.dispatchEvent( new Event( 'eapp-refresh' ) );
            } catch ( e ) {
                // Cross-origin or iframe not ready — silent fail.
            }
        }, 500 );
    }

    // Also refresh when Elementor finishes rendering an element.
    elementor.hooks.addAction( 'panel/open_editor/section', scheduleRefresh );
    elementor.hooks.addAction( 'panel/open_editor/container', scheduleRefresh );
    elementor.hooks.addAction( 'panel/open_editor/column', scheduleRefresh );
    elementor.hooks.addAction( 'panel/open_editor/widget', scheduleRefresh );

    function scheduleRefresh() {
        refreshPreview();
    }

} )( jQuery );
