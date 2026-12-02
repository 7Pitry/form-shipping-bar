<?php
/**
 * Plugin Name: FORM Shipping Bar
 * Description: Displays free shipping information.
 * Version: 0.1.0
 */

if(!defined('ABSPATH')){
    exit;
}

function form_shipping_message($atts){
    $atts = shortcode_atts([
        'total' => 0
    ], $atts);
    $total = $atts['total'];
    if(is_numeric($total)){
        if($total>=200){
        return '<p>Free shipping unlocked.</p>';
        }else{
        return '<p>Need '.number_format(200-$total, 2).'PLN for free shipping</p>';
        }
    }else{
        return '<p>Nie podano liczby.</p>';
    }
    
}

add_shortcode(
    'form_shipping',
    'form_shipping_message'
);