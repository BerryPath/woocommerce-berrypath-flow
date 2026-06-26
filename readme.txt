=== BerryPath Guided Selling Flow ===
Contributors: berrypath
Tags: woocommerce, guided selling, product finder, ecommerce, conversion optimization
Requires at least: 6.5
Tested up to: 7.0
Requires PHP: 8.1
Requires Plugins: woocommerce
Stable tag: 1.0.1
License: MIT
License URI: https://opensource.org/license/mit/

Add BerryPath guided selling flow widgets to WooCommerce product pages, category pages and WordPress content.

== Description ==

BerryPath helps ecommerce teams add guided selling, product finder flows and product advice to their webshop. This plugin adds BerryPath guided selling flow widgets to WooCommerce product pages, product category pages and WordPress content.

Features:

* BerryPath Guided Selling Flow settings page under WooCommerce.
* Product fields for showing a guided selling flow widget on a WooCommerce product detail page.
* Product category fields for showing a guided selling flow widget on category pages.
* BerryPath Guided Selling Flow block and `[berrypath_flow]` shortcode for WordPress content.
* Assisted conversion tracking on the WooCommerce thank-you page.

Publish the flow in BerryPath first, then copy the Flow UUID into WooCommerce. Also make sure the WooCommerce storefront domain is allowed in BerryPath.

Learn more at [BerryPath](https://www.berrypath.eu).

= External service =

This plugin connects to BerryPath to show the Flow widget and, when enabled, measure assisted conversions.

The storefront loads the [BerryPath embed script](https://www.berrypath.eu/embed/berrypath.js) on pages where a flow widget is shown. The script loads the selected flow widget from BerryPath and may receive the Flow UUID, locale, market code and configured product identifier.

On WooCommerce thank-you pages, the plugin can pass order total and configured product identifiers to the BerryPath script so BerryPath can record a guided selling conversion. This can be disabled in the plugin settings.

Service provider: [BerryPath](https://www.berrypath.eu)
Privacy policy: [BerryPath privacy policy](https://www.berrypath.eu/privacy)

== Installation ==

1. Upload the `berrypath-guided-selling-flow` folder to `/wp-content/plugins/`.
2. Activate the plugin in WordPress.
3. Go to WooCommerce > BerryPath Guided Selling Flow.
4. Configure defaults such as market code, locale, product ID source and success pixel.
5. Add a Flow UUID to a product, product category, block or shortcode.

== Frequently Asked Questions ==

= Where do I configure the plugin? =

Go to WooCommerce > BerryPath Guided Selling Flow.

= Can I place a Flow widget in content? =

Yes. Use the BerryPath Guided Selling Flow block or the `[berrypath_flow flow="YOUR_FLOW_UUID" type="popup"]` shortcode.

= Do I need a BerryPath account? =

Yes. You need a BerryPath account to build and publish guided selling flows. You can [start a 14-day trial](https://app.berrypath.eu/register) or review the [BerryPath pricing](https://www.berrypath.eu/pricing) before connecting a flow to WooCommerce.

= Can a theme override the markup? =

Yes. Copy templates from `templates/` to your theme under `berrypath-flow/`.

== Screenshots ==

1. Homepage Flow widget.
2. Category page Flow widget.
3. Product page Flow widget.
4. Popup Flow widget.

== Changelog ==

= 1.0.1 =

* Rename the plugin to BerryPath Guided Selling Flow.
* Add BerryPath logo plugin icons and a popup Flow widget screenshot.
* Improve WordPress.org readme links and account guidance.

= 1.0.0 =

* Initial release.
