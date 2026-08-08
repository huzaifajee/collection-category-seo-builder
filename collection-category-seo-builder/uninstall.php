<?php
/**
 * Uninstall handler for Collection & Category SEO Builder.
 *
 * Removes all plugin options. This plugin never creates custom database
 * tables, so no table cleanup is required.
 *
 * @package Collection_Category_SEO_Builder
 */

// Exit if not called by WordPress uninstall process.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$ccseob_options = array(
	'ccseob_settings',
);

foreach ( $ccseob_options as $ccseob_option ) {
	delete_option( $ccseob_option );

	// Also remove any site-level (multisite network-activated) copies.
	delete_site_option( $ccseob_option );
}

// Clean up per-site options on multisite installs.
if ( is_multisite() ) {
	$ccseob_sites = get_sites( array( 'fields' => 'ids' ) );

	if ( ! empty( $ccseob_sites ) ) {
		foreach ( $ccseob_sites as $ccseob_site_id ) {
			switch_to_blog( $ccseob_site_id );

			foreach ( $ccseob_options as $ccseob_option ) {
				delete_option( $ccseob_option );
			}

			restore_current_blog();
		}
	}
}
