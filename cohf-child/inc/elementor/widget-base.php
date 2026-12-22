<?php
/**
 * Base class for the Cistern of Hope Elementor widgets.
 *
 * Loaded only from the elementor/widgets/register action, so Elementor's
 * classes always exist here. Each widget shows one section of the site and
 * offers: Texts (every sentence it prints), Photos (every photo it uses) and
 * Style (background, spacing, colours and typography), plus Elementor's own
 * Advanced tab.
 *
 * @package COHF_Child
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Widget_Base;

/**
 * One section of the website as an Elementor widget. Subclasses set SECTION.
 */
abstract class COHF_Elementor_Section_Widget extends Widget_Base {

	const SECTION = '';

	/** Registry entry. */
	protected function cohf_entry() {
		$entry = cohf_el_section( static::SECTION );
		return $entry ? $entry : array( 'group' => '', 'title' => static::SECTION, 'texts' => array(), 'images' => array(), 'page' => '' );
	}

	public function get_name() {
		return cohf_el_widget_name( static::SECTION );
	}

	public function get_title() {
		$e = $this->cohf_entry();
		return $e['group'] ? $e['group'] . ': ' . $e['title'] : $e['title'];
	}

	public function get_icon() {
		$e = $this->cohf_entry();
		return empty( $e['part'] ) ? 'eicon-heart' : 'eicon-apps';
	}

	public function get_categories() {
		return array( 'cohf' );
	}

	public function get_keywords() {
		$e = $this->cohf_entry();
		return array_values( array_filter( array( 'cohf', 'cistern', 'hope', 'foundation', strtolower( $e['group'] ), strtolower( $e['title'] ) ) ) );
	}

	public function show_in_panel() {
		return true;
	}

	protected function register_controls() {
		$e = $this->cohf_entry();

		$this->start_controls_section( 'cohf_about', array( 'label' => __( 'About this section', 'cohf-child' ) ) );
		$this->add_control(
			'cohf_note',
			array(
				'type' => Controls_Manager::RAW_HTML,
				'raw'  => '<div class="cohf-el-note">' . esc_html__( 'Change this section\'s wording under Texts and its photos under Photos. An empty box keeps the original wording. Programmes, stories, products, impact figures and contact details fill in automatically from their own menus and from Foundation > Organisation details.', 'cohf-child' ) . '</div>',
			)
		);
		$this->end_controls_section();

		if ( ! empty( $e['texts'] ) ) {
			$this->start_controls_section( 'cohf_texts', array( 'label' => __( 'Texts', 'cohf-child' ) ) );
			foreach ( $e['texts'] as $key => $text ) {
				$plain = wp_strip_all_tags( html_entity_decode( $text, ENT_QUOTES, 'UTF-8' ) );
				$this->add_control(
					't_' . $key,
					array(
						'label'       => wp_trim_words( $plain, 7, '...' ),
						'type'        => mb_strlen( $plain ) > 70 ? Controls_Manager::TEXTAREA : Controls_Manager::TEXT,
						'placeholder' => $plain,
						'label_block' => true,
						'rows'        => 3,
						'default'     => '',
						'description' => false !== strpos( $text, '%' ) ? __( 'Keep the %s or %1$s markers: they are filled in automatically.', 'cohf-child' ) : '',
					)
				);
			}
			$this->end_controls_section();
		}

		if ( ! empty( $e['images'] ) ) {
			$this->start_controls_section( 'cohf_photos', array( 'label' => __( 'Photos', 'cohf-child' ) ) );
			foreach ( $e['images'] as $key ) {
				$this->add_control(
					'i_' . str_replace( '-', '_', $key ),
					array(
						'label'       => ucwords( str_replace( '-', ' ', $key ) ),
						'type'        => Controls_Manager::MEDIA,
						'default'     => array( 'id' => '', 'url' => function_exists( 'cohf_img_url' ) ? (string) cohf_img_url( $key ) : '' ),
						'description' => __( 'Choose a new photo for this section only. Give it alternative text in the Media Library.', 'cohf-child' ),
					)
				);
			}
			$this->end_controls_section();
		}

		$this->start_controls_section( 'cohf_style_section', array( 'label' => __( 'Section', 'cohf-child' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control(
			'cohf_bg',
			array(
				'label'     => __( 'Background colour', 'cohf-child' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} section, {{WRAPPER}} .cohf-el-block' => 'background: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'cohf_pad_top',
			array(
				'label'      => __( 'Space above', 'cohf-child' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 200 ) ),
				'selectors'  => array( '{{WRAPPER}} section' => 'padding-top: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'cohf_pad_bottom',
			array(
				'label'      => __( 'Space below', 'cohf-child' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 200 ) ),
				'selectors'  => array( '{{WRAPPER}} section' => 'padding-bottom: {{SIZE}}{{UNIT}};' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'cohf_style_text', array( 'label' => __( 'Text', 'cohf-child' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'cohf_align',
			array(
				'label'     => __( 'Alignment', 'cohf-child' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'left'   => array( 'title' => __( 'Left', 'cohf-child' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => __( 'Centre', 'cohf-child' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => __( 'Right', 'cohf-child' ), 'icon' => 'eicon-text-align-right' ),
				),
				'selectors' => array( '{{WRAPPER}} .elementor-widget-container' => 'text-align: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'cohf_heading_color',
			array(
				'label'     => __( 'Heading colour', 'cohf-child' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} h1, {{WRAPPER}} h2, {{WRAPPER}} h3, {{WRAPPER}} h4' => 'color: {{VALUE}};' ),
			)
		);
		if ( class_exists( '\Elementor\Group_Control_Typography' ) ) {
			$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'cohf_heading_typo', 'label' => __( 'Heading typography', 'cohf-child' ), 'selector' => '{{WRAPPER}} h1, {{WRAPPER}} h2, {{WRAPPER}} h3' ) );
		}
		$this->add_control(
			'cohf_text_color',
			array(
				'label'     => __( 'Text colour', 'cohf-child' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} p, {{WRAPPER}} li' => 'color: {{VALUE}};' ),
			)
		);
		if ( class_exists( '\Elementor\Group_Control_Typography' ) ) {
			$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'cohf_text_typo', 'label' => __( 'Text typography', 'cohf-child' ), 'selector' => '{{WRAPPER}} p, {{WRAPPER}} li' ) );
		}
		$this->add_control(
			'cohf_btn_bg',
			array(
				'label'     => __( 'Button colour', 'cohf-child' ),
				'type'      => Controls_Manager::COLOR,
				'separator' => 'before',
				'selectors' => array( '{{WRAPPER}} .btn, {{WRAPPER}} .cta, {{WRAPPER}} button[type="submit"]' => 'background-color: {{VALUE}}; border-color: {{VALUE}};' ),
			)
		);
		$this->add_control(
			'cohf_btn_color',
			array(
				'label'     => __( 'Button text colour', 'cohf-child' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .btn, {{WRAPPER}} .cta, {{WRAPPER}} button[type="submit"]' => 'color: {{VALUE}};' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$e     = $this->cohf_entry();
		$s     = $this->get_settings_for_display();
		$texts = array();
		foreach ( array_keys( (array) $e['texts'] ) as $key ) {
			if ( isset( $s[ 't_' . $key ] ) && '' !== trim( (string) $s[ 't_' . $key ] ) ) {
				$texts[ $key ] = (string) $s[ 't_' . $key ];
			}
		}
		$images = array();
		foreach ( (array) $e['images'] as $key ) {
			$c = 'i_' . str_replace( '-', '_', $key );
			if ( ! empty( $s[ $c ]['id'] ) ) {
				$images[ $key ] = (int) $s[ $c ]['id'];
			}
		}
		cohf_el_overrides( 'push', array( 'texts' => $texts, 'images' => $images ) );
		cohf_el_render_section( static::SECTION );
		cohf_el_overrides( 'pop' );
	}
}
