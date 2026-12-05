<?php
/**
 * Plugin Name: FORM Shipping Bar
 * Description: Displays free shipping information.
 * Version: 0.3.0
 */

if(!defined('ABSPATH')){
    exit;
}

function fsb_enqueue_styles() {
    wp_enqueue_style(
        'form-shipping-bar-style',
        plugin_dir_url( __FILE__ ) . 'assets/css/shipping-bar.css',
        array(),
        '1.0.0'
    );
}
add_action( 'wp_enqueue_scripts', 'fsb_enqueue_styles' );

function validate_shipping_data($total, $threshold): bool{
    return is_numeric($total)&&$total>=0&&
           is_numeric($threshold)&&$threshold >0;
}

function is_free_shipping_unlocked(float $total, float $threshold): string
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

function is_in_delivery(float $total, float $threshold): string{
    if($total<$threshold){
        return 'Add '.number_format($threshold-$total, 2).' PLN more to your order.';
        }else{
        return "Your order qualifies for free delivery.";
    }
}
function get_shopping_details(float $total, float $threshold): string{
    $icon_url = plugins_url('assets/img/bus-delivery.svg', __FILE__);
    return '<div class="whole-shipping-bar">
    <div class="whole-top-shipping-progress-bar">
        <div class="top-left-shipping-progress-bar">
            <img class="bus-icon" src="' . esc_url($icon_url) . '" alt="Ikona dostawy">
        </div>
        <div class="top-right-shipping-progress-bar">
            <div class="top-title">
                <p class="text-top upper-text">'.esc_html(is_free_shipping_unlocked($total, $threshold)).'</p>
            </div>
            <div class="top-discription">
                <p class="text-top lower-text">'.is_in_delivery($total, $threshold).'</p>
            </div>
        </div></div>
        <div class="progress-bar">
        <progress value="'.min($total, $threshold).'"
                      max="'.$threshold.'"
                      class="bar">
            </progress>
        </div>
        <div class="bottom-text-shipping-bar"><span class="text-bottom-shipping-bar">'.$total.'</span><span class="text-bottom-shipping-bar">'.$threshold.'</span></div>
        
    </div>';
}


function form_shipping_message($atts){    
    $default_threshold = apply_filters(
        'form_shipping_default_threshold',
        200
    );
    $atts = shortcode_atts([
    'total' => 0,
    'threshold' => $default_threshold,], $atts);
    
    $total = $atts['total'];
    $threshold = $atts['threshold'];
    
    if(!validate_shipping_data($total, $threshold)){
        return '<p class="error text"> Wrong data</p>';    
    }
    if ($total >= $threshold) {
    do_action('form_shipping_unlocked', $total, $threshold);
}
    return get_shopping_details($total, $threshold);
}

add_shortcode('form_shipping', 'form_shipping_message');

?>