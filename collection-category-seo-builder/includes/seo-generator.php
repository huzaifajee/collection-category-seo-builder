<?php
/**
 * Rule-based SEO generation engine.
 *
 * Builds every output field from the template bank in includes/templates.php
 * using deterministic, seeded rotation so the same input always produces the
 * same (varied) output, and different inputs avoid repetitive wording.
 * No AI models or external services are used anywhere in this file.
 *
 * @package Collection_Category_SEO_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a template string, replacing {placeholder} tokens with values.
 *
 * @param string $template Template string containing {placeholder} tokens.
 * @param array  $values   Associative array of placeholder => value.
 * @return string
 */
function ccseob_render_template( $template, $values ) {
	$replacements = array();
	foreach ( $values as $key => $value ) {
		$replacements[ '{' . $key . '}' ] = $value;
	}
	$rendered = strtr( $template, $replacements );
	// Collapse any accidental double spaces left by empty optional fields.
	$rendered = preg_replace( '/\s{2,}/', ' ', $rendered );
	return trim( $rendered );
}

/**
 * Builds the placeholder value map from sanitized input.
 *
 * @param array $input Sanitized input payload (see ccseob_sanitize_input_payload).
 * @return array
 */
function ccseob_build_placeholder_values( $input ) {
	$category = ccseob_title_case( $input['category_name'] );
	$brand    = '' !== $input['brand'] ? ccseob_title_case( $input['brand'] ) : __( 'Our Store', 'ccseob' );
	$audience = '' !== $input['audience'] ? strtolower( $input['audience'] ) : __( 'everyday shoppers', 'ccseob' );
	$country  = '' !== $input['country'] ? ccseob_title_case( $input['country'] ) : __( 'the region', 'ccseob' );
	$primary  = '' !== $input['primary_keyword'] ? strtolower( $input['primary_keyword'] ) : strtolower( $category );
	$secondary= '' !== $input['secondary_keyword'] ? strtolower( $input['secondary_keyword'] ) : sprintf( __( '%s essentials', 'ccseob' ), strtolower( $category ) );

	return array(
		'category'          => $category,
		'brand'              => $brand,
		'audience'           => $audience,
		'country'            => $country,
		'primary_keyword'    => $primary,
		'secondary_keyword'  => $secondary,
	);
}

/**
 * Generates the full output payload for a given sanitized input.
 *
 * @param array $input Sanitized input payload.
 * @return array Full set of generated output fields plus an seo_score block.
 */
function ccseob_generate_output( $input ) {
	$bank   = ccseob_get_template_bank();
	$values = ccseob_build_placeholder_values( $input );
	$tone   = $input['tone'];
	$seed   = strtolower( $input['category_name'] . '|' . $tone . '|' . $input['primary_keyword'] );

	if ( empty( $input['category_name'] ) ) {
		return ccseob_empty_output();
	}

	$title_pool = isset( $bank['title_patterns'][ $tone ] ) ? $bank['title_patterns'][ $tone ] : $bank['title_patterns']['professional'];
	$meta_pool  = isset( $bank['meta_patterns'][ $tone ] ) ? $bank['meta_patterns'][ $tone ] : $bank['meta_patterns']['professional'];
	$h1_pool    = isset( $bank['h1_patterns'][ $tone ] ) ? $bank['h1_patterns'][ $tone ] : $bank['h1_patterns']['professional'];
	$h2_pool    = isset( $bank['h2_patterns'][ $tone ] ) ? $bank['h2_patterns'][ $tone ] : $bank['h2_patterns']['professional'];
	$intro_pool = isset( $bank['intro_patterns'][ $tone ] ) ? $bank['intro_patterns'][ $tone ] : $bank['intro_patterns']['professional'];
	$coll_pool  = isset( $bank['collection_description_patterns'][ $tone ] ) ? $bank['collection_description_patterns'][ $tone ] : $bank['collection_description_patterns']['professional'];
	$short_pool = isset( $bank['short_description_patterns'][ $tone ] ) ? $bank['short_description_patterns'][ $tone ] : $bank['short_description_patterns']['professional'];
	$guide_pool = isset( $bank['buying_guide_patterns'][ $tone ] ) ? $bank['buying_guide_patterns'][ $tone ] : $bank['buying_guide_patterns']['professional'];
	$cta_pool   = isset( $bank['cta_patterns'][ $tone ] ) ? $bank['cta_patterns'][ $tone ] : $bank['cta_patterns']['professional'];

	$seo_title = ccseob_render_template( ccseob_pick( $seed . 'title', $title_pool ), $values );
	$meta_desc = ccseob_render_template( ccseob_pick( $seed . 'meta', $meta_pool ), $values );
	$h1        = ccseob_render_template( ccseob_pick( $seed . 'h1', $h1_pool ), $values );
	$slug      = ccseob_slugify( $values['category'] . ( $input['primary_keyword'] ? '-' . $input['primary_keyword'] : '' ) );

	$h2_count = 'long' === $input['word_count'] ? 6 : ( 'short' === $input['word_count'] ? 3 : 4 );
	$h2_raw   = ccseob_pick_many( $seed . 'h2', $h2_pool, $h2_count );
	$h2_list  = array_map(
		function ( $t ) use ( $values ) {
			return ccseob_render_template( $t, $values );
		},
		$h2_raw
	);

	$intro = ccseob_render_template( ccseob_pick( $seed . 'intro', $intro_pool ), $values );

	$coll_desc_sentences = 'long' === $input['word_count'] ? 2 : 1;
	$coll_desc_parts      = ccseob_pick_many( $seed . 'colldesc', $coll_pool, $coll_desc_sentences );
	$collection_desc       = implode(
		' ',
		array_map(
			function ( $t ) use ( $values ) {
				return ccseob_render_template( $t, $values );
			},
			$coll_desc_parts
		)
	);

	$short_desc = ccseob_render_template( ccseob_pick( $seed . 'short', $short_pool ), $values );
	$long_desc  = trim( $intro . ' ' . $collection_desc );
	if ( 'long' === $input['word_count'] ) {
		$long_desc .= ' ' . ccseob_render_template( ccseob_pick( $seed . 'long2', $coll_pool ), $values );
	}

	$buying_guide = ccseob_render_template( ccseob_pick( $seed . 'guide', $guide_pool ), $values );
	$cta          = ccseob_render_template( ccseob_pick( $seed . 'cta', $cta_pool ), $values );

	// FAQs.
	$faq_count = 'short' === $input['word_count'] ? 4 : ( 'long' === $input['word_count'] ? 8 : 6 );
	$q_indices = ccseob_pick_many( $seed . 'faqq', array_keys( $bank['faq_question_patterns'] ), $faq_count );
	$faqs      = array();
	foreach ( $q_indices as $idx ) {
		$faqs[] = array(
			'q' => ccseob_render_template( $bank['faq_question_patterns'][ $idx ], $values ),
			'a' => ccseob_render_template( $bank['faq_answer_patterns'][ $idx ], $values ),
		);
	}

	// ALT text suggestions.
	$alt_count = 6;
	$alt_raw   = ccseob_pick_many( $seed . 'alt', $bank['alt_patterns'], $alt_count );
	$alt_texts = array_map(
		function ( $t ) use ( $values ) {
			return ccseob_render_template( $t, $values );
		},
		$alt_raw
	);

	// Internal link suggestions.
	$link_raw = ccseob_pick_many( $seed . 'links', $bank['internal_link_patterns'], 6 );
	$internal_links = array_map(
		function ( $t ) use ( $values ) {
			return ccseob_render_template( $t, $values );
		},
		$link_raw
	);

	// Related collections.
	$related_raw = ccseob_pick_many( $seed . 'related', $bank['related_collection_patterns'], 4 );
	$related_collections = array_map(
		function ( $t ) use ( $values ) {
			return ccseob_render_template( $t, $values );
		},
		$related_raw
	);

	// Blog links.
	$blog_raw = ccseob_pick_many( $seed . 'blog', $bank['blog_link_patterns'], 3 );
	$blog_links = array_map(
		function ( $t ) use ( $values ) {
			return ccseob_render_template( $t, $values );
		},
		$blog_raw
	);

	// Schema keywords.
	$schema_raw = ccseob_pick_many( $seed . 'schema', $bank['schema_keyword_pool'], 6 );
	$schema_keywords = array_unique(
		array_map(
			function ( $t ) use ( $values ) {
				return ccseob_render_template( $t, $values );
			},
			$schema_raw
		)
	);

	$og_title    = ccseob_render_template( ccseob_pick( $seed . 'ogt', $bank['og_title_patterns'] ), $values );
	$og_desc     = ccseob_render_template( ccseob_pick( $seed . 'ogd', $bank['og_description_patterns'] ), $values );
	$tw_title    = ccseob_render_template( ccseob_pick( $seed . 'twt', $bank['twitter_title_patterns'] ), $values );
	$tw_desc     = ccseob_render_template( ccseob_pick( $seed . 'twd', $bank['twitter_description_patterns'] ), $values );

	$output = array(
		'seo_title'            => $seo_title,
		'meta_description'     => $meta_desc,
		'h1'                   => $h1,
		'h2_headings'          => array_values( $h2_list ),
		'slug'                 => $slug,
		'intro_paragraph'      => $intro,
		'collection_description' => $collection_desc,
		'short_description'    => $short_desc,
		'long_description'     => $long_desc,
		'buying_guide_intro'   => $buying_guide,
		'faqs'                 => $faqs,
		'image_alt_suggestions'=> array_values( $alt_texts ),
		'internal_links'       => array_values( $internal_links ),
		'related_collections'  => array_values( $related_collections ),
		'blog_links'           => array_values( $blog_links ),
		'cta_text'             => $cta,
		'schema_keywords'      => array_values( $schema_keywords ),
		'og_title'             => $og_title,
		'og_description'       => $og_desc,
		'twitter_title'        => $tw_title,
		'twitter_description'  => $tw_desc,
	);

	$output['seo_score'] = ccseob_calculate_seo_score( $output, $input );

	return $output;
}

/**
 * Returns an empty output skeleton (used when no category name is provided).
 *
 * @return array
 */
function ccseob_empty_output() {
	return array(
		'seo_title'               => '',
		'meta_description'        => '',
		'h1'                      => '',
		'h2_headings'             => array(),
		'slug'                    => '',
		'intro_paragraph'         => '',
		'collection_description'  => '',
		'short_description'       => '',
		'long_description'        => '',
		'buying_guide_intro'      => '',
		'faqs'                    => array(),
		'image_alt_suggestions'   => array(),
		'internal_links'          => array(),
		'related_collections'     => array(),
		'blog_links'              => array(),
		'cta_text'                => '',
		'schema_keywords'         => array(),
		'og_title'                => '',
		'og_description'          => '',
		'twitter_title'           => '',
		'twitter_description'     => '',
		'seo_score'               => array(
			'overall'         => 0,
			'checks'          => array(),
			'recommendations' => array( __( 'Enter a category name to generate SEO content.', 'ccseob' ) ),
		),
	);
}

/**
 * Calculates a live SEO score with per-check pass/fail and recommendations.
 *
 * @param array $output Generated output fields.
 * @param array $input  Sanitized input payload.
 * @return array
 */
function ccseob_calculate_seo_score( $output, $input ) {
	$checks          = array();
	$recommendations = array();
	$points          = 0;
	$max_points      = 0;

	// Title length (ideal 30-60 chars).
	$title_len = function_exists( 'mb_strlen' ) ? mb_strlen( $output['seo_title'] ) : strlen( $output['seo_title'] );
	$max_points += 10;
	if ( $title_len >= 30 && $title_len <= 60 ) {
		$checks['title_length'] = array( 'label' => __( 'Title Length', 'ccseob' ), 'pass' => true, 'detail' => sprintf( '%d ' . __( 'characters', 'ccseob' ), $title_len ) );
		$points += 10;
	} else {
		$checks['title_length'] = array( 'label' => __( 'Title Length', 'ccseob' ), 'pass' => false, 'detail' => sprintf( '%d ' . __( 'characters', 'ccseob' ), $title_len ) );
		$recommendations[] = __( 'Keep the SEO title between 30-60 characters.', 'ccseob' );
	}

	// Meta length (ideal 120-160 chars).
	$meta_len = function_exists( 'mb_strlen' ) ? mb_strlen( $output['meta_description'] ) : strlen( $output['meta_description'] );
	$max_points += 10;
	if ( $meta_len >= 120 && $meta_len <= 160 ) {
		$checks['meta_length'] = array( 'label' => __( 'Meta Length', 'ccseob' ), 'pass' => true, 'detail' => sprintf( '%d ' . __( 'characters', 'ccseob' ), $meta_len ) );
		$points += 10;
	} else {
		$checks['meta_length'] = array( 'label' => __( 'Meta Length', 'ccseob' ), 'pass' => false, 'detail' => sprintf( '%d ' . __( 'characters', 'ccseob' ), $meta_len ) );
		$recommendations[] = __( 'Aim for a meta description between 120-160 characters.', 'ccseob' );
	}

	// Keyword usage in title.
	$max_points += 15;
	$kw = strtolower( $input['primary_keyword'] ? $input['primary_keyword'] : $input['category_name'] );
	$kw_in_title = '' !== $kw && false !== stripos( $output['seo_title'], $kw );
	$checks['keyword_usage'] = array( 'label' => __( 'Keyword Usage', 'ccseob' ), 'pass' => $kw_in_title, 'detail' => $kw_in_title ? __( 'Primary keyword found in title', 'ccseob' ) : __( 'Primary keyword missing from title', 'ccseob' ) );
	if ( $kw_in_title ) {
		$points += 15;
	} else {
		$recommendations[] = __( 'Include your primary keyword in the SEO title.', 'ccseob' );
	}

	// Slug quality.
	$max_points += 10;
	$slug_ok = ! empty( $output['slug'] ) && preg_match( '/^[a-z0-9]+(-[a-z0-9]+)*$/', $output['slug'] ) && strlen( $output['slug'] ) <= 75;
	$checks['slug_quality'] = array( 'label' => __( 'Slug Quality', 'ccseob' ), 'pass' => (bool) $slug_ok, 'detail' => $output['slug'] );
	if ( $slug_ok ) {
		$points += 10;
	} else {
		$recommendations[] = __( 'Use a short, lowercase, hyphen-separated slug.', 'ccseob' );
	}

	// Heading structure (at least 3 H2s, single H1).
	$max_points += 10;
	$heading_ok = ! empty( $output['h1'] ) && count( $output['h2_headings'] ) >= 3;
	$checks['heading_structure'] = array( 'label' => __( 'Heading Structure', 'ccseob' ), 'pass' => $heading_ok, 'detail' => sprintf( '1 H1, %d H2s', count( $output['h2_headings'] ) ) );
	if ( $heading_ok ) {
		$points += 10;
	} else {
		$recommendations[] = __( 'Use one H1 and at least three H2 subheadings.', 'ccseob' );
	}

	// Readability (average sentence length in long description).
	$max_points += 15;
	$word_total = ccseob_word_count( $output['long_description'] );
	$sentence_count = max( 1, preg_match_all( '/[.!?]+/', $output['long_description'], $m ) );
	$avg_sentence_len = $word_total / $sentence_count;
	$readable = $avg_sentence_len > 0 && $avg_sentence_len <= 24;
	$checks['readability'] = array( 'label' => __( 'Readability', 'ccseob' ), 'pass' => $readable, 'detail' => sprintf( __( '%s words/sentence avg', 'ccseob' ), round( $avg_sentence_len, 1 ) ) );
	if ( $readable ) {
		$points += 15;
	} else {
		$recommendations[] = __( 'Break long sentences up for easier reading.', 'ccseob' );
	}

	// Content length (long description word count).
	$max_points += 15;
	$content_ok = $word_total >= 40;
	$checks['content_length'] = array( 'label' => __( 'Content Length', 'ccseob' ), 'pass' => $content_ok, 'detail' => sprintf( '%d ' . __( 'words', 'ccseob' ), $word_total ) );
	if ( $content_ok ) {
		$points += 15;
	} else {
		$recommendations[] = __( 'Expand the collection description to at least 40 words.', 'ccseob' );
	}

	// Keyword placement (in H1 or intro).
	$max_points += 10;
	$kw_placed = '' !== $kw && ( false !== stripos( $output['h1'], $kw ) || false !== stripos( $output['intro_paragraph'], $kw ) );
	$checks['keyword_placement'] = array( 'label' => __( 'Keyword Placement', 'ccseob' ), 'pass' => $kw_placed, 'detail' => $kw_placed ? __( 'Keyword found in H1 or intro', 'ccseob' ) : __( 'Keyword not found in H1 or intro', 'ccseob' ) );
	if ( $kw_placed ) {
		$points += 10;
	} else {
		$recommendations[] = __( 'Mention your primary keyword in the H1 or intro paragraph.', 'ccseob' );
	}

	// Duplicate detection (title vs H1 shouldn't be identical).
	$max_points += 5;
	$not_duplicate = strtolower( $output['seo_title'] ) !== strtolower( $output['h1'] );
	$checks['duplicate_detection'] = array( 'label' => __( 'Duplicate Detection', 'ccseob' ), 'pass' => $not_duplicate, 'detail' => $not_duplicate ? __( 'No duplicate content detected', 'ccseob' ) : __( 'Title and H1 are identical', 'ccseob' ) );
	if ( $not_duplicate ) {
		$points += 5;
	} else {
		$recommendations[] = __( 'Vary the SEO title and H1 so they are not identical.', 'ccseob' );
	}

	$overall = $max_points > 0 ? (int) round( ( $points / $max_points ) * 100 ) : 0;

	return array(
		'overall'         => $overall,
		'checks'          => $checks,
		'recommendations' => $recommendations,
	);
}

/**
 * AJAX handler: generates SEO output for the current input state.
 * Registered for both logged-in and public users since this is a
 * front-end embeddable tool.
 */
function ccseob_ajax_generate() {
	check_ajax_referer( 'ccseob_nonce', 'nonce' );

	$raw_input = isset( $_POST['fields'] ) ? wp_unslash( $_POST['fields'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitization.MissingUnslash
	if ( ! is_array( $raw_input ) ) {
		$raw_input = array();
	}

	$input  = ccseob_sanitize_input_payload( $raw_input );
	$output = ccseob_generate_output( $input );

	wp_send_json_success( $output );
}
add_action( 'wp_ajax_ccseob_generate', 'ccseob_ajax_generate' );
add_action( 'wp_ajax_nopriv_ccseob_generate', 'ccseob_ajax_generate' );
