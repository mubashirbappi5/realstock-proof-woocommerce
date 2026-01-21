<?php
if (!defined('ABSPATH')) exit;

add_action('woocommerce_single_product_summary', 'rsp_low_stock_message', 20);

function rsp_low_stock_message() {
    global $product;
    if(!$product || !$product->managing_stock()) return;

    $stock = $product->get_stock_quantity();
    if($stock > 0 && $stock <= 5){
        echo "<p class='rsp-alert'>🔥 Only <strong>$stock</strong> left in stock!</p>";
    }
}
