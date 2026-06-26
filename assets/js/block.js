(function (blocks, blockEditor, components, element, i18n) {
    var el = element.createElement;
    var __ = i18n.__;
    var InspectorControls = blockEditor.InspectorControls;
    var PanelBody = components.PanelBody;
    var SelectControl = components.SelectControl;
    var TextControl = components.TextControl;
    var TextareaControl = components.TextareaControl;

    blocks.registerBlockType('berrypath/flow', {
        title: __('BerryPath Guided Selling Flow', 'berrypath-flow'),
        description: __('Place a BerryPath guided selling flow widget in WordPress content.', 'berrypath-flow'),
        icon: 'feedback',
        category: 'widgets',
        attributes: {
            flow: {type: 'string', default: ''},
            type: {type: 'string', default: 'popup'},
            title: {type: 'string', default: 'Need help choosing?'},
            description: {type: 'string', default: 'Answer a few short questions and quickly find the product that fits you.'},
            button: {type: 'string', default: 'Start the choice helper'},
            market: {type: 'string', default: ''},
            locale: {type: 'string', default: ''}
        },
        edit: function (props) {
            var attributes = props.attributes;

            function setAttribute(name) {
                return function (value) {
                    var update = {};
                    update[name] = value;
                    props.setAttributes(update);
                };
            }

            return [
                el(
                    InspectorControls,
                    {key: 'inspector'},
                    el(
                        PanelBody,
                        {title: __('BerryPath Guided Selling Flow', 'berrypath-flow'), initialOpen: true},
                        el(TextControl, {
                            label: __('Flow UUID', 'berrypath-flow'),
                            value: attributes.flow,
                            onChange: setAttribute('flow')
                        }),
                        el(SelectControl, {
                            label: __('Display type', 'berrypath-flow'),
                            value: attributes.type,
                            options: [
                                {label: __('Popup', 'berrypath-flow'), value: 'popup'},
                                {label: __('Sidebar', 'berrypath-flow'), value: 'sidebar'},
                                {label: __('Inline', 'berrypath-flow'), value: 'inline'}
                            ],
                            onChange: setAttribute('type')
                        }),
                        el(TextControl, {
                            label: __('Title', 'berrypath-flow'),
                            value: attributes.title,
                            onChange: setAttribute('title')
                        }),
                        el(TextareaControl, {
                            label: __('Description', 'berrypath-flow'),
                            value: attributes.description,
                            onChange: setAttribute('description')
                        }),
                        el(TextControl, {
                            label: __('Button text', 'berrypath-flow'),
                            value: attributes.button,
                            onChange: setAttribute('button')
                        }),
                        el(TextControl, {
                            label: __('Market override', 'berrypath-flow'),
                            value: attributes.market,
                            onChange: setAttribute('market')
                        }),
                        el(TextControl, {
                            label: __('Locale override', 'berrypath-flow'),
                            value: attributes.locale,
                            onChange: setAttribute('locale')
                        })
                    )
                ),
                el(
                    'div',
                    {key: 'preview', className: 'berrypath-flow-block-preview'},
                    el('strong', {}, attributes.title || __('BerryPath Guided Selling Flow', 'berrypath-flow')),
                    el('p', {}, attributes.description || __('Configure the Flow UUID in the block settings.', 'berrypath-flow')),
                    el('span', {}, attributes.button || __('Start the choice helper', 'berrypath-flow'))
                )
            ];
        },
        save: function () {
            return null;
        }
    });
})(window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n);
