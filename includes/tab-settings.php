<?php
/*
	settings tab - lets the admin define the content, including HTML and
	shortcodes, that is displayed after the post content on single post
	views.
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

$settings = get_settings();
?>

<p><?php esc_html_e( 'Enter the content, including HTML and shortcodes, to be displayed after the post content on single posts. Changes apply immediately after saving.', 'azrcrv-dapc' ); ?></p>

<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

	<input type="hidden" name="action" value="<?php echo esc_attr( PLUGIN_UNDERSCORE ); ?>_save_settings" />
	<?php wp_nonce_field( PLUGIN_HYPHEN . '-save-settings', PLUGIN_HYPHEN . '-nonce' ); ?>

	<table class="form-table azrcrv-dapc-settings" role="presentation">
		<tbody>
			<tr>
				<th scope="row"><?php esc_html_e( 'Display After Post Content', 'azrcrv-dapc' ); ?></th>
				<td>
					<textarea name="display_after_post_content" rows="15" cols="50" id="display_after_post_content" class="large-text code"><?php echo esc_textarea( $settings['display_after_post_content'] ); ?></textarea>
					<p class="description"><?php esc_html_e( 'The use of shortcodes (including those from other azurecurve plugins and Contact Form 7) is supported. Leave blank to display nothing after the post content.', 'azrcrv-dapc' ); ?></p>
				</td>
			</tr>
		</tbody>
	</table>

	<?php submit_button( __( 'Save Settings', 'azrcrv-dapc' ) ); ?>
</form>
