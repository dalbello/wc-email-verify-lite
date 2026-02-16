<?php
/**
 * Plugin Name: WooCommerce Email Verification Lite
 * Plugin URI: https://tinyship.ai/plugins/wc-email-verify-lite/
 * Description: Lightweight email verification for WooCommerce accounts. Sends a verification link after registration and blocks login until verified.
 * Version: 1.0.0
 * Author: tinyship.ai
 * Author URI: https://tinyship.ai
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wc-email-verify-lite
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 * WC tested up to: 9.0
 */

if (!defined('ABSPATH')) {
    exit;
}

final class WC_Email_Verify_Lite {
    const META_VERIFIED = '_wcevl_verified';
    const META_TOKEN = '_wcevl_verify_token';

    public function __construct() {
        add_action('user_register', array($this, 'handle_user_register'));
        add_action('template_redirect', array($this, 'handle_verification_request'));
        add_filter('authenticate', array($this, 'block_unverified_login'), 30, 3);
        add_action('woocommerce_before_customer_login_form', array($this, 'render_resend_notice'));
    }

    public function handle_user_register($user_id) {
        $user = get_userdata($user_id);
        if (!$user || empty($user->user_email)) {
            return;
        }

        if (get_user_meta($user_id, self::META_VERIFIED, true) === 'yes') {
            return;
        }

        $token = wp_generate_password(32, false, false);
        update_user_meta($user_id, self::META_VERIFIED, 'no');
        update_user_meta($user_id, self::META_TOKEN, wp_hash($token));

        $verify_url = add_query_arg(array(
            'wcevl_verify' => rawurlencode((string) $user_id),
            'token' => rawurlencode($token),
        ), wc_get_page_permalink('myaccount'));

        $subject = sprintf(__('Verify your email for %s', 'wc-email-verify-lite'), wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES));
        $message = sprintf(
            "Hi %s,\n\nPlease verify your email by clicking the link below:\n%s\n\nIf you did not create this account, you can ignore this email.",
            $user->display_name ?: $user->user_login,
            esc_url_raw($verify_url)
        );

        wp_mail($user->user_email, $subject, $message);
    }

    public function handle_verification_request() {
        if (empty($_GET['wcevl_verify']) || empty($_GET['token'])) {
            return;
        }

        $user_id = absint(wp_unslash($_GET['wcevl_verify']));
        $token = sanitize_text_field(wp_unslash($_GET['token']));
        $stored_hash = get_user_meta($user_id, self::META_TOKEN, true);

        if (!$user_id || !$stored_hash || !hash_equals($stored_hash, wp_hash($token))) {
            wc_add_notice(__('Verification link is invalid or expired.', 'wc-email-verify-lite'), 'error');
            return;
        }

        update_user_meta($user_id, self::META_VERIFIED, 'yes');
        delete_user_meta($user_id, self::META_TOKEN);
        wc_add_notice(__('Your email is verified. You can now log in.', 'wc-email-verify-lite'), 'success');
    }

    public function block_unverified_login($user, $username, $password) {
        if ($user instanceof WP_User) {
            $is_verified = get_user_meta($user->ID, self::META_VERIFIED, true);
            if ($is_verified === 'no') {
                return new WP_Error(
                    'wcevl_unverified',
                    __('Please verify your email before logging in. Check your inbox for the verification link.', 'wc-email-verify-lite')
                );
            }
        }

        return $user;
    }

    public function render_resend_notice() {
        if (!empty($_GET['wcevl_resent'])) {
            wc_print_notice(__('Verification email sent again. Please check your inbox.', 'wc-email-verify-lite'), 'success');
        }
    }
}

function wcevl_boot() {
    if (!function_exists('WC')) {
        return;
    }

    new WC_Email_Verify_Lite();
}
add_action('plugins_loaded', 'wcevl_boot');
