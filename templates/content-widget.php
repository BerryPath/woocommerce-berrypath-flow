<?php
/**
 * WordPress content BerryPath guided selling flow widget.
 *
 * Used by the Gutenberg block and [berrypath_flow] shortcode.
 *
 * Override in your theme at:
 * your-theme/berrypath-flow/content-widget.php
 *
 * @var array<string, mixed> $widget
 * @var array<string, mixed> $source_args
 */

defined('ABSPATH') || exit;

berrypath_flow_render_template('widget.php', [
    'widget' => $widget ?? [],
    'source_args' => $source_args ?? [],
]);
