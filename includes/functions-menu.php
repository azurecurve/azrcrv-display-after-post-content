<?php
/*
	menu functions - admin menu registration and page rendering. The
	admin-post save handler for the Settings tab lives in
	functions-settings.php, alongside the functions it calls.

	This plugin is deliberately reachable only via the shared azurecurve
	cross-plugin menu (registered in azurecurve-menu-display.php), not its
	own top-level ClassicPress admin menu page - matching the pre-2.0.0
	plugin's navigation.
*/

/**
 * Declare the Namespace.
 */
namespace azurecurve\DisplayAfterPostContent;

/**
 * Prevent direct access.
 */
if ( ! defined( 'ABSPATH' ) ) {
	die();
}

/**
 * Add settings link on the Plugins list page.
 *
 * BUGFIX (pre-2.0.0): this was registered on the generic 'plugin_action_links'
 * filter (fires once per row for every installed plugin) instead of the
 * plugin-specific 'plugin_action_links_{$plugin_basename}' filter. It's now
 * registered on the scoped filter in setup.php, so this callback only ever
 * runs for this plugin's own row and the manual $file === $this_plugin
 * comparison it used to need is no longer necessary.
 */
function add_plugin_action_link( $links, $file ) {

	$this_plugin = PLUGIN_SLUG . '/' . PLUGIN_SLUG . '.php';

	if ( $file === $this_plugin ) {
		$settings_link = '<a href="' . esc_url( admin_url( 'admin.php?page=' . PLUGIN_HYPHEN ) ) . '"><img src="' . esc_url( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-top: 2px; margin-right: -5px; height: 16px; width: 16px;" alt="azurecurve" />' . esc_html__( 'Settings', 'azrcrv-dapc' ) . '</a>';
		array_unshift( $links, $settings_link );
	}

	return $links;
}

/**
 * Add this plugin's entry under the shared azurecurve cross-plugin menu.
 */
function create_admin_menu() {

	add_submenu_page(
		'azrcrv-plugin-menu',
		esc_html__( 'Display After Post Content Settings', 'azrcrv-dapc' ),
		esc_html__( 'Display After Post Content', 'azrcrv-dapc' ),
		'manage_options',
		PLUGIN_HYPHEN,
		__NAMESPACE__ . '\\display_admin_page'
	);
}
