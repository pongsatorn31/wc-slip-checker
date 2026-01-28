<?php

defined('ABSPATH') || exit;

class WSC_Ajax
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
        add_action('wp_ajax_wsc_verify_slip', [$this, 'verify_slip']);
    }

    public function verify_slip()
    {
        check_ajax_referer('wsc_nonce', 'nonce');

        if (!current_user_can('edit_shop_orders')) {
            wp_send_json_error(['message' => 'Permission denied']);
        }

        $qr_data = isset($_POST['qr_data'])
            ? sanitize_text_field(wp_unslash($_POST['qr_data']))
            : '';

        if (empty($qr_data)) {
            wp_send_json_error(['message' => 'No QR data provided']);
        }

        $branch_id = get_option('wsc_branch_id');
        $api_key = get_option('wsc_api_key');

        if (empty($branch_id) || empty($api_key)) {
            wp_send_json_error(['message' => 'API not configured']);
        }

        $response = wp_remote_post(
            'https://api.slipok.com/api/line/apikey/' . $branch_id,
            [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'x-authorization' => $api_key,
                ],
                'body' => wp_json_encode([
                    'data' => $qr_data,
                    'log' => false,
                ]),
                'timeout' => 20,
            ]
        );

        if (is_wp_error($response)) {
            wp_send_json_error(['message' => 'Connection failed: ' . $response->get_error_message()]);
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        if (isset($data['success']) && $data['success'] === true) {
            wp_send_json_success($data['data']);
        }

        $msg = isset($data['message']) ? $data['message'] : 'Verification failed';
        if (isset($data['data']) && is_string($data['data'])) {
            $msg .= ' : ' . $data['data'];
        }

        wp_send_json_error(['message' => $msg]);
    }
}
