<?php
/**
 * Shared BerryPath guided selling flow widget markup.
 *
 * Override in your theme at:
 * your-theme/berrypath-flow/widget.php
 *
 * @var array<string, mixed> $widget
 */

defined('ABSPATH') || exit;

$berrypath_flow_widget = isset($widget) && is_array($widget) ? $widget : [];
$berrypath_flow_token = (string)($berrypath_flow_widget['flow'] ?? '');
$berrypath_flow_type = (string)($berrypath_flow_widget['type'] ?? 'popup');
$berrypath_flow_title = (string)($berrypath_flow_widget['title'] ?? '');
$berrypath_flow_description = (string)($berrypath_flow_widget['description'] ?? '');
$berrypath_flow_button = (string)($berrypath_flow_widget['button'] ?? 'Start the choice helper');
$berrypath_flow_market = (string)($berrypath_flow_widget['market'] ?? '');
$berrypath_flow_locale = (string)($berrypath_flow_widget['locale'] ?? '');
$berrypath_flow_product_id = (string)($berrypath_flow_widget['product_id'] ?? '');
$berrypath_flow_classes = array_filter(array_map('sanitize_html_class', (array)($berrypath_flow_widget['classes'] ?? [])));

if ($berrypath_flow_token === '') {
    return;
}

do_action('berrypath_flow_before_widget', $berrypath_flow_widget);
?>
<div class="berrypath-flow-widget-wrapper" data-berrypath-flow-widget>
    <div class="<?php echo esc_attr(implode(' ', $berrypath_flow_classes)); ?>">
        <?php if ($berrypath_flow_title !== '' || $berrypath_flow_description !== '') : ?>
            <div class="berrypath-flow-widget__content">
                <?php if ($berrypath_flow_title !== '') : ?>
                    <div class="berrypath-flow-widget__title"><?php echo esc_html($berrypath_flow_title); ?></div>
                <?php endif; ?>

                <?php if ($berrypath_flow_description !== '') : ?>
                    <div class="berrypath-flow-widget__description"><?php echo esc_html($berrypath_flow_description); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="berrypath-flow-widget__actions">
            <?php if ($berrypath_flow_type === 'inline') : ?>
                <div class="berrypath-flow-widget__embed"
                     data-berrypath-flow="<?php echo esc_attr($berrypath_flow_token); ?>"
                     data-berrypath-type="inline"
                     <?php echo $berrypath_flow_locale !== '' ? 'data-berrypath-locale="' . esc_attr($berrypath_flow_locale) . '"' : ''; ?>
                     <?php echo $berrypath_flow_market !== '' ? 'data-berrypath-market="' . esc_attr($berrypath_flow_market) . '"' : ''; ?>
                     <?php echo $berrypath_flow_product_id !== '' ? 'data-berrypath-product-id="' . esc_attr($berrypath_flow_product_id) . '"' : ''; ?>></div>
            <?php else : ?>
                <button type="button"
                        class="button berrypath-flow-widget__button"
                        data-berrypath-flow="<?php echo esc_attr($berrypath_flow_token); ?>"
                        data-berrypath-type="<?php echo esc_attr($berrypath_flow_type); ?>"
                        <?php echo $berrypath_flow_locale !== '' ? 'data-berrypath-locale="' . esc_attr($berrypath_flow_locale) . '"' : ''; ?>
                        <?php echo $berrypath_flow_market !== '' ? 'data-berrypath-market="' . esc_attr($berrypath_flow_market) . '"' : ''; ?>
                        <?php echo $berrypath_flow_product_id !== '' ? 'data-berrypath-product-id="' . esc_attr($berrypath_flow_product_id) . '"' : ''; ?>>
                    <?php echo esc_html($berrypath_flow_button); ?>
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
do_action('berrypath_flow_after_widget', $berrypath_flow_widget);
