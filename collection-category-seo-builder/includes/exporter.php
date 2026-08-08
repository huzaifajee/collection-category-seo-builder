<?php
/**
 * Export helpers.
 *
 * Defines the canonical, ordered list of exportable field labels so the
 * PHP engine and the front-end exporter (assets/js/script.js) stay in
 * sync. The actual TXT/CSV/JSON file generation happens client-side
 * (see script.js) since it operates on data already present in the
 * browser - no additional server round-trip is required.
 *
 * @package Collection_Category_SEO_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the ordered map of output keys to human-readable export labels.
 *
 * Keys correspond 1:1 to the keys produced by ccseob_generate_output().
 *
 * @return array<string,string>
 */
function ccseob_get_export_field_labels() {
	return array(
		'seo_title'               => __( 'SEO Title', 'ccseob' ),
		'meta_description'        => __( 'Meta Description', 'ccseob' ),
		'h1'                      => __( 'H1 Heading', 'ccseob' ),
		'h2_headings'             => __( 'Suggested H2 Headings', 'ccseob' ),
		'slug'                    => __( 'SEO URL Slug', 'ccseob' ),
		'intro_paragraph'         => __( 'Intro Paragraph', 'ccseob' ),
		'collection_description'  => __( 'Collection Description', 'ccseob' ),
		'short_description'       => __( 'Short Description', 'ccseob' ),
		'long_description'        => __( 'Long Description', 'ccseob' ),
		'buying_guide_intro'      => __( 'Buying Guide Intro', 'ccseob' ),
		'faqs'                    => __( 'FAQ Suggestions', 'ccseob' ),
		'image_alt_suggestions'   => __( 'Image ALT Suggestions', 'ccseob' ),
		'internal_links'          => __( 'Internal Link Suggestions', 'ccseob' ),
		'related_collections'     => __( 'Related Collections', 'ccseob' ),
		'blog_links'              => __( 'Suggested Blog Links', 'ccseob' ),
		'cta_text'                => __( 'CTA Text', 'ccseob' ),
		'schema_keywords'         => __( 'Schema Keywords', 'ccseob' ),
		'og_title'                => __( 'Open Graph Title', 'ccseob' ),
		'og_description'          => __( 'Open Graph Description', 'ccseob' ),
		'twitter_title'           => __( 'Twitter Title', 'ccseob' ),
		'twitter_description'     => __( 'Twitter Description', 'ccseob' ),
	);
}

/**
 * Returns the export-format file extension map.
 *
 * @return array<string,string>
 */
function ccseob_get_export_mime_map() {
	return array(
		'txt'  => 'text/plain',
		'csv'  => 'text/csv',
		'json' => 'application/json',
	);
}
