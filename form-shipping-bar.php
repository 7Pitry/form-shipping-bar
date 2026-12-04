<?php
/**
 * Plugin Name: FORM Shipping Bar
 * Description: Displays free shipping information.
 * Version: 0.1.0
 */

if(!defined('ABSPATH')){
    exit;
}

function validate_shipping_data($total, $threshold): bool{
    return is_numeric($total)&&$total>=0&&
           is_numeric($threshold)&&$threshold >0;
}

function get_shipping_message(float $total, $threshold): string{
    if($total>=$threshold){
        return '<p>Free shipping unlocked.</p>';
        }else{
        return '<p>Need '.number_format($threshold-$total, 2).'PLN for free shipping</p>';
        }
}

function get_shipping_progress(float $total, float $threshold): string {
    return '<progress value="'.min($total, $threshold).'"
                      max="'.$threshold.'"
                      style="width: 100%;">
            </progress>';
}

function form_shipping_message($atts){    
    $atts = shortcode_atts([
        'total' => 0,
        'threshold'=> 200,
    ], $atts);
    
    $total = $atts['total'];
    $threshold = $atts['threshold'];
    
    if(!validate_shipping_data($total, $threshold)){
        return '<p> Wrong data</p>';    
    }
    
    return get_shipping_progress($total, $threshold).
           get_shipping_message($total, $threshold);
}

add_shortcode('form_shipping', 'form_shipping_message');