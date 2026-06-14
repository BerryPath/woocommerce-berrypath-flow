<?php
/**
 * Shared BerryPath Flow widget markup.
 *
 * Override in your theme at:
 * your-theme/berrypath-flow/widget.php
 *
 * @var array<string, mixed> $widget
 */

defined('ABSPATH') || exit;

$widget = isset($widget) && is_array($widget) ? $widget : [];
$flow = (string)($widget['flow'] ?? '');
$type = (string)($widget['type'] ?? 'popup');
$title = (string)($widget['title'] ?? '');
$description = (string)($widget['description'] ?? '');
$button = (string)($widget['button'] ?? 'Start the choice helper');
$market = (string)($widget['market'] ?? '');
$locale = (string)($widget['locale'] ?? '');
$product_id = (string)($widget['product_id'] ?? '');
$classes = array_filter(array_map('sanitize_html_class', (array)($widget['classes'] ?? [])));

if ($flow === '') {
    return;
}

do_action('berrypath_flow_before_widget', $widget);
?>
<div class="berrypath-flow-widget-wrapper" data-berrypath-flow-widget>
    <div class="<?php echo esc_attr(implode(' ', $classes)); ?>">
        <?php if ($title !== '' || $description !== '') : ?>
            <div class="berrypath-flow-widget__content">
                <?php if ($title !== '') : ?>
                    <div class="berrypath-flow-widget__title"><?php echo esc_html($title); ?></div>
                <?php endif; ?>

                <?php if ($description !== '') : ?>
                    <div class="berrypath-flow-widget__description"><?php echo esc_html($description); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="berrypath-flow-widget__actions">
            <?php if ($type === 'inline') : ?>
                <div class="berrypath-flow-widget__embed"
                     data-berrypath-flow="<?php echo esc_attr($flow); ?>"
                     data-berrypath-type="inline"
                     <?php echo $locale !== '' ? 'data-berrypath-locale="' . esc_attr($locale) . '"' : ''; ?>
                     <?php echo $market !== '' ? 'data-berrypath-market="' . esc_attr($market) . '"' : ''; ?>
                     <?php echo $product_id !== '' ? 'data-berrypath-product-id="' . esc_attr($product_id) . '"' : ''; ?>></div>
            <?php else : ?>
                <button type="button"
                        class="button berrypath-flow-widget__button"
                        data-berrypath-flow="<?php echo esc_attr($flow); ?>"
                        data-berrypath-type="<?php echo esc_attr($type); ?>"
                        <?php echo $locale !== '' ? 'data-berrypath-locale="' . esc_attr($locale) . '"' : ''; ?>
                        <?php echo $market !== '' ? 'data-berrypath-market="' . esc_attr($market) . '"' : ''; ?>
                        <?php echo $product_id !== '' ? 'data-berrypath-product-id="' . esc_attr($product_id) . '"' : ''; ?>>
                    <?php echo esc_html($button); ?>
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
do_action('berrypath_flow_after_widget', $widget);
