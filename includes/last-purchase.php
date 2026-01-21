<?php
if (!defined('ABSPATH')) exit;

add_action('woocommerce_single_product_summary','rsp_last_purchase_time',22);

function rsp_last_purchase_time() {
    global $product;
    if(!$product) return;

    $orders = wc_get_orders([
        'limit'=>1,
        'status'=>'completed',
        'orderby'=>'date',
        'order'=>'DESC',
        'meta_query'=>[
            [
                'key'=>'_product_id',
                'value'=>$product->get_id(),
            ]
        ]
    ]);

    if(!$orders) return;

    $time = strtotime($orders[0]->get_date_completed());
    $diff = human_time_diff($time,current_time('timestamp'));
    echo "<p class='rsp-purchase'>🛒 Last purchased <strong>$diff ago</strong></p>";
}
