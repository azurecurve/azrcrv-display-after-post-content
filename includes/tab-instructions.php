<?php
/*
	instructions tab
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
?>

<h2><?php esc_html_e( 'Instructions', 'azrcrv-dapc' ); ?></h2>

<p><?php esc_html_e( 'This plugin appends admin-defined content, including HTML and shortcodes, after the post content on single post views.', 'azrcrv-dapc' ); ?></p>

<ol>
	<li><?php esc_html_e( 'Open the Settings tab and enter the content you want displayed after the post content.', 'azrcrv-dapc' ); ?></li>
	<li><?php esc_html_e( 'Shortcodes are supported, including those from other azurecurve plugins and Contact Form 7.', 'azrcrv-dapc' ); ?></li>
	<li><?php esc_html_e( 'Save the settings and view a single post on the front end to confirm the content appears as expected.', 'azrcrv-dapc' ); ?></li>
	<li><?php esc_html_e( 'Leave the field blank to display nothing after the post content.', 'azrcrv-dapc' ); ?></li>
</ol>

<h3><?php esc_html_e( 'Where does this content appear?', 'azrcrv-dapc' ); ?></h3>
<p>
	<?php esc_html_e( 'The configured content is only ever added on single post views - never on feeds, the front page, or archive/listing pages.', 'azrcrv-dapc' ); ?>
</p>

<h3><?php esc_html_e( 'Multisite networks', 'azrcrv-dapc' ); ?></h3>
<p>
	<?php esc_html_e( 'Each site on a multisite network manages its own content on this Settings tab. An earlier version of this plugin also offered a network-wide fallback value set from Network Admin, but that setting could never actually be saved due to a bug, so it has been removed rather than kept in a non-working state.', 'azrcrv-dapc' ); ?>
</p>
