<?php
if (!defined('ABSPATH')) exit;

add_action('wp', 'rsp_track_viewers');

function rsp_track_viewers() {
    if(!is_product()) return;
    global $post;
    $key = 'rsp_viewers_' . $post->ID;
    $count = (int) get_transient($key);
    set_transient($key, $count + 1, 60);
}

add_action('woocommerce_single_product_summary','rsp_show_viewers',21);
function rsp_show_viewers() {
    global $post;
    $count = (int)get_transient('rsp_viewers_' . $post->ID);
    if($count>0){
        echo "<p class='rsp-viewers'>👀 $count people viewing this product</p>";
    }
}
