<?php

defined('ABSPATH') || exit;

class WSC_Settings
{

    private static $instance = null;

    public static function instance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        add_action('admin_menu', [$this, 'add_menu']);
        add_action('admin_init', [$this, 'register_settings']);
    }

    public function add_menu()
    {
        add_submenu_page(
            'woocommerce',
            'Slip Checker Settings',
            'Slip Checker',
            'manage_woocommerce',
            'wsc-settings',
            [$this, 'render_page']
        );
    }

    public function register_settings()
    {
        register_setting('wsc_settings', 'wsc_branch_id', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        ]);

        register_setting('wsc_settings', 'wsc_api_key', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
        ]);
    }

    public function render_page()
    {
        if (!current_user_can('manage_woocommerce')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1>Slip Checker Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('wsc_settings'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="wsc_branch_id">Branch ID</label>
                        </th>
                        <td>
                            <input type="text" id="wsc_branch_id" name="wsc_branch_id"
                                value="<?php echo esc_attr(get_option('wsc_branch_id')); ?>" class="regular-text">
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <label for="wsc_api_key">API Key</label>
                        </th>
                        <td>
                            <input type="password" id="wsc_api_key" name="wsc_api_key"
                                value="<?php echo esc_attr(get_option('wsc_api_key')); ?>" class="regular-text">
                            <p class="description">Get your API key from <a href="https://slipok.com" target="_blank">SlipOK</a>
                            </p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
