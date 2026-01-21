<?php
if(!defined('ABSPATH')) exit;

add_action('admin_menu','rsp_admin_menu');

function rsp_admin_menu(){
    add_menu_page(
        'RealStock Proof',
        'RealStock Proof',
        'manage_options',
        'realstock-proof',
        'rsp_admin_page'
    );
}

function rsp_admin_page(){
    echo '<div class="wrap">';
    echo '<h1>RealStock Proof Settings</h1>';
    echo '<p>v1 shows all features automatically.</p>';
    echo '<p>Pro version will allow rule control.</p>';
    echo '</div>';
}
