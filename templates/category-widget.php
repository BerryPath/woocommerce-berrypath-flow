<?php
/**
 * Product category BerryPath guided selling flow widget.
 *
 * Override in your theme at:
 * your-theme/berrypath-flow/category-widget.php
 *
 * @var array<string, mixed> $widget
 * @var array<string, mixed> $source_args
 */

defined('ABSPATH') || exit;

berrypath_flow_render_template('widget.php', [
    'widget' => $widget ?? [],
    'source_args' => $source_args ?? [],
]);
