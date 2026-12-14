<?php
/**
 * Plugin Name:       FAQ4u
 * Plugin URI:        https://degradationindex.org
 * Description:       Lightweight, Gutenberg-free categorized FAQ accordion plugin for ClassicPress with instant search, deep-linking, and automatic FAQPage JSON-LD schema.
 * Version:           1.0.0
 * Requires CP:       2.0
 * Requires PHP:      8.0
 * Author:            Degradation Index
 * License:           GPL-2.0-or-later
 * Text Domain:       faq4u
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FAQ4U_VERSION', '1.0.0' );
define( 'FAQ4U_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FAQ4U_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once FAQ4U_PLUGIN_DIR . 'includes/post-types.php';
require_once FAQ4U_PLUGIN_DIR . 'includes/seed-data.php';
require_once FAQ4U_PLUGIN_DIR . 'includes/render-faq.php';

/**
 * Plugin Activation: Register CPT/Taxonomy, flush rewrite rules, and seed starter FAQs.
 */
function faq4u_activate_plugin(): void {
	faq4u_register_post_types();
	faq4u_seed_initial_content();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'faq4u_activate_plugin' );

/**
 * Plugin Deactivation: Clean up rewrite rules.
 */
function faq4u_deactivate_plugin(): void {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'faq4u_deactivate_plugin' );

/**
 * Register frontend CSS and vanilla JS (loaded only when shortcode renders).
 */
function faq4u_register_assets(): void {
	wp_register_style(
		'faq4u-styles',
		FAQ4U_PLUGIN_URL . 'assets/css/faq4u.css',
		array(),
		FAQ4U_VERSION
	);

	wp_register_script(
		'faq4u-scripts',
		FAQ4U_PLUGIN_URL . 'assets/js/faq4u.js',
		array(),
		FAQ4U_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'faq4u_register_assets' );