<?php
/*
	display functions - appends the admin-configured "display after post
	content" value after the post content on single post views.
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
 * Append the configured content after the post content.
 *
 * BUGFIX (pre-2.0.0): the wrapper div's class was 'azc_dapc' here but
 * assets/css/style.css has only ever targeted 'div.azrcrv-dapc' - the two
 * never matched, so that stylesheet's width:100% rule never actually
 * applied to the output. Now uses PLUGIN_HYPHEN ('azrcrv-dapc') for both,
 * so the existing CSS takes effect.
 *
 * BUGFIX (pre-2.0.0): the multisite "network settings" fallback has been
 * removed - it read from get_site_option( 'display_after_post_content' ),
 * a value that could never have been populated by the plugin's own network
 * settings screen, because that screen's save handler was wired to a hook
 * that admin-post.php never fires (see the PRD for details). This dead
 * fallback path is removed rather than "fixed to work for the first time"
 * without a product decision to actually offer network-wide content again.
 */
function display_after_post_content( $content ) {

	if ( is_feed() || is_home() || ! is_single() ) {
		return $content;
	}

	$settings                   = get_settings();
	$display_after_post_content = $settings['display_after_post_content'];

	if ( strlen( $display_after_post_content ) > 0 ) {
		$content .= "<div class='" . esc_attr( PLUGIN_HYPHEN ) . "'>" . $display_after_post_content . '</div>';
	}

	return $content;
}
add_filter( 'the_content', __NAMESPACE__ . '\\display_after_post_content' );
