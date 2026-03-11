<?php
/**
 * Plugin Name: Optical Category Mega Banner
 * Plugin URI:  https://anura.dev/optical-category-mega-banner
 * Description: Category navigation with hover mega-menu dropdowns and hero banner section for optical stores. Includes full admin panel, WooCommerce integration, shortcode & Gutenberg block.
 * Version:     1.3.0
 * Author:      Anura Dev
 * Author URI:  https://anura.dev
 * Text Domain: ocmb
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 6.0
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

defined( 'ABSPATH' ) || exit;

define( 'OCMB_VERSION', '1.3.0' );
define( 'OCMB_PLUGIN_FILE', __FILE__ );
define( 'OCMB_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'OCMB_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'OCMB_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

register_activation_hook( __FILE__, array( 'OCMB_Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'OCMB_Plugin', 'deactivate' ) );

final class OCMB_Plugin {

    private static $instance = null;

    public static function instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->includes();
        $this->init_hooks();
    }

    public static function activate() {
        require_once OCMB_PLUGIN_DIR . 'includes/class-ocmb-db.php';
        OCMB_DB::create_tables();
        OCMB_DB::seed_defaults();
        flush_rewrite_rules();
    }

    public static function deactivate() {
        flush_rewrite_rules();
    }

    private function includes() {
        require_once OCMB_PLUGIN_DIR . 'includes/class-ocmb-db.php';
        require_once OCMB_PLUGIN_DIR . 'includes/class-ocmb-admin.php';
        require_once OCMB_PLUGIN_DIR . 'includes/class-ocmb-frontend.php';
    }

    private function init_hooks() {
        add_action( 'init', array( $this, 'load_textdomain' ) );
        add_action( 'init', array( $this, 'register_shortcode' ) );
        add_action( 'init', array( $this, 'register_block' ) );

        if ( is_admin() ) {
            OCMB_Admin::instance();
        }

        OCMB_Frontend::instance();
    }

    public function load_textdomain() {
        load_plugin_textdomain( 'ocmb', false, dirname( OCMB_PLUGIN_BASENAME ) . '/languages' );
    }

    public function register_shortcode() {
        add_shortcode( 'optical_category_mega_banner', array( OCMB_Frontend::instance(), 'render_shortcode' ) );
    }

    public function register_block() {
        if ( ! function_exists( 'register_block_type' ) ) {
            return;
        }

        wp_register_script(
            'ocmb-block-editor',
            OCMB_PLUGIN_URL . 'assets/js/block-editor.js',
            array( 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components' ),
            OCMB_VERSION,
            true
        );

        register_block_type( 'ocmb/category-mega-banner', array(
            'editor_script'   => 'ocmb-block-editor',
            'render_callback' => array( OCMB_Frontend::instance(), 'render_shortcode' ),
            'attributes'      => array(
                'showHero' => array(
                    'type'    => 'boolean',
                    'default' => true,
                ),
            ),
        ) );
    }
}

add_action( 'plugins_loaded', function () {
    OCMB_Plugin::instance();
} );
