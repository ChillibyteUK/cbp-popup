<?php // phpcs:ignore WordPress.Files.FileName.InvalidClassFileName -- This is the main plugin file, not a class file.
/**
 * Plugin Name: CB Popup
 * Plugin URI: https://github.com/Chillibyte/cbp-popup
 * Description: A simple dismissable popup plugin for WordPress homepage
 * Version: 1.0.0
 * Author: Chillibyte - DS
 * License: GPL v2 or later
 *
 * @package cbp-popup
 */

defined( 'ABSPATH' ) || exit;

// Define plugin constants.
define( 'CB_POPUP_VERSION', '1.0.0' );
define( 'CB_POPUP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'CB_POPUP_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Main plugin class for CB Popup functionality.
 *
 * Handles popup display, dismissal, admin settings, and cookie management
 * for a dismissable homepage popup in WordPress.
 */
class CB_Popup {

    /**
     * Constructor for CB_Popup class.
     *
     * Initializes the plugin by setting up WordPress hooks for scripts,
     * popup display, AJAX handling, admin menu, and debug functionality.
     */
    public function __construct() {
        // Hook into WordPress immediately.
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
        add_action( 'wp_footer', array( $this, 'display_popup' ) );
        add_action( 'wp_ajax_cb_dismiss_popup', array( $this, 'dismiss_popup' ) );
        add_action( 'wp_ajax_nopriv_cb_dismiss_popup', array( $this, 'dismiss_popup' ) );
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );

        // Debug hook to check if plugin is loading.
        add_action( 'wp_head', array( $this, 'debug_popup' ) );
    }

    /**
     * Debug function to output diagnostic information for administrators.
     *
     * Outputs HTML comments with debug information when on the front page
     * and the current user has administrative privileges.
     */
    public function debug_popup() {
        if ( is_front_page() && current_user_can( 'manage_options' ) ) {
            echo '<!-- CB Popup Debug: Plugin loaded, on front page -->';
        }
    }

    /**
     * Enqueues JavaScript and CSS files for the popup functionality.
     *
     * Only loads scripts and styles on the front page. Includes AJAX configuration
     * and cookie settings through wp_localize_script. Provides debug output for
     * administrators to verify file existence.
     */
    public function enqueue_scripts() {
        // Only load on homepage.
        if ( is_front_page() ) {
            $js_path  = CB_POPUP_PLUGIN_PATH . 'assets/popup.js';
            $css_path = CB_POPUP_PLUGIN_PATH . 'assets/popup.css';

            // Debug for admins.
            if ( current_user_can( 'manage_options' ) ) {
                echo '<!-- CB Popup Debug: Enqueueing scripts on front page -->';
                echo '<!-- JS exists: ' . ( file_exists( $js_path ) ? 'yes' : 'no' ) . ' -->';
                echo '<!-- CSS exists: ' . ( file_exists( $css_path ) ? 'yes' : 'no' ) . ' -->';
            }

            if ( file_exists( $js_path ) ) {
                wp_enqueue_script( 'cb-popup-js', CB_POPUP_PLUGIN_URL . 'assets/popup.js', array(), CB_POPUP_VERSION, true );

                // Localize script for AJAX and settings.
                wp_localize_script(
					'cb-popup-js',
					'cb_popup_ajax',
					array(
						'ajax_url'        => admin_url( 'admin-ajax.php' ),
						'nonce'           => wp_create_nonce( 'cb_popup_nonce' ),
						'use_cookies'     => get_option( 'cb_popup_use_cookies', 1 ),
						'cookie_duration' => get_option( 'cb_popup_cookie_duration', 12 ),
						'cookie_unit'     => get_option( 'cb_popup_cookie_unit', 'hours' ),
					)
				);
            }

            if ( file_exists( $css_path ) ) {
                wp_enqueue_style( 'cb-popup-css', CB_POPUP_PLUGIN_URL . 'assets/popup.css', array(), CB_POPUP_VERSION );
            }
        }
    }

    /**
     * Displays the popup on the front page if conditions are met.
     *
     * Checks if the popup should be displayed based on cookie settings and dismissal status.
     * Renders the popup HTML either from a template file or using fallback inline HTML.
     * Only displays on the homepage and respects the popup enabled setting.
     */
    public function display_popup() {
        // Only display on homepage and if user hasn't dismissed it (if cookies enabled).
        $use_cookies = get_option( 'cb_popup_use_cookies', 1 );
        $should_show = is_front_page() && ( ! $use_cookies || ! $this->is_popup_dismissed() );

        if ( $should_show ) {
            $popup_title      = get_option( 'cb_popup_title', 'Welcome!' );
            $popup_content    = get_option( 'cb_popup_content', 'Welcome to our website! We hope you enjoy your visit.' );
            $popup_enabled    = get_option( 'cb_popup_enabled', 1 );
            $popup_width      = get_option( 'cb_popup_width', 'constrained' );
            $popup_show_title = get_option( 'cb_popup_show_title', 1 );

            // Debug for admins.
            if ( current_user_can( 'manage_options' ) ) {
                echo '<!-- CB Popup Debug: On front page, not dismissed, enabled: ' . ( $popup_enabled ? 'yes' : 'no' ) . ', cookies: ' . ( $use_cookies ? 'enabled' : 'disabled' ) . ' -->';
            }

            if ( $popup_enabled ) {
                $template_path = CB_POPUP_PLUGIN_PATH . 'templates/popup-template.php';
                if ( file_exists( $template_path ) ) {
                    include $template_path;
                } else {
                    // Fallback inline popup if template doesn't exist.
                    $width_class = ( 'full' === $popup_width ) ? 'cb-popup-full' : 'cb-popup-constrained';
                    $title_class = $popup_show_title ? ' cb-popup-with-title' : '';
                    echo '<div id="cb-popup-overlay" class="cb-popup-overlay">
                        <div class="cb-popup ' . esc_attr( $width_class ) . esc_attr( $title_class ) . '">
                            <button class="cb-popup-close" aria-label="Close popup">&times;</button>';

                    if ( $popup_show_title ) {
                        echo '<div class="cb-popup-header">
                                <h2 class="cb-popup-title">' . wp_kses_post( $popup_title ) . '</h2>
                            </div>';
                    }

                    echo '<div class="cb-popup-content">
                                ' . wp_kses_post( $popup_content ) . '
                            </div>
                        </div>
                    </div>';
                }
            }
        }
    }

    /**
     * Handles AJAX request to dismiss the popup and set dismissal cookie.
     *
     * Verifies nonce for security, then sets a cookie to remember the popup
     * dismissal based on the configured duration and unit (hours/days).
     * Only sets cookie if cookie functionality is enabled in settings.
     */
    public function dismiss_popup() {
        // Verify nonce.
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce verification does not require sanitization.
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['nonce'] ), 'cb_popup_nonce' ) ) {
            wp_die( 'Security check failed' );
        }

        // Only set cookie if cookies are enabled.
        $use_cookies = get_option( 'cb_popup_use_cookies', 1 );
        if ( $use_cookies ) {
            $duration = get_option( 'cb_popup_cookie_duration', 12 );
            $unit     = get_option( 'cb_popup_cookie_unit', 'hours' );

            // Calculate expiry time.
            if ( 'days' === $unit ) {
                $expiry_time = time() + ( $duration * 24 * 60 * 60 );
            } else {
                $expiry_time = time() + ( $duration * 60 * 60 );
            }

            // Set cookie to remember dismissal.
            setcookie( 'cb_popup_dismissed', '1', $expiry_time, '/' );
        }

        wp_die(); // Required for AJAX.
    }

    /**
     * Checks if the popup has been dismissed by the user.
     *
     * Verifies if the dismissal cookie exists and has the correct value
     * to determine whether the popup should be hidden for this user.
     *
     * @return bool True if popup has been dismissed, false otherwise.
     */
    private function is_popup_dismissed() {
        return isset( $_COOKIE['cb_popup_dismissed'] ) && '1' === $_COOKIE['cb_popup_dismissed'];
    }

    /**
     * Adds the CB Popup settings page to the WordPress admin menu.
     *
     * Creates an options page under Settings in the WordPress admin dashboard
     * where administrators can configure the popup settings.
     */
    public function add_admin_menu() {
        add_options_page(
            'CB Popup Settings',
            'CB Popup',
            'manage_options',
            'cb-popup-settings',
            array( $this, 'admin_page' )
        );
    }

    /**
     * Renders the CB Popup settings admin page.
     *
     * Handles form submission for popup configuration settings including
     * enabled status, title, content, cookie settings, and display options.
     * Displays the admin interface for managing all popup settings.
     */
    public function admin_page() {
        // Handle form submission.
        // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce verification does not require sanitization.
        if ( isset( $_POST['submit'] ) && isset( $_POST['_wpnonce'] ) && wp_verify_nonce( wp_unslash( $_POST['_wpnonce'] ), 'cb_popup_settings' ) ) {
            // Handle checkboxes properly - unchecked checkboxes don't send POST data.
            update_option( 'cb_popup_enabled', isset( $_POST['cb_popup_enabled'] ) ? 1 : 0 );
            update_option( 'cb_popup_use_cookies', isset( $_POST['cb_popup_use_cookies'] ) ? 1 : 0 );

            // Handle text fields.
            update_option( 'cb_popup_title', isset( $_POST['cb_popup_title'] ) ? sanitize_text_field( wp_unslash( $_POST['cb_popup_title'] ) ) : 'Welcome!' );
            update_option( 'cb_popup_content', isset( $_POST['cb_popup_content'] ) ? wp_kses_post( wp_unslash( $_POST['cb_popup_content'] ) ) : 'Welcome to our website! We hope you enjoy your visit.' );

            // Handle cookie duration with validation.
            $duration = isset( $_POST['cb_popup_cookie_duration'] ) ? intval( $_POST['cb_popup_cookie_duration'] ) : 12;
            $duration = max( 1, min( 8760, $duration ) ); // Ensure between 1 and 8760.
            update_option( 'cb_popup_cookie_duration', $duration );

            // Handle cookie unit with validation.
            $unit = isset( $_POST['cb_popup_cookie_unit'] ) ? sanitize_text_field( wp_unslash( $_POST['cb_popup_cookie_unit'] ) ) : 'hours';
            $unit = in_array( $unit, array( 'hours', 'days' ), true ) ? $unit : 'hours';
            update_option( 'cb_popup_cookie_unit', $unit );

            // Handle modal widths.
            $width = isset( $_POST['cb_popup_width'] ) ? sanitize_text_field( wp_unslash( $_POST['cb_popup_width'] ) ) : 'constrained';
            $width = in_array( $width, array( 'constrained', 'full' ), true ) ? $width : 'constrained';
            update_option( 'cb_popup_width', $width );

            // Handle show title checkbox.
            update_option( 'cb_popup_show_title', isset( $_POST['cb_popup_show_title'] ) ? 1 : 0 );

            echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
        }

        $popup_enabled         = get_option( 'cb_popup_enabled', 1 );
        $popup_title           = get_option( 'cb_popup_title', 'Welcome!' );
        $popup_content         = get_option( 'cb_popup_content', 'Welcome to our website! We hope you enjoy your visit.' );
        $popup_use_cookies     = get_option( 'cb_popup_use_cookies', 1 );
        $popup_cookie_duration = get_option( 'cb_popup_cookie_duration', 12 );
        $popup_cookie_unit     = get_option( 'cb_popup_cookie_unit', 'hours' );
        $popup_width           = get_option( 'cb_popup_width', 'constrained' );
        $popup_show_title      = get_option( 'cb_popup_show_title', 1 );

        include CB_POPUP_PLUGIN_PATH . 'admin/admin-page.php';
    }

    /**
     * Plugin activation hook callback.
     *
     * Sets default option values when the plugin is activated and flushes
     * rewrite rules to ensure proper WordPress functionality.
     */
    public static function activate() {
        // Set default options.
        add_option( 'cb_popup_enabled', 1 );
        add_option( 'cb_popup_title', 'Welcome!' );
        add_option( 'cb_popup_content', 'Welcome to our website! We hope you enjoy your visit.' );
        add_option( 'cb_popup_use_cookies', 1 );
        add_option( 'cb_popup_cookie_duration', 12 );
        add_option( 'cb_popup_cookie_unit', 'hours' );
        add_option( 'cb_popup_width', 'constrained' );
        add_option( 'cb_popup_show_title', 1 );

        // Force flush rewrite rules.
        flush_rewrite_rules();
    }

    /**
     * Plugin deactivation hook callback.
     *
     * Performs cleanup tasks when the plugin is deactivated, including
     * flushing rewrite rules to maintain WordPress functionality.
     */
    public static function deactivate() {
        // Clean up if needed.
        flush_rewrite_rules();
    }

    /**
     * Debug test function for administrators.
     *
     * Displays a test message to administrators to verify the plugin
     * is active and functioning properly.
     */
    public function test() {
        if ( current_user_can( 'manage_options' ) ) {
            echo '<div style="background: #ff0; padding: 10px; margin: 10px;">CB Popup Test: Plugin is active!</div>';
        }
    }
}

// Initialize the plugin.
$cb_popup = new CB_Popup();

// Register activation and deactivation hooks.
register_activation_hook( __FILE__, array( 'CB_Popup', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'CB_Popup', 'deactivate' ) );

// Add test function hook.
add_action( 'wp_footer', array( $cb_popup, 'test' ) );
