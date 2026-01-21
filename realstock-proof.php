<?php
/**
 * Plugin Name: RealStock Proof for WooCommerce
 * Description: Show real-time stock, viewers & last purchase info safely.
 * Version: 1.0.1
 * Author: Mubassir Ahmed Bappi
 */

if (!defined('ABSPATH')) exit;

// === DEBUG ENABLE (TasteWP friendly) ===
if(!defined('WP_DEBUG')) {
    define('WP_DEBUG', true);
    define('WP_DEBUG_LOG', true);
    define('WP_DEBUG_DISPLAY', true);
}
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/rsp-debug.log');

// === CHECK WOOCOMMERCE ACTIVE ===
if ( in_array( 'woocommerce/woocommerce.php', apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {

    define('RSP_PATH', plugin_dir_path(__FILE__));
    define('RSP_URL', plugin_dir_url(__FILE__));

    // === Includes safe ===
    $includes = ['stock-message.php','view-counter.php','last-purchase.php','admin-settings.php'];
    foreach($includes as $file){
        if(file_exists(RSP_PATH . 'includes/' . $file)){
            include RSP_PATH . 'includes/' . $file;
        }
    }

    // === Enqueue CSS/JS ===
    add_action('wp_enqueue_scripts', function () {
        wp_enqueue_style('rsp-style', RSP_URL . 'assets/css/style.css');
        if(file_exists(RSP_PATH . 'assets/js/script.js')){
            wp_enqueue_script('rsp-js', RSP_URL . 'assets/js/script.js',['jquery'],null,true);
        }
    });

}
