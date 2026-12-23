<?php
/**
 * Translatable strings used by the Mini App JavaScript.
 *
 * @package MiniShopTelegram
 */

namespace MiniShopTelegram;

defined( 'ABSPATH' ) || exit;

/**
 * Strings are translated in PHP and passed to the app, so one .po file covers PHP and JS.
 */
final class I18n {

	/**
	 * Mini App strings keyed by id.
	 *
	 * @return array<string, string>
	 */
	public static function app_strings(): array {
		return array(
			'all'            => __( 'All', 'vitrolet-mini-shop-for-telegram' ),
			'search'         => __( 'Search products', 'vitrolet-mini-shop-for-telegram' ),
			'add'            => __( 'Add to cart', 'vitrolet-mini-shop-for-telegram' ),
			'added'          => __( 'In cart', 'vitrolet-mini-shop-for-telegram' ),
			'outOfStock'     => __( 'Out of stock', 'vitrolet-mini-shop-for-telegram' ),
			'from'           => __( 'from %s', 'vitrolet-mini-shop-for-telegram' ), // phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment -- %s: price.
			'choose'         => __( 'Choose %s', 'vitrolet-mini-shop-for-telegram' ), // phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment -- %s: attribute name.
			'unavailable'    => __( 'This combination is not available', 'vitrolet-mini-shop-for-telegram' ),
			'cart'           => __( 'Cart', 'vitrolet-mini-shop-for-telegram' ),
			'cartEmpty'      => __( 'Your cart is empty', 'vitrolet-mini-shop-for-telegram' ),
			'cartEmptyHint'  => __( 'Add something from the catalog and it will wait here.', 'vitrolet-mini-shop-for-telegram' ),
			'browse'         => __( 'Browse the catalog', 'vitrolet-mini-shop-for-telegram' ),
			'remove'         => __( 'Remove', 'vitrolet-mini-shop-for-telegram' ),
			'decrease'       => __( 'Decrease quantity', 'vitrolet-mini-shop-for-telegram' ),
			'increase'       => __( 'Increase quantity', 'vitrolet-mini-shop-for-telegram' ),
			'subtotal'       => __( 'Subtotal', 'vitrolet-mini-shop-for-telegram' ),
			'shippingNote'   => __( 'Shipping and taxes are calculated at checkout.', 'vitrolet-mini-shop-for-telegram' ),
			'viewCart'       => __( 'View cart · %s', 'vitrolet-mini-shop-for-telegram' ), // phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment -- %s: subtotal.
			'checkout'       => __( 'Checkout · %s', 'vitrolet-mini-shop-for-telegram' ), // phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment -- %s: subtotal.
			'loading'        => __( 'Loading the catalog…', 'vitrolet-mini-shop-for-telegram' ),
			'loadError'      => __( 'Could not load the shop. Check your connection.', 'vitrolet-mini-shop-for-telegram' ),
			'retry'          => __( 'Try again', 'vitrolet-mini-shop-for-telegram' ),
			'noProducts'     => __( 'Nothing here yet', 'vitrolet-mini-shop-for-telegram' ),
			'noResults'      => __( 'No products match “%s”', 'vitrolet-mini-shop-for-telegram' ), // phpcs:ignore WordPress.WP.I18n.MissingTranslatorsComment -- %s: search text.
			'checkoutError'  => __( 'Checkout failed. Please try again.', 'vitrolet-mini-shop-for-telegram' ),
			'outsideTg'      => __( 'Open this shop from its Telegram bot to place an order.', 'vitrolet-mini-shop-for-telegram' ),
			'cartChanged'    => __( 'Some items changed since you added them and were updated.', 'vitrolet-mini-shop-for-telegram' ),
			'back'           => __( 'Back', 'vitrolet-mini-shop-for-telegram' ),
		);
	}
}
