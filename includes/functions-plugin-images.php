<?php
/*
	plugin images functions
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
 * Custom plugin image path.
 *
 * BUGFIX (pre-2.0.0): this used the bare constant `PLUGIN_FILE`, which was
 * never defined anywhere in the plugin, causing a fatal
 * "Undefined constant" error on PHP 8+ whenever Update Manager requested
 * this plugin's icon/banner path. `PLUGIN_FILE` is now defined in the main
 * plugin file (as `__FILE__`) and this callback is also scoped to only
 * apply to this plugin's own slug, matching the rest of the azurecurve
 * plugin family.
 */
function custom_image_path( $path ) {
	if ( strpos( $path, PLUGIN_SLUG ) !== false ) {
		$path = plugin_dir_path( PLUGIN_FILE ) . 'assets/images';
	}
	return $path;
}

/**
 * Custom plugin image url.
 *
 * BUGFIX (pre-2.0.0): see custom_image_path() above - same undefined
 * constant issue existed here.
 */
function custom_image_url( $url ) {
	if ( strpos( $url, PLUGIN_SLUG ) !== false ) {
		$url = plugin_dir_url( PLUGIN_FILE ) . 'assets/images';
	}
	return $url;
}
