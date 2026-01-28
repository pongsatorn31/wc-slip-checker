<?php
/**
 * Plugin Name: WC Slip Checker
 * Plugin URI: https://github.com/yourusername/wc-slip-checker
 * Description: Verify bank transfer slips via SlipOK API in WooCommerce admin
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yourwebsite.com
 * License: GPL v2 or later
 * Text Domain: wc-slip-checker
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 8.0
 */

defined( 'ABSPATH' ) || exit;

define( 'WSC_VERSION', '1.0.0' );
define( 'WSC_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WSC_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

final class WC_Slip_Checker {

    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->includes();
        $this->init_hooks();
    }

    private function includes() {
        require_once WSC_PLUGIN_DIR . 'includes/class-wsc-settings.php';
        require_once WSC_PLUGIN_DIR . 'includes/class-wsc-ajax.php';
        require_once WSC_PLUGIN_DIR . 'includes/class-wsc-admin.php';
    }

    private function init_hooks() {
        add_action( 'plugins_loaded', [ $this, 'check_woocommerce' ] );
        register_activation_hook( __FILE__, [ $this, 'activate' ] );
    }

    public function check_woocommerce() {
        if ( ! class_exists( 'WooCommerce' ) ) {
            add_action( 'admin_notices', function() {
                echo '<div class="error"><p><strong>WC Slip Checker</strong> requires WooCommerce to be installed and active.</p></div>';
            });
            return;
        }
        
        WSC_Settings::instance();
        WSC_Ajax::instance();
        WSC_Admin::instance();
    }

    public function activate() {
        if ( ! get_option( 'wsc_branch_id' ) ) {
            add_option( 'wsc_branch_id', '' );
        }
        if ( ! get_option( 'wsc_api_key' ) ) {
            add_option( 'wsc_api_key', '' );
        }
    }
}

function wsc() {
    return WC_Slip_Checker::instance();
}

wsc();
