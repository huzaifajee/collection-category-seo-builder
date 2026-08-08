<?php
/**
 * Plugin Name: Collection & Category SEO Builder
 * Plugin URI: https://devzaic.com/commerce-tools/collection-category-seo-builder
 * Description: Generate SEO titles, meta descriptions, category content, headings, FAQs, image ALT tags and internal linking suggestions for Shopify and WooCommerce collection & category pages using intelligent rule-based templates. No AI, no external APIs, 100% local generation.
 * Version: 1.0.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: Devzaic
 * Author URI: https://devzaic.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ccseob
 * Domain Path: /languages
 *
 * Part of the Devzaic Commerce Tools ecosystem.
 *
 * @package Collection_Category_SEO_Builder
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Core plugin constants.
 */
define( 'CCSEOB_VERSION', '1.0.0' );
define( 'CCSEOB_PLUGIN_FILE', __FILE__ );
define( 'CCSEOB_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'CCSEOB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CCSEOB_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'CCSEOB_MIN_PHP', '7.4' );
define( 'CCSEOB_MIN_WP', '5.8' );

/**
 * Main bootstrap class for the plugin.
 *
 * Handles environment checks, dependency loading and hook registration.
 */
final class CCSEOB_Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var CCSEOB_Plugin|null
	 */
	private static $instance = null;

	/**
	 * Get the singleton instance.
	 *
	 * @return CCSEOB_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor. Kept private to enforce singleton usage.
	 */
	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
		register_activation_hook( CCSEOB_PLUGIN_FILE, array( $this, 'activate' ) );
		register_deactivation_hook( CCSEOB_PLUGIN_FILE, array( $this, 'deactivate' ) );
	}

	/**
	 * Runs environment checks and loads the plugin if the environment is compatible.
	 */
	public function init() {
		if ( ! $this->environment_ok() ) {
			add_action( 'admin_notices', array( $this, 'environment_notice' ) );
			return;
		}

		load_plugin_textdomain( 'ccseob', false, dirname( CCSEOB_PLUGIN_BASENAME ) . '/languages' );

		$this->includes();
		$this->hooks();
	}

	/**
	 * Checks minimum PHP and WordPress version requirements.
	 *
	 * @return bool
	 */
	private function environment_ok() {
		if ( version_compare( PHP_VERSION, CCSEOB_MIN_PHP, '<' ) ) {
			return false;
		}

		global $wp_version;
		if ( version_compare( $wp_version, CCSEOB_MIN_WP, '<' ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Displays an admin notice if the environment requirements are not met.
	 */
	public function environment_notice() {
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html(
				sprintf(
					/* translators: 1: required PHP version, 2: required WP version */
					__( 'Collection & Category SEO Builder requires PHP %1$s+ and WordPress %2$s+. The plugin has been disabled until these requirements are met.', 'ccseob' ),
					CCSEOB_MIN_PHP,
					CCSEOB_MIN_WP
				)
			)
		);
	}

	/**
	 * Loads all required plugin files.
	 */
	private function includes() {
		require_once CCSEOB_PLUGIN_DIR . 'includes/helpers.php';
		require_once CCSEOB_PLUGIN_DIR . 'includes/templates.php';
		require_once CCSEOB_PLUGIN_DIR . 'includes/seo-generator.php';
		require_once CCSEOB_PLUGIN_DIR . 'includes/exporter.php';
		require_once CCSEOB_PLUGIN_DIR . 'includes/settings.php';
		require_once CCSEOB_PLUGIN_DIR . 'includes/shortcode.php';
		require_once CCSEOB_PLUGIN_DIR . 'includes/functions.php';
	}

	/**
	 * Registers WordPress hooks that live at the bootstrap level.
	 */
	private function hooks() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_filter( 'plugin_action_links_' . CCSEOB_PLUGIN_BASENAME, array( $this, 'plugin_action_links' ) );
	}

	/**
	 * Registers (but does not unconditionally enqueue) front-end assets.
	 * Assets are enqueued only on pages that contain the shortcode -
	 * see includes/shortcode.php.
	 */
	public function register_assets() {
		wp_register_style(
			'ccseob-style',
			CCSEOB_PLUGIN_URL . 'assets/css/style.css',
			array(),
			CCSEOB_VERSION
		);

		wp_register_script(
			'ccseob-script',
			CCSEOB_PLUGIN_URL . 'assets/js/script.js',
			array(),
			CCSEOB_VERSION,
			true
		);
	}

	/**
	 * Adds a Settings link to the plugin row on the Plugins admin screen.
	 *
	 * @param array $links Existing plugin action links.
	 * @return array
	 */
	public function plugin_action_links( $links ) {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'options-general.php?page=ccseob-settings' ) ),
			esc_html__( 'Settings', 'ccseob' )
		);
		array_unshift( $links, $settings_link );
		return $links;
	}

	/**
	 * Runs on plugin activation. Sets default options; creates no custom tables.
	 */
	public function activate() {
		if ( version_compare( PHP_VERSION, CCSEOB_MIN_PHP, '<' ) || version_compare( get_bloginfo( 'version' ), CCSEOB_MIN_WP, '<' ) ) {
			deactivate_plugins( CCSEOB_PLUGIN_BASENAME );
			wp_die(
				esc_html(
					sprintf(
						/* translators: 1: required PHP version, 2: required WP version */
						__( 'Collection & Category SEO Builder requires PHP %1$s+ and WordPress %2$s+.', 'ccseob' ),
						CCSEOB_MIN_PHP,
						CCSEOB_MIN_WP
					)
				)
			);
		}

		require_once CCSEOB_PLUGIN_DIR . 'includes/settings.php';
		ccseob_set_default_options();

		flush_rewrite_rules();
	}

	/**
	 * Runs on plugin deactivation.
	 */
	public function deactivate() {
		flush_rewrite_rules();
	}
}

CCSEOB_Plugin::instance();
