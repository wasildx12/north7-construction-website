<?php
/**
 * Plugin Name: Ontario Build Core
 * Plugin URI:  https://example.com/ontario-build-core
 * Description: Companion core plugin for the Ontario Premier Build theme. Provides customizable Brand & Site Settings, Projects/Services/Testimonials/Team custom post types, a secure Quote & Contact Inquiry engine with WordPress admin storage, and a one-click starter setup.
 * Version:     1.0.0
 * Author:      Ontario Premier Build
 * License:     GPL-2.0-or-later
 * Text Domain: ontario-build-core
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'OB_CORE_VERSION', '1.0.0' );
define( 'OB_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'OB_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once OB_CORE_PATH . 'includes/class-brand-settings.php';
require_once OB_CORE_PATH . 'includes/class-post-types.php';
require_once OB_CORE_PATH . 'includes/class-inquiry-handler.php';
require_once OB_CORE_PATH . 'includes/class-demo-installer.php';

/**
 * Initialize plugin modules.
 */
function ob_core_init() {
	OB_Brand_Settings::instance();
	OB_Post_Types::instance();
	OB_Inquiry_Handler::instance();
	OB_Demo_Installer::instance();
}
add_action( 'plugins_loaded', 'ob_core_init' );

/**
 * Plugin activation: register CPTs, flush rewrite rules, and seed defaults.
 */
function ob_core_activate() {
	OB_Post_Types::instance()->register_post_types();
	OB_Post_Types::instance()->register_taxonomies();
	OB_Brand_Settings::instance()->seed_defaults();
	OB_Demo_Installer::instance()->maybe_install_starter_site();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'ob_core_activate' );

/**
 * Plugin deactivation: clean rewrite rules.
 */
function ob_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'ob_core_deactivate' );
