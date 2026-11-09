<?php
/**
 * Email logging box.
 *
 * @package Welcome_Email_Editor
 */

defined( 'ABSPATH' ) || die( "Can't access directly" );
?>

<div class="heatbox">
	<h2><?php esc_html_e( 'Email Logging', 'welcome-email-editor' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th scope="row">
				<label for="weed_settings--enable_email_logging"><?php esc_html_e( 'Enable Email Logging', 'welcome-email-editor' ); ?></label>
				<p class="description"><?php esc_html_e( 'Keep a record of every email your site sends, with its status.', 'welcome-email-editor' ); ?></p>
			</th>
			<td>
				<label class="toggle-switch">
					<input type="checkbox" name="weed_settings[enable_email_logging]" id="weed_settings--enable_email_logging" value="1" <?php checked( ! empty( $weed_values['enable_email_logging'] ) ); ?>>
					<span class="switch-track"><span class="switch-thumb"></span></span>
				</label>
				<?php if ( ! empty( $weed_values['enable_email_logging'] ) ) : ?>
					<p>
						<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=weed_email_logs' ) ); ?>" class="button"><?php esc_html_e( 'View Email Logs', 'welcome-email-editor' ); ?></a>
					</p>
				<?php endif; ?>
			</td>
		</tr>
	</table>
</div>
