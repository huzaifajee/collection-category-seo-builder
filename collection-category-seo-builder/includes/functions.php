<?php
/**
 * Miscellaneous glue functions.
 *
 * @package Collection_Category_SEO_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Adds a body class on the front end when the current page renders the
 * shortcode, making it easy for themes to add page-level overrides.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function ccseob_body_class( $classes ) {
	if ( ccseob_current_page_has_shortcode() ) {
		$classes[] = 'has-ccseob-app';
	}
	return $classes;
}
add_filter( 'body_class', 'ccseob_body_class' );

/**
 * Returns plugin metadata (name/version) for display in admin screens.
 *
 * @return array{name:string,version:string}
 */
function ccseob_get_plugin_meta() {
	return array(
		'name'    => __( 'Collection & Category SEO Builder', 'ccseob' ),
		'version' => CCSEOB_VERSION,
	);
}

/**
 * Adds a small "Devzaic Commerce Tools" credit row to the settings screen
 * footer text when the plugin's own admin page is being viewed.
 *
 * @param string $text Existing admin footer text.
 * @return string
 */
function ccseob_admin_footer_text( $text ) {
	$screen = get_current_screen();
	if ( $screen && 'settings_page_ccseob-settings' === $screen->id ) {
		return __( 'Collection & Category SEO Builder - part of Devzaic Commerce Tools.', 'ccseob' );
	}
	return $text;
}
add_filter( 'admin_footer_text', 'ccseob_admin_footer_text' );
