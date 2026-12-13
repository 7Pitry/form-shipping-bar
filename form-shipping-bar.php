<?php

/**
 * Plugin Name: FORM Shipping Bar
 * Description: Displays free shipping information.
 * Version: 0.4.0
 */

if (!defined('ABSPATH')) {
    exit;
}

function fsb_enqueue_styles()
{
    wp_enqueue_style(
        'form-shipping-bar-style',
        plugin_dir_url(__FILE__) . 'assets/css/shipping-bar.css',
        array(),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'fsb_enqueue_styles');

function fsb_validate_shipping_data($total, $threshold): bool
{
    return is_numeric($total) && $total >= 0 &&
        is_numeric($threshold) && $threshold > 0;
}

function fsb_get_shipping_title(float $total, float $threshold): string
{
    if ($total < $threshold) {
        $message = "Unlock free shipping";
    } else {
        $message = "Free shipping unlocked!";
    }

    return apply_filters(
        'form_shipping_message_text',
        $message,
        $total,
        $threshold
    );
}

function fsb_get_shipping_description(float $total, float $threshold): string
{
    if ($total < $threshold) {
        return 'Add ' . number_format($threshold - $total, 2) . ' PLN more to your order.';
    } else {
        return "Your order qualifies for free delivery.";
    }
}
function fsb_render_shipping_bar(float $total, float $threshold): string
{
    $icon_url = plugins_url('assets/img/bus-delivery.svg', __FILE__);
    return '<div class="whole-shipping-bar">
    <div class="whole-top-shipping-progress-bar">
        <div class="top-left-shipping-progress-bar">
            <img class="bus-icon" src="' . esc_url($icon_url) . '" alt="Delivery icon">
        </div>
        <div class="top-right-shipping-progress-bar">
            <div class="top-title">
                <p class="text-top upper-text">' . esc_html(fsb_get_shipping_title($total, $threshold)) . '</p>
            </div>
            <div class="top-description">
                <p class="text-top lower-text">' . esc_html(fsb_get_shipping_description($total, $threshold)) . '</p>
            </div>
        </div></div>
        <div class="progress-bar">
        <progress value="' . esc_attr(min($total, $threshold)) . '"
          max="' . esc_attr($threshold) . '"
          class="bar">
        </progress>
        </div>
        <div class="bottom-text-shipping-bar">
    <span class="text-bottom-shipping-bar">'
        . esc_html(number_format($total, 2)) .
        '</span>
    <span class="text-bottom-shipping-bar">'
        . esc_html(number_format($threshold, 2)) .
        '</span>
</div>
        
    </div>';
}


function fsb_render_shipping_shortcode($atts)
{
    $default_threshold = apply_filters(
        'form_shipping_default_threshold',
        200
    );
    $atts = shortcode_atts([
        'total' => null,
        'threshold' => $default_threshold,
    ], $atts);

    $total = $atts['total'];
    $threshold = $atts['threshold'];
    if ($total === null) {
        $total = fsb_get_cart_total();
    }
    if ($total === null) {
        return 'Cart temporarily unavailable.';
    }

    if (!fsb_validate_shipping_data($total, $threshold)) {
        return '<p class="error text"> Wrong data</p>';
    }
    if ($total >= $threshold) {
        do_action('form_shipping_unlocked', $total, $threshold);
    }
    return fsb_render_shipping_bar($total, $threshold);
}

add_shortcode('form_shipping', 'fsb_render_shipping_shortcode');



function fsb_get_cart_total(): ?float
{
    if (!function_exists('WC') || !WC()->cart) {
        return null;
    }
    return WC()->cart->get_cart_contents_total();
}
