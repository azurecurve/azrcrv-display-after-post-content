<?php
/*
	language functions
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
 * Load translations.
 */
function load_languages() {
	load_plugin_textdomain( PLUGIN_HYPHEN, false, dirname( plugin_basename( PLUGIN_FILE ) ) . '/assets/languages/' );
}
