<?php
/**
 * Admin settings page.
 *
 * @package Collection_Category_SEO_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sets the default option values on plugin activation.
 */
function ccseob_set_default_options() {
	if ( false === get_option( 'ccseob_settings' ) ) {
		add_option( 'ccseob_settings', ccseob_get_default_settings() );
	}
}

/**
 * Returns the plugin's default settings.
 *
 * @return array
 */
function ccseob_get_default_settings() {
	return array(
		'default_country'         => '',
		'default_language'        => 'English',
		'default_tone'             => 'professional',
		'enable_faq_generator'     => 1,
		'enable_alt_generator'     => 1,
		'enable_internal_linking'  => 1,
		'enable_random_templates'  => 1,
		'default_export_format'    => 'txt',
	);
}

/**
 * Returns the current plugin settings, merged with defaults.
 *
 * @return array
 */
function ccseob_get_settings() {
	$saved = get_option( 'ccseob_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, ccseob_get_default_settings() );
}

add_action( 'admin_menu', 'ccseob_register_settings_page' );
/**
 * Registers the plugin's settings page under Settings.
 */
function ccseob_register_settings_page() {
	add_options_page(
		__( 'Collection & Category SEO Builder', 'ccseob' ),
		__( 'SEO Builder', 'ccseob' ),
		'manage_options',
		'ccseob-settings',
		'ccseob_render_settings_page'
	);
}

add_action( 'admin_init', 'ccseob_register_settings' );
/**
 * Registers the settings group, section and sanitize callback.
 */
function ccseob_register_settings() {
	register_setting(
		'ccseob_settings_group',
		'ccseob_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'ccseob_sanitize_settings',
			'default'           => ccseob_get_default_settings(),
		)
	);

	add_settings_section(
		'ccseob_main_section',
		__( 'General Settings', 'ccseob' ),
		'__return_false',
		'ccseob-settings'
	);
}

/**
 * Sanitizes settings form submissions.
 *
 * @param array $input Raw settings input.
 * @return array Sanitized settings.
 */
function ccseob_sanitize_settings( $input ) {
	$defaults  = ccseob_get_default_settings();
	$input     = is_array( $input ) ? $input : array();
	$sanitized = array();

	$sanitized['default_country']  = isset( $input['default_country'] ) ? sanitize_text_field( $input['default_country'] ) : $defaults['default_country'];
	$sanitized['default_language'] = isset( $input['default_language'] ) ? sanitize_text_field( $input['default_language'] ) : $defaults['default_language'];

	$tones = array_keys( ccseob_get_tones() );
	$sanitized['default_tone'] = ( isset( $input['default_tone'] ) && in_array( $input['default_tone'], $tones, true ) )
		? $input['default_tone']
		: $defaults['default_tone'];

	$sanitized['enable_faq_generator']    = empty( $input['enable_faq_generator'] ) ? 0 : 1;
	$sanitized['enable_alt_generator']    = empty( $input['enable_alt_generator'] ) ? 0 : 1;
	$sanitized['enable_internal_linking'] = empty( $input['enable_internal_linking'] ) ? 0 : 1;
	$sanitized['enable_random_templates'] = empty( $input['enable_random_templates'] ) ? 0 : 1;

	$formats = array_keys( ccseob_get_export_formats() );
	$sanitized['default_export_format'] = ( isset( $input['default_export_format'] ) && in_array( $input['default_export_format'], $formats, true ) )
		? $input['default_export_format']
		: $defaults['default_export_format'];

	return $sanitized;
}

/**
 * Renders the settings page markup.
 */
function ccseob_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings = ccseob_get_settings();
	?>
	<div class="wrap ccseob-admin-wrap">
		<h1 style="display:flex;align-items:center;gap:10px;">
			<img src="<?php echo esc_url( CCSEOB_PLUGIN_URL . 'assets/icons/devzaic-mark.svg' ); ?>" alt="" width="28" height="28" />
			<?php esc_html_e( 'Collection & Category SEO Builder', 'ccseob' ); ?>
		</h1>
		<p><?php esc_html_e( 'Configure the defaults used by the [category_seo_builder] shortcode.', 'ccseob' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'ccseob_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row">
							<label for="ccseob_default_country"><?php esc_html_e( 'Default Country', 'ccseob' ); ?></label>
						</th>
						<td>
							<input type="text" id="ccseob_default_country" name="ccseob_settings[default_country]" value="<?php echo esc_attr( $settings['default_country'] ); ?>" class="regular-text" />
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="ccseob_default_language"><?php esc_html_e( 'Default Language', 'ccseob' ); ?></label>
						</th>
						<td>
							<input type="text" id="ccseob_default_language" name="ccseob_settings[default_language]" value="<?php echo esc_attr( $settings['default_language'] ); ?>" class="regular-text" />
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="ccseob_default_tone"><?php esc_html_e( 'Default Tone', 'ccseob' ); ?></label>
						</th>
						<td>
							<select id="ccseob_default_tone" name="ccseob_settings[default_tone]">
								<?php foreach ( ccseob_get_tones() as $key => $label ) : ?>
									<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $settings['default_tone'], $key ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Enable FAQ Generator', 'ccseob' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="ccseob_settings[enable_faq_generator]" value="1" <?php checked( $settings['enable_faq_generator'], 1 ); ?> />
								<?php esc_html_e( 'Show the FAQ Generator tab on the front-end tool.', 'ccseob' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Enable ALT Generator', 'ccseob' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="ccseob_settings[enable_alt_generator]" value="1" <?php checked( $settings['enable_alt_generator'], 1 ); ?> />
								<?php esc_html_e( 'Show the ALT Generator tab on the front-end tool.', 'ccseob' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Enable Internal Linking', 'ccseob' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="ccseob_settings[enable_internal_linking]" value="1" <?php checked( $settings['enable_internal_linking'], 1 ); ?> />
								<?php esc_html_e( 'Show the Internal Links tab on the front-end tool.', 'ccseob' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Enable Random Templates', 'ccseob' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="ccseob_settings[enable_random_templates]" value="1" <?php checked( $settings['enable_random_templates'], 1 ); ?> />
								<?php esc_html_e( 'Rotate sentence structures to avoid repetitive wording.', 'ccseob' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row">
							<label for="ccseob_default_export_format"><?php esc_html_e( 'Default Export Format', 'ccseob' ); ?></label>
						</th>
						<td>
							<select id="ccseob_default_export_format" name="ccseob_settings[default_export_format]">
								<?php foreach ( ccseob_get_export_formats() as $key => $label ) : ?>
									<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $settings['default_export_format'], $key ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
				</tbody>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
