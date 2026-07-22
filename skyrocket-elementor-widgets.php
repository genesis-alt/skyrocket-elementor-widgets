<?php
/**
 * Plugin Name:       Skyrocket Elementor Widgets
 * Plugin URI:         https://skyrocketmarketing.com.au/
 * Description:       Adds custom Elementor widgets built by Skyrocket Marketing, starting with a repeatable Client Logo Grid.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Skyrocket Marketing
 * Author URI:        https://skyrocketmarketing.com.au/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       skyrocket-elementor-widgets
 * Domain Path:       /languages
 *
 * Elementor tested up to: 3.20
 * Elementor Pro tested up to: 3.20
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SKYROCKET_EW_VERSION', '1.0.0' );
define( 'SKYROCKET_EW_FILE', __FILE__ );
define( 'SKYROCKET_EW_PATH', plugin_dir_path( __FILE__ ) );
define( 'SKYROCKET_EW_URL', plugin_dir_url( __FILE__ ) );
define( 'SKYROCKET_EW_MIN_ELEMENTOR_VERSION', '3.5.0' );
define( 'SKYROCKET_EW_MIN_PHP_VERSION', '7.4' );

/**
 * Bootstraps the plugin once all other plugins have loaded so we can
 * safely check for an active Elementor installation.
 */
function skyrocket_ew_init() {

	load_plugin_textdomain( 'skyrocket-elementor-widgets', false, dirname( plugin_basename( SKYROCKET_EW_FILE ) ) . '/languages' );

	if ( ! did_action( 'elementor/loaded' ) ) {
		add_action( 'admin_notices', 'skyrocket_ew_missing_elementor_notice' );
		return;
	}

	if ( ! version_compare( ELEMENTOR_VERSION, SKYROCKET_EW_MIN_ELEMENTOR_VERSION, '>=' ) ) {
		add_action( 'admin_notices', 'skyrocket_ew_minimum_elementor_version_notice' );
		return;
	}

	if ( version_compare( PHP_VERSION, SKYROCKET_EW_MIN_PHP_VERSION, '<' ) ) {
		add_action( 'admin_notices', 'skyrocket_ew_minimum_php_version_notice' );
		return;
	}

	require_once SKYROCKET_EW_PATH . 'includes/class-skyrocket-elementor-widgets.php';

	Skyrocket_Elementor_Widgets::instance();
}
add_action( 'plugins_loaded', 'skyrocket_ew_init' );

/**
 * Admin notice: Elementor is not installed or activated.
 */
function skyrocket_ew_missing_elementor_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$message = sprintf(
		/* translators: 1: Plugin name, 2: Elementor. */
		esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'skyrocket-elementor-widgets' ),
		'<strong>' . esc_html__( 'Skyrocket Elementor Widgets', 'skyrocket-elementor-widgets' ) . '</strong>',
		'<strong>' . esc_html__( 'Elementor', 'skyrocket-elementor-widgets' ) . '</strong>'
	);

	printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
}

/**
 * Admin notice: Elementor version is too old.
 */
function skyrocket_ew_minimum_elementor_version_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$message = sprintf(
		/* translators: 1: Plugin name, 2: Elementor, 3: Required version. */
		esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'skyrocket-elementor-widgets' ),
		'<strong>' . esc_html__( 'Skyrocket Elementor Widgets', 'skyrocket-elementor-widgets' ) . '</strong>',
		'<strong>' . esc_html__( 'Elementor', 'skyrocket-elementor-widgets' ) . '</strong>',
		esc_html( SKYROCKET_EW_MIN_ELEMENTOR_VERSION )
	);

	printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
}

/**
 * Admin notice: PHP version is too old.
 */
function skyrocket_ew_minimum_php_version_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	$message = sprintf(
		/* translators: 1: Plugin name, 2: PHP, 3: Required version. */
		esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'skyrocket-elementor-widgets' ),
		'<strong>' . esc_html__( 'Skyrocket Elementor Widgets', 'skyrocket-elementor-widgets' ) . '</strong>',
		'<strong>' . esc_html__( 'PHP', 'skyrocket-elementor-widgets' ) . '</strong>',
		esc_html( SKYROCKET_EW_MIN_PHP_VERSION )
	);

	printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', wp_kses_post( $message ) );
}
