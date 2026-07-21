# BerryPath Guided Selling Flows for WooCommerce

![BerryPath Guided Selling Flows for WooCommerce](banner-1544x500.png)

Help shoppers choose the right product with guided selling flows on WooCommerce product pages, category pages, and WordPress content.

New to BerryPath? A free plan is available with **1 guided selling flow and up to 2,500 products**. Existing customers keep using their current plan.

- [Start for free](https://app.berrypath.eu/register)
- [WooCommerce integration](https://www.berrypath.eu/integrations/woocommerce)
- [Setup guide](https://www.berrypath.eu/docs/woocommerce-plugin)
- [Live demo](https://www.berrypath.eu/demo/category)

## Features

- Guided onboarding and integration defaults under **WooCommerce > BerryPath Guided Selling**.
- Per-product and per-category BerryPath Flow UUID and placement settings.
- **BerryPath Guided Selling Flows** block and `[berrypath_flow]` shortcode for WordPress content.
- Popup, sidebar, and inline display modes.
- Product matching by ID, SKU, slug, name, global unique ID, custom field, or attribute.
- Assisted conversion tracking on the WooCommerce thank-you page.
- Theme template overrides, CSS custom properties, actions, and filters.

## Configuration

Store defaults:

```text
WooCommerce > BerryPath Guided Selling
```

Product pages:

```text
Products > Edit product > Product data > General > BerryPath Guided Selling Flows
```

Category pages:

```text
Products > Categories > Edit category > BerryPath Guided Selling Flows
```

WordPress content or page builders:

```text
[berrypath_flow flow="YOUR_FLOW_UUID" type="popup"]
```

Publish the flow in BerryPath first, copy its BerryPath Flow UUID into WooCommerce, and make sure the storefront domain is allowed in BerryPath.

## External Service

The plugin loads the [BerryPath embed script](https://www.berrypath.eu/embed/berrypath.js) on pages where a guided selling flow is displayed. BerryPath receives the BerryPath Flow UUID, locale, market code, and configured product identifier required to render the widget.

When assisted conversion tracking is enabled, the WooCommerce thank-you page passes order total and configured product identifiers to BerryPath. Customer names, email addresses, postal addresses, and payment details are not included. Tracking can be disabled in the plugin settings.

Service provider: [BerryPath](https://www.berrypath.eu)
Terms: [BerryPath terms and conditions](https://www.berrypath.eu/terms)
Privacy policy: [BerryPath privacy statement](https://www.berrypath.eu/privacy)

## Template Overrides

Copy any template from `templates/` to a theme under `berrypath-flow/`:

```text
wp-content/themes/your-child-theme/berrypath-flow/widget.php
wp-content/themes/your-child-theme/berrypath-flow/product-widget.php
wp-content/themes/your-child-theme/berrypath-flow/category-widget.php
wp-content/themes/your-child-theme/berrypath-flow/content-widget.php
```

Storefront styling lives in `assets/css/berrypath-flow.css` and uses BEM classes plus CSS custom properties.

Useful extension points:

- `berrypath_flow_before_widget`
- `berrypath_flow_after_widget`
- `berrypath_flow_widget_args`
- `berrypath_flow_widget_template`
- `berrypath_flow_locate_template`
- `berrypath_flow_success_pixel_payload`

## WordPress.org Release

Build a locally installable ZIP:

```bash
make build
```

Prepare and inspect the WordPress.org SVN working copy without publishing:

```bash
make wporg-sync
```

Publish an explicit version after reviewing `svn status`:

```bash
make wporg-release VERSION=1.0.1
```

The release command uses WordPress.org username `berrypath` by default and asks SVN for the password without caching it. The local SVN checkout remains in ignored `.wporg-svn/`.

## Screenshots

WordPress.org screenshots and plugin header artwork are stored at the repository root for synchronization to the SVN `assets/` directory. They are excluded from installable plugin ZIPs.

## License

MIT. This license is GPL-compatible.
