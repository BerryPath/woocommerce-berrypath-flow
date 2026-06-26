# BerryPath Guided Selling Flow for WooCommerce

![BerryPath Guided Selling Flow icon](icon.svg)

BerryPath helps ecommerce teams add guided selling, product finder flows and product advice to their webshop. This plugin adds BerryPath guided selling flow widgets to WooCommerce product pages, product category pages and WordPress content.

Website: [www.berrypath.eu](https://www.berrypath.eu)

## Features

- **BerryPath Guided Selling Flow** settings page under WooCommerce.
- Product fields for showing a guided selling flow widget on a WooCommerce PDP.
- Product category fields for showing a guided selling flow widget on category pages.
- **BerryPath Guided Selling Flow** Gutenberg block and `[berrypath_flow]` shortcode for CMS content.
- Assisted conversion tracking on the WooCommerce thank-you page.

## Configuration

Global settings:

```text
WooCommerce > BerryPath Guided Selling Flow
```

Product pages:

```text
Products > Edit product > Product data > General > BerryPath Guided Selling Flow
```

Category pages:

```text
Products > Categories > Edit category > BerryPath Guided Selling Flow
```

CMS content:

```text
[berrypath_flow flow="YOUR_FLOW_UUID" type="popup"]
```

Publish the flow in BerryPath first, then copy the Flow UUID into WooCommerce. Also make sure the WooCommerce storefront domain is allowed in BerryPath.

## External Service

This plugin loads the [BerryPath embed script](https://www.berrypath.eu/embed/berrypath.js) on pages where a flow widget is shown. BerryPath receives the Flow UUID, locale, market code and configured product identifier needed to render the widget.

When success pixel tracking is enabled, the WooCommerce thank-you page passes order total and configured product identifiers to BerryPath so assisted conversions can be measured. This can be disabled in the plugin settings.

Service provider: [BerryPath](https://www.berrypath.eu)  
Privacy policy: [https://www.berrypath.eu/privacy](https://www.berrypath.eu/privacy)

## Template Overrides

The plugin is built so storefront markup is easy to customize from a theme. Copy any template from `templates/` to your theme under `berrypath-flow/`.

```text
wp-content/themes/your-child-theme/berrypath-flow/widget.php
wp-content/themes/your-child-theme/berrypath-flow/product-widget.php
wp-content/themes/your-child-theme/berrypath-flow/category-widget.php
wp-content/themes/your-child-theme/berrypath-flow/content-widget.php
```

Templates:

- `widget.php`: shared widget markup.
- `product-widget.php`: product detail page placement.
- `category-widget.php`: product category placement.
- `content-widget.php`: Gutenberg block and shortcode placement.

Styling lives in `assets/css/berrypath-flow.css` and uses BEM classes plus CSS custom properties.

Useful filters:

- `berrypath_flow_widget_args`
- `berrypath_flow_widget_template`
- `berrypath_flow_locate_template`
- `berrypath_flow_success_pixel_payload`

## FAQ

### Do I need a BerryPath account?

Yes. You need a BerryPath account to build and publish guided selling flows. You can [start a 14-day trial](https://app.berrypath.eu/register) or review the [BerryPath pricing](https://www.berrypath.eu/pricing) before connecting a flow to WooCommerce.

## WordPress.org Release

Releases are pushed to the WordPress.org SVN repository. Make sure `readme.txt` `Stable tag`, the plugin header `Version`, and the internal plugin version all match before releasing.

```bash
make wporg-release
```

To release an explicit version:

```bash
make wporg-release VERSION=1.0.1
```

The release command uses the WordPress.org username `berrypath` by default and asks SVN for the password without caching it.
The local SVN checkout is kept in `.wporg-svn/`, which is ignored by Git.

## Screenshots

![Homepage widget](docs/screenshots/homepage-widget.png)

![Category page widget](docs/screenshots/category-widget.png)

![Product page widget](docs/screenshots/product-widget.png)

![Popup Flow widget](screenshot-4.png)

## License

MIT. This license is GPL-compatible.
