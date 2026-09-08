<?php
/*
	settings functions - the "display after post content" value is stored
	as a single option, shaped as:

	array(
		'display_after_post_content' => '<p>Some HTML/shortcodes...</p>',
	)

	Kept as the same option name/key used by the pre-2.0.0 plugin
	(SETTINGS_OPTION_NAME = 'azrcrv-dapc', key 'display_after_post_content')
	so upgrading keeps an existing value with no migration step.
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
 * Render the admin page (Settings/Instructions/Other Plugins, in tabs).
 */
function display_admin_page() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have sufficient permissions to access this page.', 'azrcrv-dapc' ) );
	}

	echo '<div class="wrap ' . esc_attr( PLUGIN_HYPHEN ) . '-wrap">';
	echo '<h1>';
		echo '<a href="' . esc_url_raw( DEVELOPER_RAW_LINK ) . esc_attr( PLUGIN_SHORT_SLUG ) . '/"><img src="' . esc_url_raw( plugins_url( '../assets/images/logo.svg', __FILE__ ) ) . '" style="padding-right: 6px; height: 20px; width: 20px;" alt="' . esc_attr( DEVELOPER_NAME ) . '" /></a>';
		echo esc_html( get_admin_page_title() );
	echo '</h1>';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only status flag, not a state-changing action.
	if ( isset( $_GET[ PLUGIN_HYPHEN . '-message' ] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$message_key = sanitize_key( wp_unslash( $_GET[ PLUGIN_HYPHEN . '-message' ] ) );
		render_admin_notice( $message_key );
	}

	require_once __DIR__ . '/tabs-output.php';

	echo '</div>';
}

/**
 * Show a dismissible admin notice for a given message key, set via a
 * redirect query arg after a save action.
 */
function render_admin_notice( $message_key ) {

	$messages = array(
		'settings-saved' => array( 'success', __( 'Settings saved.', 'azrcrv-dapc' ) ),
		'invalid-nonce'  => array( 'error', __( 'Security check failed - please try again.', 'azrcrv-dapc' ) ),
	);

	if ( ! isset( $messages[ $message_key ] ) ) {
		return;
	}

	list( $type, $text ) = $messages[ $message_key ];
	$css_class            = 'success' === $type ? 'notice-success' : 'notice-error';

	echo '<div class="notice ' . esc_attr( $css_class ) . ' is-dismissible"><p>' . esc_html( $text ) . '</p></div>';
}

/**
 * Build a redirect URL back to the admin page with a status message.
 *
 * BUGFIX (pre-2.0.0): the old save handler used wp_redirect(); this uses
 * wp_safe_redirect(), as recommended for redirects built from admin-side
 * data.
 */
function redirect_with_message( $message_key, $extra_args = array() ) {
	$args = array_merge(
		array(
			'page'                      => PLUGIN_HYPHEN,
			PLUGIN_HYPHEN . '-message' => $message_key,
		),
		$extra_args
	);
	wp_safe_redirect( add_query_arg( $args, admin_url( 'admin.php' ) ) );
	exit;
}

/**
 * The plugin's built-in default values - unchanged from the pre-2.0.0
 * plugin, so upgrading keeps the same (blank) default.
 */
function get_builtin_settings() {
	return array(
		'display_after_post_content' => '',
	);
}

/**
 * Get the saved settings, merged over the built-in defaults so the key is
 * always present even for a fresh install.
 *
 * BUGFIX (pre-2.0.0): the old plugin's save handlers called get_option()/
 * get_site_option() directly (bypassing its own azrcrv_dapc_get_option()
 * defaults wrapper) and then indexed straight into the result. On a site
 * where the option had never been created, get_option() returns false, and
 * $options['display_after_post_content'] = ... on false raised a PHP
 * warning. Every read now goes through this single function, which always
 * returns a well-formed array via wp_parse_args().
 */
function get_settings() {
	$stored = get_option( SETTINGS_OPTION_NAME, array() );

	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	return wp_parse_args( $stored, get_builtin_settings() );
}

/**
 * Persist the settings.
 */
function save_settings( $settings ) {
	update_option( SETTINGS_OPTION_NAME, $settings );
}

/**
 * The allow-list of HTML tags/attributes permitted in the "display after
 * post content" field, used to sanitize the value on save. Unchanged from
 * the pre-2.0.0 plugin, so no migration is needed for existing saved
 * values.
 */
function get_allowed_tags() {

	$allowed_tags = wp_kses_allowed_html();

	$allowed_tags['table']['class'] = 1;
	$allowed_tags['table']['style'] = 1;
	$allowed_tags['tr']['class']    = 1;
	$allowed_tags['tr']['style']    = 1;
	$allowed_tags['th']['class']    = 1;
	$allowed_tags['th']['style']    = 1;
	$allowed_tags['td']['class']    = 1;
	$allowed_tags['td']['style']    = 1;
	$allowed_tags['p']['class']     = 1;
	$allowed_tags['p']['style']     = 1;
	$allowed_tags['ul']['class']    = 1;
	$allowed_tags['ul']['style']    = 1;
	$allowed_tags['ol']['class']    = 1;
	$allowed_tags['ol']['style']    = 1;
	$allowed_tags['li']['class']    = 1;
	$allowed_tags['li']['style']    = 1;

	return $allowed_tags;
}

/**
 * Build a sanitized settings array from a submitted settings form ($_POST).
 * wp_kses()'d against get_allowed_tags(), exactly as the pre-2.0.0 plugin
 * did, so the field continues to support shortcodes and the existing HTML
 * allow-list.
 */
function sanitize_settings_from_post( $post_data ) {

	$display_after_post_content = '';
	if ( isset( $post_data['display_after_post_content'] ) ) {
		$display_after_post_content = wp_kses( $post_data['display_after_post_content'], get_allowed_tags() );
	}

	return array(
		'display_after_post_content' => $display_after_post_content,
	);
}

/**
 * Handle the "Save Settings" form on the Settings tab.
 */
function handle_save_settings() {

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permissions to perform this action.', 'azrcrv-dapc' ) );
	}

	if ( ! isset( $_POST[ PLUGIN_HYPHEN . '-nonce' ] ) || ! check_admin_referer( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ) ) {
		redirect_with_message( 'invalid-nonce' );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce already verified above.
	$settings = sanitize_settings_from_post( wp_unslash( $_POST ) );

	save_settings( $settings );

	redirect_with_message( 'settings-saved' );
}
add_action( 'admin_post_' . PLUGIN_UNDERSCORE . '_save_settings', __NAMESPACE__ . '\\handle_save_settings' );
