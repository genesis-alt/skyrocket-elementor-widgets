<?php
/**
 * Client Logo Grid Elementor widget.
 *
 * Lets editors build a repeatable list of client logos, each with an
 * image and an optional link, and renders them as a responsive grid.
 *
 * @package Skyrocket_Elementor_Widgets
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Group_Control_Image_Size;
use Elementor\Utils;

class Skyrocket_Client_Logo_Grid_Widget extends Widget_Base {

	public function get_name() {
		return 'skyrocket-client-logo-grid';
	}

	public function get_title() {
		return esc_html__( 'Client Logo Grid', 'skyrocket-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( Skyrocket_Elementor_Widgets::CATEGORY_SLUG );
	}

	public function get_keywords() {
		return array( 'logo', 'logos', 'client', 'clients', 'grid', 'partners', 'brands' );
	}

	protected function register_controls() {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	/**
	 * Content tab: the repeater of logos.
	 */
	private function register_content_controls() {
		$this->start_controls_section(
			'section_logos',
			array(
				'label' => esc_html__( 'Client Logos', 'skyrocket-elementor-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'logo_image',
			array(
				'label'   => esc_html__( 'Logo', 'skyrocket-elementor-widgets' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array(
					'url' => Utils::get_placeholder_image_src(),
				),
			)
		);

		$repeater->add_control(
			'logo_name',
			array(
				'label'       => esc_html__( 'Client Name', 'skyrocket-elementor-widgets' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'e.g. Acme Corp', 'skyrocket-elementor-widgets' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'logo_link',
			array(
				'label'       => esc_html__( 'Link', 'skyrocket-elementor-widgets' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'skyrocket-elementor-widgets' ),
				'default'     => array(
					'url'         => '',
					'is_external' => true,
					'nofollow'    => false,
				),
				'label_block' => true,
			)
		);

		$this->add_control(
			'logos',
			array(
				'label'       => esc_html__( 'Logos', 'skyrocket-elementor-widgets' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(
					array(
						'logo_name' => esc_html__( 'Client One', 'skyrocket-elementor-widgets' ),
					),
					array(
						'logo_name' => esc_html__( 'Client Two', 'skyrocket-elementor-widgets' ),
					),
					array(
						'logo_name' => esc_html__( 'Client Three', 'skyrocket-elementor-widgets' ),
					),
				),
				'title_field' => '{{{ logo_name }}}',
			)
		);

		$this->add_group_control(
			Group_Control_Image_Size::get_type(),
			array(
				'name'    => 'logo_size',
				'default' => 'medium',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab: grid layout controls.
	 */
	private function register_style_controls() {
		$this->start_controls_section(
			'section_grid_style',
			array(
				'label' => esc_html__( 'Grid', 'skyrocket-elementor-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'skyrocket-elementor-widgets' ),
				'type'           => Controls_Manager::SELECT,
				'default'        => '4',
				'tablet_default' => '3',
				'mobile_default' => '2',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
					'6' => '6',
				),
				'selectors'      => array(
					'{{WRAPPER}} .skyrocket-client-logo-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
				),
			)
		);

		$this->add_responsive_control(
			'row_gap',
			array(
				'label'      => esc_html__( 'Row Gap', 'skyrocket-elementor-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 30,
				),
				'selectors'  => array(
					'{{WRAPPER}} .skyrocket-client-logo-grid' => 'row-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'column_gap',
			array(
				'label'      => esc_html__( 'Column Gap', 'skyrocket-elementor-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 30,
				),
				'selectors'  => array(
					'{{WRAPPER}} .skyrocket-client-logo-grid' => 'column-gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'logo_alignment',
			array(
				'label'     => esc_html__( 'Alignment', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Left', 'skyrocket-elementor-widgets' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'Center', 'skyrocket-elementor-widgets' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'Right', 'skyrocket-elementor-widgets' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'default'   => 'center',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-client-logo-grid__item' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'logo_max_width',
			array(
				'label'      => esc_html__( 'Max Logo Width', 'skyrocket-elementor-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 20,
						'max' => 600,
					),
					'%'  => array(
						'min' => 10,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 100,
				),
				'selectors'  => array(
					'{{WRAPPER}} .skyrocket-client-logo-grid__image' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'grayscale_hover',
			array(
				'label'        => esc_html__( 'Grayscale, Colour on Hover', 'skyrocket-elementor-widgets' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'skyrocket-elementor-widgets' ),
				'label_off'    => esc_html__( 'No', 'skyrocket-elementor-widgets' ),
				'return_value' => 'yes',
				'default'      => '',
				'prefix_class' => 'skyrocket-client-logo-grid--grayscale-',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Frontend rendering.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		$logos = ! empty( $settings['logos'] ) && is_array( $settings['logos'] ) ? $settings['logos'] : array();

		if ( empty( $logos ) ) {
			return;
		}

		$this->add_render_attribute( 'grid', 'class', 'skyrocket-client-logo-grid' );
		?>
		<div <?php $this->print_render_attribute_string( 'grid' ); ?>>
			<?php foreach ( $logos as $index => $item ) : ?>
				<?php $this->render_logo_item( $item, $index ); ?>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Renders a single logo item, sanitizing and escaping all output.
	 *
	 * @param array $item  Repeater item settings.
	 * @param int   $index Repeater item index, used for unique render-attribute keys.
	 */
	private function render_logo_item( $item, $index ) {
		$image = isset( $item['logo_image'] ) ? $item['logo_image'] : array();

		if ( empty( $image['url'] ) && empty( $image['id'] ) ) {
			return;
		}

		$name = isset( $item['logo_name'] ) ? $item['logo_name'] : '';
		$link = isset( $item['logo_link'] ) ? $item['logo_link'] : array();

		$has_link   = ! empty( $link['url'] );
		$item_tag   = $has_link ? 'a' : 'div';
		$link_key   = 'logo-link-' . $index;
		$item_key   = 'logo-item-' . $index;

		$this->add_render_attribute( $item_key, 'class', 'skyrocket-client-logo-grid__item' );

		if ( $has_link ) {
			$this->add_link_attributes( $link_key, $link );
			$this->add_render_attribute( $link_key, 'class', 'skyrocket-client-logo-grid__item' );
		}

		$alt = $name ? $name : ( ! empty( $image['alt'] ) ? $image['alt'] : '' );

		$image_html = Group_Control_Image_Size::get_attachment_image_html( $item, 'logo_size', 'logo_image' );

		if ( empty( $image_html ) ) {
			// Fallback for external images without an attachment ID.
			$image_html = sprintf(
				'<img class="skyrocket-client-logo-grid__image" src="%1$s" alt="%2$s" loading="lazy" />',
				esc_url( $image['url'] ),
				esc_attr( $alt )
			);
		}

		printf(
			'<%1$s %2$s>',
			esc_html( $item_tag ),
			$has_link ? $this->get_render_attribute_string( $link_key ) : $this->get_render_attribute_string( $item_key ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Elementor render attributes are escaped internally.
		);

		echo wp_kses_post( $this->wrap_image_html( $image_html ) );

		if ( $name ) {
			printf( '<span class="screen-reader-text">%s</span>', esc_html( $name ) );
		}

		printf( '</%s>', esc_html( $item_tag ) );
	}

	/**
	 * Ensures the returned image markup carries our BEM image class, even
	 * when it was generated by Elementor's image size group control.
	 *
	 * @param string $image_html
	 * @return string
	 */
	private function wrap_image_html( $image_html ) {
		if ( false === strpos( $image_html, 'skyrocket-client-logo-grid__image' ) ) {
			$image_html = preg_replace( '/<img /', '<img class="skyrocket-client-logo-grid__image" ', $image_html, 1 );
		}

		return $image_html;
	}
}
