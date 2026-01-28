<?php

defined('ABSPATH') || exit;

class WSC_Admin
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
        add_action('admin_enqueue_scripts', [$this, 'enqueue_scripts']);
    }

    public function enqueue_scripts($hook)
    {
        if (!$this->is_order_page($hook)) {
            return;
        }

        $order = $this->get_current_order();
        if (!$order) {
            return;
        }

        wp_enqueue_script(
            'html5-qrcode',
            'https://unpkg.com/html5-qrcode',
            [],
            '2.3.8',
            true
        );

        wp_enqueue_style(
            'wsc-admin',
            WSC_PLUGIN_URL . 'assets/css/admin.css',
            [],
            WSC_VERSION
        );

        wp_enqueue_script(
            'wsc-admin',
            WSC_PLUGIN_URL . 'assets/js/admin.js',
            ['jquery', 'html5-qrcode'],
            WSC_VERSION,
            true
        );

        wp_localize_script('wsc-admin', 'wscData', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wsc_nonce'),
            'orderTotal' => floatval($order->get_total()),
            'i18n' => [
                'verify' => 'Verify Slip',
                'verifying' => 'Verifying...',
                'retry' => 'Try Again',
                'scanning' => 'Scanning QR Code...',
                'sending' => 'Sending to API...',
                'verified' => 'VERIFIED',
                'failed' => 'FAILED',
                'amountShort' => 'Amount Short',
                'amount' => 'Amount',
                'orderAmount' => 'Order Amount',
                'sender' => 'Sender',
                'bank' => 'Bank',
                'time' => 'Time',
                'connectionError' => 'Server connection error',
                'qrError' => 'Cannot read QR Code',
                'required' => 'Required',
            ],
        ]);
    }

    private function is_order_page($hook)
    {
        $valid_hooks = [
            'post.php',
            'woocommerce_page_wc-orders',
        ];
        return in_array($hook, $valid_hooks, true);
    }

    private function get_current_order()
    {
        $order_id = 0;

        if (isset($_GET['post'])) {
            $order_id = absint($_GET['post']);
        } elseif (isset($_GET['id'])) {
            $order_id = absint($_GET['id']);
        }

        if (!$order_id) {
            return false;
        }

        return wc_get_order($order_id);
    }
}
