<?php
/**
 * Bootstrap.
 *
 * @package MiniShopTelegram
 */

namespace MiniShopTelegram;

defined( 'ABSPATH' ) || exit;

/**
 * Wires the plugin into WordPress once WooCommerce is available.
 */
final class Plugin {

	/**
	 * Runs on plugins_loaded.
	 */
	public static function boot(): void {
		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( self::class, 'missing_woocommerce' ) );
			return;
		}
		add_action( 'rest_api_init', array( Rest_Controller::class, 'register' ) );
		Storefront::register();
		Orders::register();
		Notifications::register();
		if ( is_admin() ) {
			Settings_Page::register();
		}
	}

	/**
	 * Admin notice when WooCommerce is not active.
	 */
	public static function missing_woocommerce(): void {
		if ( current_user_can( 'activate_plugins' ) ) {
			echo '<div class="notice notice-error"><p>' . esc_html__( 'Vitrolet Mini Shop for Telegram needs WooCommerce to be installed and active.', 'vitrolet-mini-shop-for-telegram' ) . '</p></div>';
		}
	}
}
