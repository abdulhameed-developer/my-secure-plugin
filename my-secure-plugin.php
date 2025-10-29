<?php

/**
 * Plugin Name: My Secure Plugin
 * Plugin URI: https://github.com/abdulhameed-developer
 * Description: Minimal Secure Plugin Skeleton with an options page.
 * Version: 0.1
 * Author: Abdul Hameed
 * Author URI: https://www.linkedin.com/in/abdul-hameed-website-developer/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: my-secure-plugin
 * Domain Path: /languages
 */

// Prevent direct access
if(! defined( 'ABSPATH' )){
    exit();
}
// global function bhi add kar sakte ho (helps theme developers): 
// Add yeh class-msp-helpers.php ke neeche ya my-secure-plugin.php mein:
//Ye below code optional hai — class based approach already enough hai.
if ( ! function_exists( 'msp_get_option' ) ) {
    function msp_get_option( $key, $default = '' ) {
        return MSP_Helpers::get_option( $key, $default );
    }
}


// Define constants
define('MSP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MSP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MSP_PLUGIN_VERSION', '0.1');

// Include admin class
require_once MSP_PLUGIN_DIR . "includes/class-msp-admin.php";

// Include helpers (shortcode + get_option)
require_once MSP_PLUGIN_DIR . "includes/class-msp-helpers.php";

// Initialize plugin (hook into admin_init)
function msp_init_plugin(){
    MSP_Admin::get_instance(); 
}

add_action('plugins_loaded', 'msp_init_plugin');

?>