<?php
/**
 * Plugin Name: Elementor Tabbed Gallery Widget
 * Description: Custom Elementor widget for tabbed image galleries with golden pill-shaped tabs and mobile swipe support
 * Version: 1.0.0
 * Author: Your Name
 * Text Domain: elementor-tabbed-gallery
 * Requires Plugins: elementor
 * Elementor tested up to: 3.24.0
 * Elementor Pro tested up to: 3.24.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Main Elementor Tabbed Gallery Class
 */
final class Elementor_Tabbed_Gallery {

    /**
     * Plugin Version
     */
    const VERSION = '1.0.0';

    /**
     * Minimum Elementor Version
     */
    const MINIMUM_ELEMENTOR_VERSION = '3.0.0';

    /**
     * Minimum PHP Version
     */
    const MINIMUM_PHP_VERSION = '7.4';

    /**
     * Instance
     */
    private static $_instance = null;

    /**
     * Instance
     */
    public static function instance() {
        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    /**
     * Constructor
     */
    public function __construct() {
        add_action( 'plugins_loaded', [ $this, 'init' ] );
    }

    /**
     * Initialize the plugin
     */
    public function init() {

        // Check if Elementor is installed and activated
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'admin_notice_missing_elementor' ] );
            return;
        }

        // Check for required Elementor version
        if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
            add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
            return;
        }

        // Check for required PHP version
        if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
            add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
            return;
        }

        // Register widget
        add_action( 'elementor/widgets/register', [ $this, 'register_widgets' ] );

        // Register widget styles
        add_action( 'elementor/frontend/after_enqueue_styles', [ $this, 'widget_styles' ] );

        // Register widget scripts
        add_action( 'elementor/frontend/after_register_scripts', [ $this, 'widget_scripts' ] );
    }

    /**
     * Admin notice for missing Elementor
     */
    public function admin_notice_missing_elementor() {
        if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
        $message = sprintf(
            esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'elementor-tabbed-gallery' ),
            '<strong>' . esc_html__( 'Elementor Tabbed Gallery', 'elementor-tabbed-gallery' ) . '</strong>',
            '<strong>' . esc_html__( 'Elementor', 'elementor-tabbed-gallery' ) . '</strong>'
        );
        printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
    }

    /**
     * Admin notice for minimum Elementor version
     */
    public function admin_notice_minimum_elementor_version() {
        if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
        $message = sprintf(
            esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'elementor-tabbed-gallery' ),
            '<strong>' . esc_html__( 'Elementor Tabbed Gallery', 'elementor-tabbed-gallery' ) . '</strong>',
            '<strong>' . esc_html__( 'Elementor', 'elementor-tabbed-gallery' ) . '</strong>',
            self::MINIMUM_ELEMENTOR_VERSION
        );
        printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
    }

    /**
     * Admin notice for minimum PHP version
     */
    public function admin_notice_minimum_php_version() {
        if ( isset( $_GET['activate'] ) ) unset( $_GET['activate'] );
        $message = sprintf(
            esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'elementor-tabbed-gallery' ),
            '<strong>' . esc_html__( 'Elementor Tabbed Gallery', 'elementor-tabbed-gallery' ) . '</strong>',
            '<strong>' . esc_html__( 'PHP', 'elementor-tabbed-gallery' ) . '</strong>',
            self::MINIMUM_PHP_VERSION
        );
        printf( '<div class="notice notice-warning is-dismissible"><p>%1$s</p></div>', $message );
    }

    /**
     * Register Widgets
     */
    public function register_widgets( $widgets_manager ) {
        require_once( __DIR__ . '/widgets/tabbed-gallery-widget.php' );
        $widgets_manager->register( new \Elementor_Tabbed_Gallery_Widget() );
    }

    /**
     * Widget Styles
     */
    public function widget_styles() {
        wp_register_style( 'elementor-tabbed-gallery', plugins_url( 'assets/css/tabbed-gallery.css', __FILE__ ), [], self::VERSION );
        wp_enqueue_style( 'elementor-tabbed-gallery' );
    }

    /**
     * Widget Scripts
     */
    public function widget_scripts() {
        wp_register_script( 'elementor-tabbed-gallery', plugins_url( 'assets/js/tabbed-gallery.js', __FILE__ ), [ 'jquery' ], self::VERSION, true );
        wp_enqueue_script( 'elementor-tabbed-gallery' );
    }
}

Elementor_Tabbed_Gallery::instance();
