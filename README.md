
# FORM Shipping Bar

## Description

A lightweight WordPress plugin that displays a free shipping progress bar using a shortcode. It dynamically calculates the remaining amount required to unlock free shipping and updates the displayed message based on the provided order value.

## Features

- Free shipping progress bar.
- Configurable order value and free shipping threshold.
- Dynamic shipping status and messages.
- Input validation.
- Custom CSS styling and SVG delivery icon.
- Custom WordPress actions and filters.
- No external dependencies.

## Installation

1. Clone or download this repository.
2. Place the plugin folder inside `wp-content/plugins/`.
3. Open the WordPress admin dashboard.
4. Navigate to **Plugins**.
5. Activate **FORM Shipping Bar**.

## Usage

Add the following shortcode to any WordPress page, post or shortcode-compatible block:

```text
[form_shipping total="150" threshold="200"]
```

The plugin displays the shipping status, remaining amount and progress towards free shipping.

## Shortcode Attributes

| Attribute | Default | Description |
|-----------|---------|-------------|
| `total` | `0` | Current order value in PLN. |
| `threshold` | `200` | Minimum order value required for free shipping. |

The order value must be greater than or equal to zero, and the threshold must be greater than zero.

## Examples

### Default shipping threshold

```text
[form_shipping total="120"]
```

### Custom shipping threshold

```text
[form_shipping total="150" threshold="300"]
```

### Free shipping unlocked

```text
[form_shipping total="250" threshold="200"]
```

## Custom Hooks

The plugin provides custom WordPress hooks that allow developers to extend its functionality without modifying the plugin source code.

| Hook | Type | Description |
|------|------|-------------|
| `form_shipping_default_threshold` | Filter | Modifies the default free shipping threshold. |
| `form_shipping_message_text` | Filter | Modifies the main shipping status message. |
| `form_shipping_unlocked` | Action | Fires when the shortcode is rendered and the free shipping threshold is reached. |

### Modify the default threshold

```php
add_filter('form_shipping_default_threshold', function ($threshold) {
    return 300;
});
```

### Customize the shipping message



### React to free shipping being unlocked

```php
add_action('form_shipping_unlocked', function ($total, $threshold) {
    error_log('Free shipping unlocked. Order value: ' . $total);
}, 10, 2);
```

## Technologies

- PHP
- HTML5
- CSS3
- SVG
- WordPress Shortcode API
- WordPress Plugin API (Actions and Filters)

## Limitations

The order value is currently provided through shortcode attributes. The plugin does not automatically retrieve the WooCommerce cart total or modify shipping costs.

## Changelog

### v0.3.0

- Added custom WordPress filters.
- Added the free shipping unlocked action.
- Enabled external customization of the default threshold.
- Enabled customization of the shipping status message.

## WooCommerce Integration

Since version 0.4.0, FORM Shipping Bar automatically retrieves the current WooCommerce cart value after discounts, excluding shipping and taxes.

### Usage

Automatic cart value:

```text
[form_shipping]
```

Custom free shipping threshold:

```text
[form_shipping threshold="300"]
```

Manual cart value override:

```text
[form_shipping total="150" threshold="200"]
```

### Features

- Automatic WooCommerce cart integration
- Manual cart value override
- Configurable free shipping threshold
- Input validation
- WooCommerce availability handling
- Backward compatibility with existing shortcodes

### Limitations

- Cart changes require a page refresh to update the progress bar.
- The plugin displays free shipping information. Shipping methods must be configured separately in WooCommerce.

## Changelog

### 0.4.0

- Added WooCommerce cart integration.
- Added fallback handling for unavailable carts.
- Improved output escaping.
- Refactored function names using the fsb_ prefix.
- Improved currency formatting.