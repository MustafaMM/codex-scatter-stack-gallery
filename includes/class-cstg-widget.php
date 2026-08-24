<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;
use Elementor\Widget_Base;

class Codex_Scatter_Stack_Gallery_Widget extends Widget_Base {

	public function get_name() {
		return 'cstg-scatter-stack-gallery';
	}

	public function get_title() {
		return esc_html__( 'Scatter Stack Gallery', 'codex-scatter-stack-gallery' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	public function get_categories() {
		return array( 'basic' );
	}

	public function get_keywords() {
		return array( 'scatter', 'stack', 'gallery', 'scroll', 'pin', 'gsap', 'story' );
	}

	public function get_script_depends() {
		return array( 'cstg-widget' );
	}

	public function get_style_depends() {
		return array( 'cstg-widget' );
	}

	protected function register_controls() {
		$this->register_content_controls();
		$this->register_motion_controls();
		$this->register_gallery_controls();
		$this->register_caption_controls();
	}

	private function register_content_controls() {
		$this->start_controls_section(
			'content_section',
			array(
				'label' => esc_html__( 'Content', 'codex-scatter-stack-gallery' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Image', 'codex-scatter-stack-gallery' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);
		$repeater->add_control(
			'label',
			array(
				'label'       => esc_html__( 'Editor label', 'codex-scatter-stack-gallery' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Scattered image', 'codex-scatter-stack-gallery' ),
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'alt',
			array(
				'label'       => esc_html__( 'Alternative text', 'codex-scatter-stack-gallery' ),
				'type'        => Controls_Manager::TEXT,
				'description' => esc_html__( 'Leave empty when the image is decorative.', 'codex-scatter-stack-gallery' ),
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'position',
			array(
				'label'   => esc_html__( 'Focal position', 'codex-scatter-stack-gallery' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => array(
					'center center' => esc_html__( 'Center', 'codex-scatter-stack-gallery' ),
					'center top'    => esc_html__( 'Top', 'codex-scatter-stack-gallery' ),
					'center bottom' => esc_html__( 'Bottom', 'codex-scatter-stack-gallery' ),
					'left center'   => esc_html__( 'Left', 'codex-scatter-stack-gallery' ),
					'right center'  => esc_html__( 'Right', 'codex-scatter-stack-gallery' ),
				),
			)
		);

		$defaults = array();
		for ( $i = 1; $i <= 16; $i++ ) {
			$defaults[] = array(
				'label'    => sprintf( esc_html__( 'Scattered image %d', 'codex-scatter-stack-gallery' ), $i ),
				'alt'      => '',
				'position' => 'center center',
				'image'    => array(
					'id'  => 0,
					'url' => CSTG_URL . 'assets/demo/' . sprintf( '%02d.svg', $i ),
				),
			);
		}

		$this->add_control(
			'items',
			array(
				'label'       => esc_html__( 'Gallery images', 'codex-scatter-stack-gallery' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $defaults,
				'title_field' => '{{{ label }}}',
				'description' => esc_html__( 'The reference composition uses sixteen images. Extra images are ignored.', 'codex-scatter-stack-gallery' ),
			)
		);

		$this->add_control(
			'caption',
			array(
				'label'   => esc_html__( 'Caption', 'codex-scatter-stack-gallery' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 3,
				'default' => esc_html__( 'The Art of Perfection?', 'codex-scatter-stack-gallery' ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->add_control(
			'aria_label',
			array(
				'label'       => esc_html__( 'Section accessibility label', 'codex-scatter-stack-gallery' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Images gathering into a stack', 'codex-scatter-stack-gallery' ),
				'label_block' => true,
			)
		);

		$this->end_controls_section();
	}

	private function register_motion_controls() {
		$this->start_controls_section(
			'motion_section',
			array(
				'label' => esc_html__( 'Motion', 'codex-scatter-stack-gallery' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'scroll_distance',
			array(
				'label'       => esc_html__( 'Scroll distance', 'codex-scatter-stack-gallery' ),
				'type'        => Controls_Manager::SLIDER,
				'size_units'  => array( '%' ),
				'range'       => array( '%' => array( 'min' => 300, 'max' => 1200, 'step' => 50 ) ),
				'default'     => array( 'unit' => '%', 'size' => 900 ),
				'description' => esc_html__( '900% matches the reference timing.', 'codex-scatter-stack-gallery' ),
			)
		);

		$this->add_control(
			'stagger',
			array(
				'label'       => esc_html__( 'Image stagger', 'codex-scatter-stack-gallery' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 0.12,
				'step'        => 0.01,
				'default'     => 0.05,
				'description' => esc_html__( '0.05 reproduces the gathering wave in the reference.', 'codex-scatter-stack-gallery' ),
			)
		);

		$this->add_control(
			'scroll_continuity',
			array(
				'label'       => esc_html__( 'Scroll continuity', 'codex-scatter-stack-gallery' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0.05,
				'max'         => 0.5,
				'step'        => 0.01,
				'default'     => 0.18,
				'description' => esc_html__( 'A short local ease, in seconds, that lets the motion decelerate after scrolling stops.', 'codex-scatter-stack-gallery' ),
			)
		);

		$this->add_control(
			'mobile_behavior',
			array(
				'label'   => esc_html__( 'Phones', 'codex-scatter-stack-gallery' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'static',
				'options' => array(
					'static'  => esc_html__( 'Static final stack', 'codex-scatter-stack-gallery' ),
					'animate' => esc_html__( 'Run full animation', 'codex-scatter-stack-gallery' ),
				),
			)
		);

		$this->end_controls_section();
	}

	private function register_gallery_controls() {
		$this->start_controls_section(
			'gallery_style_section',
			array(
				'label' => esc_html__( 'Gallery', 'codex-scatter-stack-gallery' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'background_color',
			array(
				'label'     => esc_html__( 'Background', 'codex-scatter-stack-gallery' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#131417',
				'selectors' => array( '{{WRAPPER}} .cstg-widget' => '--cstg-background: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'grid_gap',
			array(
				'label'      => esc_html__( 'Scattered grid gap', 'codex-scatter-stack-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vw' ),
				'range'      => array( 'vw' => array( 'min' => 0, 'max' => 5, 'step' => 0.1 ) ),
				'default'    => array( 'unit' => 'vw', 'size' => 2 ),
				'selectors'  => array( '{{WRAPPER}} .cstg-widget' => '--cstg-grid-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'image_radius',
			array(
				'label'      => esc_html__( 'Image radius', 'codex-scatter-stack-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 36, 'step' => 1 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 6 ),
				'selectors'  => array( '{{WRAPPER}} .cstg-widget' => '--cstg-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'final_width',
			array(
				'label'      => esc_html__( 'Final stack width', 'codex-scatter-stack-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vw' ),
				'range'      => array(
					'px' => array( 'min' => 180, 'max' => 520, 'step' => 5 ),
					'vw' => array( 'min' => 30, 'max' => 80, 'step' => 1 ),
				),
				'default'        => array( 'unit' => 'px', 'size' => 300 ),
				'mobile_default' => array( 'unit' => 'vw', 'size' => 72 ),
				'selectors'      => array( '{{WRAPPER}} .cstg-widget' => '--cstg-final-width: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'final_height',
			array(
				'label'      => esc_html__( 'Final stack height', 'codex-scatter-stack-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vh' ),
				'range'      => array( 'vh' => array( 'min' => 40, 'max' => 85, 'step' => 1 ) ),
				'default'        => array( 'unit' => 'vh', 'size' => 60 ),
				'mobile_default' => array( 'unit' => 'vh', 'size' => 58 ),
				'selectors'      => array( '{{WRAPPER}} .cstg-widget' => '--cstg-final-height: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'entry_space',
			array(
				'label'      => esc_html__( 'Space before', 'codex-scatter-stack-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vh' ),
				'range'      => array( 'vh' => array( 'min' => 0, 'max' => 100, 'step' => 1 ) ),
				'default'    => array( 'unit' => 'vh', 'size' => 40 ),
				'selectors'  => array( '{{WRAPPER}} .cstg-widget' => '--cstg-entry-space: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'exit_space',
			array(
				'label'      => esc_html__( 'Space after', 'codex-scatter-stack-gallery' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'vh' ),
				'range'      => array( 'vh' => array( 'min' => 0, 'max' => 100, 'step' => 1 ) ),
				'default'    => array( 'unit' => 'vh', 'size' => 40 ),
				'selectors'  => array( '{{WRAPPER}} .cstg-widget' => '--cstg-exit-space: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'full_bleed',
			array(
				'label'        => esc_html__( 'Break out to full viewport width', 'codex-scatter-stack-gallery' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'codex-scatter-stack-gallery' ),
				'label_off'    => esc_html__( 'No', 'codex-scatter-stack-gallery' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	private function register_caption_controls() {
		$this->start_controls_section(
			'caption_style_section',
			array(
				'label' => esc_html__( 'Caption', 'codex-scatter-stack-gallery' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'caption_color',
			array(
				'label'     => esc_html__( 'Text color', 'codex-scatter-stack-gallery' ),
				'type'      => Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .cstg-caption' => 'color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => 'caption_typography',
				'selector' => '{{WRAPPER}} .cstg-caption',
			)
		);

		$this->add_responsive_control(
			'caption_alignment',
			array(
				'label'   => esc_html__( 'Alignment', 'codex-scatter-stack-gallery' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left'   => array( 'title' => esc_html__( 'Left', 'codex-scatter-stack-gallery' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => esc_html__( 'Center', 'codex-scatter-stack-gallery' ), 'icon' => 'eicon-text-align-center' ),
					'right'  => array( 'title' => esc_html__( 'Right', 'codex-scatter-stack-gallery' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default'   => 'center',
				'selectors' => array( '{{WRAPPER}} .cstg-caption' => 'text-align: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		$items    = ! empty( $settings['items'] ) && is_array( $settings['items'] ) ? array_slice( array_values( $settings['items'] ), 0, 16 ) : array();

		if ( empty( $items ) ) {
			return;
		}

		$distance = isset( $settings['scroll_distance']['size'] ) ? absint( $settings['scroll_distance']['size'] ) : 900;
		$stagger  = isset( $settings['stagger'] ) ? (float) $settings['stagger'] : 0.05;
		$continuity = isset( $settings['scroll_continuity'] ) ? (float) $settings['scroll_continuity'] : 0.18;

		$data = array(
			'scrollDistance' => max( 300, min( 1200, $distance ) ),
			'stagger'        => max( 0, min( 0.12, $stagger ) ),
			'continuity'     => max( 0.05, min( 0.5, $continuity ) ),
			'mobileBehavior' => 'animate' === $settings['mobile_behavior'] ? 'animate' : 'static',
		);

		$classes = array( 'cstg-widget' );
		if ( 'yes' === $settings['full_bleed'] ) {
			$classes[] = 'cstg-widget--fullbleed';
		}

		$this->add_render_attribute( 'root', 'class', $classes );
		$this->add_render_attribute( 'root', 'data-cstg-settings', wp_json_encode( $data ) );
		$this->add_render_attribute( 'root', 'style', '--cstg-section-vh:' . esc_attr( (string) ( 100 + $data['scrollDistance'] ) ) . ';' );
		$this->add_render_attribute( 'stage', 'class', 'cstg-stage' );
		$this->add_render_attribute( 'stage', 'role', 'region' );
		$this->add_render_attribute( 'stage', 'aria-label', $settings['aria_label'] );
		?>
		<div <?php echo $this->get_render_attribute_string( 'root' ); ?>>
			<section <?php echo $this->get_render_attribute_string( 'stage' ); ?>>
				<div class="cstg-gallery">
					<?php foreach ( $items as $index => $item ) :
						$image_url = ! empty( $item['image']['url'] ) ? $item['image']['url'] : '';
						$image_id  = ! empty( $item['image']['id'] ) ? absint( $item['image']['id'] ) : 0;
						$alt       = isset( $item['alt'] ) ? $item['alt'] : '';
						$position  = ! empty( $item['position'] ) ? $item['position'] : 'center center';
						?>
						<figure class="cstg-item cstg-pos-<?php echo esc_attr( (string) ( $index + 1 ) ); ?>">
							<?php
							$image_attributes = array(
								'class'     => 'cstg-image',
								'alt'       => $alt,
								'decoding'  => 'async',
								'draggable' => 'false',
								'loading'   => $index >= 14 ? 'eager' : 'lazy',
								'style'     => 'object-position:' . esc_attr( $position ) . ';',
							);

							if ( $index >= 14 ) {
								$image_attributes['fetchpriority'] = 'high';
							}

							if ( $image_id ) {
								echo wp_get_attachment_image( $image_id, 'full', false, $image_attributes );
							} elseif ( $image_url ) {
								printf(
									'<img src="%1$s" class="cstg-image" alt="%2$s" decoding="async" draggable="false" loading="%3$s" style="object-position:%4$s;"%5$s>',
									esc_url( $image_url ),
									esc_attr( $alt ),
									$index >= 14 ? 'eager' : 'lazy',
									esc_attr( $position ),
									$index >= 14 ? ' fetchpriority="high"' : ''
								);
							}
							?>
						</figure>
					<?php endforeach; ?>

					<?php if ( ! empty( $settings['caption'] ) ) : ?>
						<div class="cstg-caption"><?php echo esc_html( $settings['caption'] ); ?></div>
					<?php endif; ?>
				</div>
			</section>
		</div>
		<?php
	}
}
