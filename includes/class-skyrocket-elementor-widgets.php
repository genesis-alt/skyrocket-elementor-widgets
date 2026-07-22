<?php
/**
 * Core plugin class: registers the "Skyrocket" Elementor category, this
 * plugin's widgets, and the assets they need.
 *
 * @package Skyrocket_Elementor_Widgets
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Skyrocket_Elementor_Widgets {

	const CATEGORY_SLUG = 'skyrocket';

	/**
	 * @var Skyrocket_Elementor_Widgets|null
	 */
	private static $instance = null;

	/**
	 * @return Skyrocket_Elementor_Widgets
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/frontend/after_enqueue_styles', array( $this, 'enqueue_styles' ) );
	}

	/**
	 * Registers a dedicated "Skyrocket" category so all of our widgets are
	 * grouped together in the Elementor panel.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager
	 */
	public function register_category( $elements_manager ) {
		$elements_manager->add_category(
			self::CATEGORY_SLUG,
			array(
				'title' => esc_html__( 'Skyrocket', 'skyrocket-elementor-widgets' ),
				'icon'  => 'fa fa-plug',
			)
		);
	}

	/**
	 * Registers the plugin's Elementor widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager
	 */
	public function register_widgets( $widgets_manager ) {
		require_once SKYROCKET_EW_PATH . 'widgets/class-client-logo-grid-widget.php';
		require_once SKYROCKET_EW_PATH . 'widgets/class-industries-grid-widget.php';

		$widgets_manager->register( new \Skyrocket_Client_Logo_Grid_Widget() );
		$widgets_manager->register( new \Skyrocket_Industries_Grid_Widget() );
	}

	/**
	 * Enqueues the frontend stylesheets used by our widgets.
	 */
	public function enqueue_styles() {
		wp_enqueue_style(
			'skyrocket-ew-client-logo-grid',
			SKYROCKET_EW_URL . 'assets/css/client-logo-grid.css',
			array(),
			SKYROCKET_EW_VERSION
		);

		wp_enqueue_style(
			'skyrocket-ew-industries-grid',
			SKYROCKET_EW_URL . 'assets/css/industries-grid.css',
			array(),
			SKYROCKET_EW_VERSION
		);
	}
}
