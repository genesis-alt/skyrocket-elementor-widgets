<?php
/**
 * Industries Grid Elementor widget.
 *
 * Renders an eyebrow label, heading and description, followed by a
 * repeatable, responsive grid of "industry" cards — each with a circular
 * icon, title, description and an arrow link.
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
use Elementor\Icons_Manager;

class Skyrocket_Industries_Grid_Widget extends Widget_Base {

	public function get_name() {
		return 'skyrocket-industries-grid';
	}

	public function get_title() {
		return esc_html__( 'Industries Grid', 'skyrocket-elementor-widgets' );
	}

	public function get_icon() {
		return 'eicon-posts-grid';
	}

	public function get_categories() {
		return array( Skyrocket_Elementor_Widgets::CATEGORY_SLUG );
	}

	public function get_keywords() {
		return array( 'industries', 'industry', 'grid', 'cards', 'icon box', 'services' );
	}

	protected function register_controls() {
		$this->register_header_controls();
		$this->register_cards_controls();
		$this->register_section_style_controls();
		$this->register_header_style_controls();
		$this->register_grid_style_controls();
		$this->register_card_style_controls();
	}

	/**
	 * Content tab: eyebrow, heading and description.
	 */
	private function register_header_controls() {
		$this->start_controls_section(
			'section_header',
			array(
				'label' => esc_html__( 'Header', 'skyrocket-elementor-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'eyebrow_text',
			array(
				'label'       => esc_html__( 'Eyebrow Text', 'skyrocket-elementor-widgets' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Industries', 'skyrocket-elementor-widgets' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'heading',
			array(
				'label'       => esc_html__( 'Heading', 'skyrocket-elementor-widgets' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Industries we work with', 'skyrocket-elementor-widgets' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'heading_tag',
			array(
				'label'   => esc_html__( 'Heading HTML Tag', 'skyrocket-elementor-widgets' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array(
					'h1' => 'H1',
					'h2' => 'H2',
					'h3' => 'H3',
					'h4' => 'H4',
					'h5' => 'H5',
					'h6' => 'H6',
				),
			)
		);

		$this->add_control(
			'description',
			array(
				'label'   => esc_html__( 'Description', 'skyrocket-elementor-widgets' ),
				'type'    => Controls_Manager::WYSIWYG,
				'default' => esc_html__( 'A short description of the industries and sectors you work with goes here.', 'skyrocket-elementor-widgets' ),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Content tab: the repeater of industry cards.
	 */
	private function register_cards_controls() {
		$this->start_controls_section(
			'section_cards',
			array(
				'label' => esc_html__( 'Industry Cards', 'skyrocket-elementor-widgets' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'card_icon',
			array(
				'label'   => esc_html__( 'Icon', 'skyrocket-elementor-widgets' ),
				'type'    => Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-chart-line',
					'library' => 'fa-solid',
				),
			)
		);

		$repeater->add_control(
			'card_title',
			array(
				'label'       => esc_html__( 'Title', 'skyrocket-elementor-widgets' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
				'placeholder' => esc_html__( 'e.g. Government', 'skyrocket-elementor-widgets' ),
				'label_block' => true,
			)
		);

		$repeater->add_control(
			'card_description',
			array(
				'label'       => esc_html__( 'Description', 'skyrocket-elementor-widgets' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => '',
				'label_block' => true,
				'rows'        => 4,
			)
		);

		$repeater->add_control(
			'card_link',
			array(
				'label'       => esc_html__( 'Link', 'skyrocket-elementor-widgets' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => esc_html__( 'https://your-link.com', 'skyrocket-elementor-widgets' ),
				'default'     => array(
					'url'         => '',
					'is_external' => false,
					'nofollow'    => false,
				),
				'label_block' => true,
			)
		);

		$this->add_control(
			'cards',
			array(
				'label'       => esc_html__( 'Cards', 'skyrocket-elementor-widgets' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $this->get_default_cards(),
				'title_field' => '{{{ card_title }}}',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Default set of industry cards. Kept generic (not tied to any one
	 * client's content) so this widget stays reusable across sites.
	 *
	 * @return array[]
	 */
	private function get_default_cards() {
		$placeholder_description = esc_html__( 'A short description of this industry goes here.', 'skyrocket-elementor-widgets' );
		$labels                  = array( 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten' );

		$cards = array();

		foreach ( $labels as $label ) {
			$cards[] = array(
				'card_icon'        => array(
					'value'   => 'fas fa-chart-line',
					'library' => 'fa-solid',
				),
				/* translators: %s: Placeholder ordinal word, e.g. "One", "Two". */
				'card_title'       => sprintf( esc_html__( 'Industry %s', 'skyrocket-elementor-widgets' ), $label ),
				'card_description' => $placeholder_description,
			);
		}

		return $cards;
	}

	/**
	 * Style tab: the outer section wrapper (padding and background).
	 */
	private function register_section_style_controls() {
		$this->start_controls_section(
			'section_wrapper_style',
			array(
				'label' => esc_html__( 'Section', 'skyrocket-elementor-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'section_background_color',
			array(
				'label'     => esc_html__( 'Background Color', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#F8F8F8',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-industries-grid' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'section_padding_top',
			array(
				'label'      => esc_html__( 'Padding Top', 'skyrocket-elementor-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 300,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 100,
				),
				'selectors'  => array(
					'{{WRAPPER}} .skyrocket-industries-grid' => 'padding-top: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'section_padding_bottom',
			array(
				'label'      => esc_html__( 'Padding Bottom', 'skyrocket-elementor-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 300,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 100,
				),
				'selectors'  => array(
					'{{WRAPPER}} .skyrocket-industries-grid' => 'padding-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab: eyebrow, heading and description.
	 */
	private function register_header_style_controls() {
		$this->start_controls_section(
			'section_header_style',
			array(
				'label' => esc_html__( 'Header', 'skyrocket-elementor-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'eyebrow_color',
			array(
				'label'     => esc_html__( 'Eyebrow Color', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FF6131',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-industries-grid__eyebrow' => 'color: {{VALUE}}; --skyrocket-industries-eyebrow-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'heading_color',
			array(
				'label'     => esc_html__( 'Heading Color', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#000000',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-industries-grid__heading' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => esc_html__( 'Description Color', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#6D6E6D',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-industries-grid__description' => 'color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab: grid layout controls.
	 */
	private function register_grid_style_controls() {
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
				'default'        => '5',
				'tablet_default' => '2',
				'mobile_default' => '1',
				'options'        => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
				),
				'selectors'      => array(
					'{{WRAPPER}} .skyrocket-industries-grid__cards' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
				),
			)
		);

		$this->add_responsive_control(
			'grid_gap',
			array(
				'label'      => esc_html__( 'Gap', 'skyrocket-elementor-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 10,
				),
				'selectors'  => array(
					'{{WRAPPER}} .skyrocket-industries-grid__cards' => 'gap: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Style tab: card, icon and arrow controls.
	 */
	private function register_card_style_controls() {
		$this->start_controls_section(
			'section_card_style',
			array(
				'label' => esc_html__( 'Card', 'skyrocket-elementor-widgets' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'card_background_color',
			array(
				'label'     => esc_html__( 'Background Color', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-industries-grid__card' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'card_border_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'skyrocket-elementor-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array(
						'min' => 0,
						'max' => 60,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 8,
				),
				'selectors'  => array(
					'{{WRAPPER}} .skyrocket-industries-grid__card' => 'border-radius: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'card_title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#000000',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-industries-grid__card-title' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'card_description_color',
			array(
				'label'     => esc_html__( 'Description Color', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#6D6E6D',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-industries-grid__card-description' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'heading_icon_style',
			array(
				'label'     => esc_html__( 'Icon', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'icon_background_color',
			array(
				'label'     => esc_html__( 'Icon Background Color', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FF6131',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-industries-grid__icon' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FFFFFF',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-industries-grid__icon' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'icon_size',
			array(
				'label'      => esc_html__( 'Icon Circle Size', 'skyrocket-elementor-widgets' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array(
						'min' => 24,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 48,
				),
				'selectors'  => array(
					'{{WRAPPER}} .skyrocket-industries-grid__icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}}; font-size: calc({{SIZE}}{{UNIT}} * 0.42);',
				),
			)
		);

		$this->add_control(
			'heading_arrow_style',
			array(
				'label'     => esc_html__( 'Arrow', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);

		$this->add_control(
			'arrow_color',
			array(
				'label'     => esc_html__( 'Arrow Color', 'skyrocket-elementor-widgets' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#FF6131',
				'selectors' => array(
					'{{WRAPPER}} .skyrocket-industries-grid__arrow' => 'color: {{VALUE}}; border-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Frontend rendering.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="skyrocket-industries-grid">
			<?php
			$this->render_header( $settings );
			$this->render_cards( $settings );
			?>
		</div>
		<?php
	}

	/**
	 * Renders the eyebrow, heading and description.
	 *
	 * @param array $settings Widget settings.
	 */
	private function render_header( $settings ) {
		$has_eyebrow     = ! empty( $settings['eyebrow_text'] );
		$has_heading     = ! empty( $settings['heading'] );
		$has_description = ! empty( $settings['description'] );

		if ( ! $has_eyebrow && ! $has_heading && ! $has_description ) {
			return;
		}

		$heading_tag = in_array( $settings['heading_tag'], array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ), true )
			? $settings['heading_tag']
			: 'h2';
		?>
		<div class="skyrocket-industries-grid__header">
			<?php if ( $has_eyebrow ) : ?>
				<p class="skyrocket-industries-grid__eyebrow"><?php echo esc_html( $settings['eyebrow_text'] ); ?></p>
			<?php endif; ?>

			<?php if ( $has_heading ) : ?>
				<<?php echo esc_html( $heading_tag ); ?> class="skyrocket-industries-grid__heading">
					<?php echo esc_html( $settings['heading'] ); ?>
				</<?php echo esc_html( $heading_tag ); ?>>
			<?php endif; ?>

			<?php if ( $has_description ) : ?>
				<div class="skyrocket-industries-grid__description">
					<?php echo wp_kses_post( $settings['description'] ); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Renders the responsive grid of industry cards.
	 *
	 * @param array $settings Widget settings.
	 */
	private function render_cards( $settings ) {
		$cards = ! empty( $settings['cards'] ) && is_array( $settings['cards'] ) ? $settings['cards'] : array();

		if ( empty( $cards ) ) {
			return;
		}
		?>
		<div class="skyrocket-industries-grid__cards">
			<?php foreach ( $cards as $index => $card ) : ?>
				<?php $this->render_card( $card, $index ); ?>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Renders a single industry card, sanitizing and escaping all output.
	 *
	 * @param array $card  Repeater item settings.
	 * @param int   $index Repeater item index, used for unique render-attribute keys.
	 */
	private function render_card( $card, $index ) {
		$title       = isset( $card['card_title'] ) ? $card['card_title'] : '';
		$description = isset( $card['card_description'] ) ? $card['card_description'] : '';
		$icon        = isset( $card['card_icon'] ) ? $card['card_icon'] : array();
		$link        = isset( $card['card_link'] ) ? $card['card_link'] : array();

		$has_link = ! empty( $link['url'] );
		$card_tag = $has_link ? 'a' : 'div';
		$card_key = 'industry-card-' . $index;

		$this->add_render_attribute( $card_key, 'class', 'skyrocket-industries-grid__card' );

		if ( $has_link ) {
			$this->add_link_attributes( $card_key, $link );
		}
		?>
		<<?php echo esc_html( $card_tag ); ?> <?php $this->print_render_attribute_string( $card_key ); ?>>
			<?php if ( ! empty( $icon['value'] ) ) : ?>
				<span class="skyrocket-industries-grid__icon">
					<?php Icons_Manager::render_icon( $icon, array( 'aria-hidden' => 'true' ) ); ?>
				</span>
			<?php endif; ?>

			<?php if ( $title ) : ?>
				<h3 class="skyrocket-industries-grid__card-title"><?php echo esc_html( $title ); ?></h3>
			<?php endif; ?>

			<?php if ( $description ) : ?>
				<p class="skyrocket-industries-grid__card-description"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>

			<span class="skyrocket-industries-grid__arrow" aria-hidden="true">&rarr;</span>
		</<?php echo esc_html( $card_tag ); ?>>
		<?php
	}
}
