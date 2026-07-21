=== BerryPath Guided Selling Flows for WooCommerce ===
Contributors: berrypath
Tags: woocommerce, guided selling, product finder, ecommerce, conversion optimization
Requires at least: 6.5
Tested up to: 7.0
Requires PHP: 7.4
Requires Plugins: woocommerce
Stable tag: 1.0.1
License: MIT
License URI: https://opensource.org/license/mit/

Add guided selling flows and product finders to WooCommerce product, category, and content pages—without custom embed code.

== Description ==

Help shoppers choose the right product instead of leaving when there is too much to compare.

BerryPath lets ecommerce teams build guided selling flows that ask a few relevant questions and recommend products that fit. This plugin places your published BerryPath flows directly in WooCommerce and WordPress, while your catalog, product pages, cart, and checkout stay where they are.

[Start for free](https://app.berrypath.eu/register) · [Try the live demo](https://www.berrypath.eu/demo/category) · [Read the setup guide](https://www.berrypath.eu/docs/woocommerce-plugin)

**New to BerryPath? A free plan is available with 1 guided selling flow and up to 2,500 products.**

= Guide shoppers where decisions happen =

* **Product pages:** confirm whether the current product fits and guide shoppers to stronger alternatives.
* **Category pages:** narrow a large collection before filters and product grids become overwhelming.
* **WordPress content:** turn buying guides, landing pages, and campaign pages into interactive product advice.
* **Popup, sidebar, or inline:** choose the experience that best fits the page and your theme.

= Built for WooCommerce teams =

* Configure global market, locale, and product identifier defaults from WooCommerce.
* Assign a different BerryPath Flow UUID to each product or product category.
* Insert the BerryPath Guided Selling Flows block in the WordPress editor.
* Use the `[berrypath_flow]` shortcode in page builders and custom content.
* Connect recommendations to the current product by ID, SKU, slug, name, global unique ID, custom field, or attribute.
* Measure assisted order value on the WooCommerce thank-you page.
* Override storefront templates and styling from your theme.

= How it works =

1. Build and publish a guided selling flow in BerryPath.
2. Copy its BerryPath Flow UUID.
3. Paste the UUID into a WooCommerce product, category, WordPress block, or shortcode.
4. Test the shopper journey and use BerryPath analytics to improve it.

You need a BerryPath account to build and publish guided selling flows. New accounts can [start free with 1 flow and up to 2,500 products](https://app.berrypath.eu/register), or [view pricing](https://www.berrypath.eu/pricing) when they need more.

= External service =

This plugin connects to BerryPath to display guided selling flows and, when enabled, measure assisted conversions.

The storefront loads the [BerryPath embed script](https://www.berrypath.eu/embed/berrypath.js) only on pages where a BerryPath widget or conversion event is used. The script can receive the BerryPath Flow UUID, locale, market code, and configured product identifier required to render the selected flow.

On WooCommerce thank-you pages, the plugin can pass order total and configured product identifiers to BerryPath so assisted conversions can be recorded. You can disable this in the plugin settings.

Service provider: [BerryPath](https://www.berrypath.eu)
Terms: [BerryPath terms and conditions](https://www.berrypath.eu/terms)
Privacy policy: [BerryPath privacy statement](https://www.berrypath.eu/privacy)

== Installation ==

1. Install **BerryPath Guided Selling Flows for WooCommerce** from Plugins > Add New, or upload the plugin ZIP.
2. Activate the plugin. WooCommerce must also be active.
3. Go to WooCommerce > BerryPath Guided Selling.
4. Review the product matching and assisted conversion defaults.
5. Publish a flow in BerryPath and copy its BerryPath Flow UUID.
6. Add the UUID to a product, product category, BerryPath block, or shortcode.

== Frequently Asked Questions ==

= Do I need a BerryPath account? =

Yes. The WordPress plugin connects WooCommerce to guided selling flows built and published in BerryPath. If you are new to BerryPath, you can [start free](https://app.berrypath.eu/register) with 1 guided selling flow and up to 2,500 products. Existing customers keep using their current BerryPath plan.

= Is BerryPath free to use? =

A free BerryPath plan is available with 1 guided selling flow and up to 2,500 products. The WooCommerce plugin itself has no separate charge. Existing paid customers keep their current plan. See [BerryPath pricing](https://www.berrypath.eu/pricing) if you need more flows, products, or plan features.

= Does BerryPath replace my WooCommerce catalog or checkout? =

No. BerryPath guides the product choice and sends shoppers to your existing WooCommerce products, cart, and checkout.

= Where can I place a guided selling flow? =

You can add a BerryPath Flow UUID to individual products and product categories. For WordPress pages and posts, use the BerryPath Guided Selling Flows block or the shortcode.

= Can I use the plugin with a page builder? =

Yes. Add the shortcode to any builder that supports WordPress shortcodes:

`[berrypath_flow flow="YOUR_FLOW_UUID" type="popup"]`

The supported display types are `popup`, `sidebar`, and `inline`.

= How does BerryPath match the current WooCommerce product? =

Choose the identifier that matches your BerryPath product dataset: product ID, SKU, slug, name, global unique ID, custom field, or product attribute. The plugin sends that value to the flow on product pages.

= What does assisted conversion tracking send? =

When enabled, the WooCommerce thank-you page sends the order total and configured product identifiers to BerryPath. It does not send customer names, email addresses, postal addresses, or payment details. You can disable this tracking in the plugin settings.

= Can a theme override the widget markup and styling? =

Yes. Copy templates from `templates/` to your theme under `berrypath-flow/`. The included CSS also exposes custom properties for common visual adjustments.

== Screenshots ==

1. Ask relevant, easy-to-answer questions in a guided selling popup.
2. Turn shopper answers into a focused shortlist with clear best-match recommendations.
3. Add a guided product finder to landing pages and other WordPress content.
4. Add a published BerryPath Flow UUID and placement options directly to a WooCommerce product.
5. Configure and preview BerryPath Guided Selling Flows in the WordPress block editor.
6. Place guided product advice above a WooCommerce category listing.
7. Help shoppers choose from the product page before they add an item to their cart.
8. Follow the compact three-step setup and review the WooCommerce integration status.

== Changelog ==

= 1.0.1 =

* Rename the plugin to BerryPath Guided Selling Flows for WooCommerce.
* Add a guided setup, useful status summary, documentation links, and placement guidance to the settings page.
* Improve the block editor preview and empty-state guidance.
* Expand product matching field descriptions and plugin action links.
* Rewrite the WordPress.org listing around shopper outcomes, use cases, setup, privacy, and compatibility.
* Make the free plan allowance of 1 flow and up to 2,500 products clear during setup and on WordPress.org.
* Add branded icons, plugin header artwork, and a more complete screenshot set.

= 1.0.0 =

* Initial release.

== Upgrade Notice ==

= 1.0.1 =

Adds clearer setup guidance and presentation while keeping existing BerryPath Flow UUIDs and settings unchanged.
