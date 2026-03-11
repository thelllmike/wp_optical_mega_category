/**
 * Gutenberg Block: Optical Category Mega Banner
 */
(function (blocks, element, components, blockEditor) {
    var el         = element.createElement;
    var Fragment   = element.Fragment;
    var ToggleControl = components.ToggleControl;
    var InspectorControls = blockEditor.InspectorControls;
    var PanelBody  = components.PanelBody;

    blocks.registerBlockType('ocmb/category-mega-banner', {
        title: 'Optical Category Mega Banner',
        icon: 'format-gallery',
        category: 'widgets',
        description: 'Display category navigation with mega-menu dropdowns and hero banner.',

        attributes: {
            showHero: {
                type: 'boolean',
                default: true
            }
        },

        edit: function (props) {
            var showHero = props.attributes.showHero;

            return el(Fragment, {},
                el(InspectorControls, {},
                    el(PanelBody, { title: 'Settings', initialOpen: true },
                        el(ToggleControl, {
                            label: 'Show Hero Banner',
                            checked: showHero,
                            onChange: function (val) {
                                props.setAttributes({ showHero: val });
                            }
                        })
                    )
                ),
                el('div', {
                    style: {
                        padding: '32px',
                        background: '#f0f4ff',
                        borderRadius: '8px',
                        textAlign: 'center',
                        border: '2px dashed #1a73e8'
                    }
                },
                    el('p', { style: { fontSize: '16px', fontWeight: '600', color: '#1a73e8', margin: 0 } },
                        'Optical Category Mega Banner'
                    ),
                    el('p', { style: { fontSize: '13px', color: '#666', margin: '8px 0 0' } },
                        showHero ? 'Categories + Hero Banner' : 'Categories Only'
                    )
                )
            );
        },

        save: function () {
            return null; // Server-side rendered.
        }
    });
})(
    window.wp.blocks,
    window.wp.element,
    window.wp.components,
    window.wp.blockEditor
);
