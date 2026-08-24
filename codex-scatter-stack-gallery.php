<?php
/**
 * Plugin Name: Codex Scatter Stack Gallery for Elementor
 * Description: A full-width, scroll-scrubbed gallery that gathers a sparse image field into a centered stack before revealing a large caption.
 * Version: 1.0.5
 * Author: Codex
 * Text Domain: codex-scatter-stack-gallery
 * Requires at least: 6.4
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CSTG_VERSION', '1.0.5' );
define( 'CSTG_PATH', plugin_dir_path( __FILE__ ) );
define( 'CSTG_URL', plugin_dir_url( __FILE__ ) );

final class Codex_Scatter_Stack_Gallery_Plugin {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ), 20 );
	}

	public function init() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'elementor_missing_notice' ) );
			return;
		}

		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/frontend/before_register_scripts', array( $this, 'register_assets' ), 30 );
		add_action( 'elementor/frontend/before_register_styles', array( $this, 'register_assets' ), 30 );
		add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'register_assets' ), 30 );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ), 30 );
	}

	public function register_assets() {
		if ( ! wp_script_is( 'cstg-widget', 'registered' ) ) {
			wp_register_script(
				'cstg-widget',
				CSTG_URL . 'assets/js/widget.js',
				array( 'jquery', 'elementor-frontend' ),
				CSTG_VERSION,
				true
			);
		}

		if ( ! wp_style_is( 'cstg-widget', 'registered' ) ) {
			wp_register_style( 'cstg-widget', CSTG_URL . 'assets/css/widget.css', array(), CSTG_VERSION );
		}
	}

	public function register_widgets( $widgets_manager ) {
		require_once CSTG_PATH . 'includes/class-cstg-widget.php';
		$widgets_manager->register( new \Codex_Scatter_Stack_Gallery_Widget() );
	}

	public function elementor_missing_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		echo '<div class="notice notice-warning"><p>';
		echo esc_html__( 'Codex Scatter Stack Gallery requires Elementor to be installed and active.', 'codex-scatter-stack-gallery' );
		echo '</p></div>';
	}
}

Codex_Scatter_Stack_Gallery_Plugin::instance();
