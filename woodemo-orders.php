<?php
/**
 * Plugin Name: WooDemo Orders
 * Plugin URI:  https://github.com/nicsuspended/WooDemo-Orders
 * Description: Generate realistic demo orders for WooCommerce — multi-country customers, traffic source attribution, date ranges, and more. Built for testing & development.
 * Version:     1.0.0
 * Author:      buyreadysite.com
 * Author URI:  https://buyreadysite.com
 * Text Domain: woodemo-orders
 * Domain Path: /languages
 * Requires PHP: 7.4
 * Requires at least: 5.8
 * WC requires at least: 5.0
 * WC tested up to: 9.6
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WOODEMO_VERSION',    '1.0.0' );
define( 'WOODEMO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WOODEMO_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/* ------------------------------------------------------------------ */
/* Declare HPOS compatibility                                         */
/* ------------------------------------------------------------------ */
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );

/* ------------------------------------------------------------------ */
/* Bootstrap after WooCommerce is loaded                              */
/* ------------------------------------------------------------------ */
add_action( 'plugins_loaded', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		add_action( 'admin_notices', function () {
			printf(
				'<div class="notice notice-error"><p>%s</p></div>',
				esc_html__( 'WooDemo Orders requires WooCommerce to be installed and active.', 'woodemo-orders' )
			);
		} );
		return;
	}

	require_once WOODEMO_PLUGIN_DIR . 'includes/class-woodemo-customers.php';
	require_once WOODEMO_PLUGIN_DIR . 'includes/class-woodemo-generator.php';
	require_once WOODEMO_PLUGIN_DIR . 'includes/class-woodemo-admin.php';

	WooDemo_Admin::init();
} );

/* ------------------------------------------------------------------ */
/* Load text domain                                                   */
/* ------------------------------------------------------------------ */
add_action( 'init', function () {
	load_plugin_textdomain( 'woodemo-orders', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
} );
