<?php
/**
 * Shared helper utilities.
 *
 * @package Collection_Category_SEO_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the list of supported industries.
 *
 * @return array<string,string>
 */
function ccseob_get_industries() {
	return array(
		'fashion'    => __( 'Fashion', 'ccseob' ),
		'electronics'=> __( 'Electronics', 'ccseob' ),
		'beauty'     => __( 'Beauty', 'ccseob' ),
		'furniture'  => __( 'Furniture', 'ccseob' ),
		'pets'       => __( 'Pets', 'ccseob' ),
		'home'       => __( 'Home', 'ccseob' ),
		'sports'     => __( 'Sports', 'ccseob' ),
		'food'       => __( 'Food', 'ccseob' ),
		'jewelry'    => __( 'Jewelry', 'ccseob' ),
		'automotive' => __( 'Automotive', 'ccseob' ),
		'general'    => __( 'General', 'ccseob' ),
	);
}

/**
 * Returns the list of supported tones.
 *
 * @return array<string,string>
 */
function ccseob_get_tones() {
	return array(
		'professional' => __( 'Professional', 'ccseob' ),
		'friendly'     => __( 'Friendly', 'ccseob' ),
		'luxury'       => __( 'Luxury', 'ccseob' ),
		'premium'      => __( 'Premium', 'ccseob' ),
		'minimal'      => __( 'Minimal', 'ccseob' ),
	);
}

/**
 * Returns the list of supported search intents.
 *
 * @return array<string,string>
 */
function ccseob_get_search_intents() {
	return array(
		'commercial'   => __( 'Commercial', 'ccseob' ),
		'informational'=> __( 'Informational', 'ccseob' ),
		'transactional'=> __( 'Transactional', 'ccseob' ),
		'navigational' => __( 'Navigational', 'ccseob' ),
	);
}

/**
 * Returns the list of supported word count presets.
 *
 * @return array<string,string>
 */
function ccseob_get_word_counts() {
	return array(
		'short'  => __( 'Short', 'ccseob' ),
		'medium' => __( 'Medium', 'ccseob' ),
		'long'   => __( 'Long', 'ccseob' ),
	);
}

/**
 * Returns the list of supported export formats.
 *
 * @return array<string,string>
 */
function ccseob_get_export_formats() {
	return array(
		'txt'  => __( 'TXT', 'ccseob' ),
		'csv'  => __( 'CSV', 'ccseob' ),
		'json' => __( 'JSON', 'ccseob' ),
	);
}

/**
 * Slugifies a string for use as a URL slug.
 *
 * @param string $string Raw string.
 * @return string
 */
function ccseob_slugify( $string ) {
	$string = remove_accents( $string );
	$string = strtolower( $string );
	$string = preg_replace( '/[^a-z0-9]+/', '-', $string );
	$string = trim( $string, '-' );
	$string = preg_replace( '/-+/', '-', $string );
	return $string;
}

/**
 * Deterministic pseudo-random picker: given a seed string and an array of
 * choices, always returns the same choice for the same seed. This keeps
 * output varied across different inputs while remaining reproducible,
 * which avoids jarring "flicker" between keystrokes for the same field.
 *
 * @param string $seed    Seed string (e.g. category name + field name).
 * @param array  $choices Array of choices to pick from.
 * @return mixed
 */
function ccseob_pick( $seed, $choices ) {
	if ( empty( $choices ) ) {
		return '';
	}
	$choices = array_values( $choices );
	$hash    = crc32( (string) $seed );
	$index   = $hash % count( $choices );
	return $choices[ $index ];
}

/**
 * Picks N distinct items from an array deterministically based on a seed.
 *
 * @param string $seed    Seed string.
 * @param array  $choices Array of choices.
 * @param int    $count   Number of items to pick.
 * @return array
 */
function ccseob_pick_many( $seed, $choices, $count ) {
	$choices = array_values( $choices );
	$total   = count( $choices );
	if ( 0 === $total ) {
		return array();
	}
	$count  = min( $count, $total );
	$start  = crc32( (string) $seed ) % $total;
	$result = array();
	for ( $i = 0; $i < $count; $i++ ) {
		$result[] = $choices[ ( $start + $i ) % $total ];
	}
	return $result;
}

/**
 * Title-cases a string while respecting multi-word brand names.
 *
 * @param string $string Input string.
 * @return string
 */
function ccseob_title_case( $string ) {
	return ucwords( strtolower( trim( $string ) ) );
}

/**
 * Truncates a string to a maximum character length without cutting words.
 *
 * @param string $string Input string.
 * @param int    $max    Maximum length.
 * @return string
 */
function ccseob_truncate( $string, $max ) {
	if ( function_exists( 'mb_strlen' ) ) {
		if ( mb_strlen( $string ) <= $max ) {
			return $string;
		}
		$truncated = mb_substr( $string, 0, $max );
	} else {
		if ( strlen( $string ) <= $max ) {
			return $string;
		}
		$truncated = substr( $string, 0, $max );
	}
	$last_space = strrpos( $truncated, ' ' );
	if ( false !== $last_space ) {
		$truncated = substr( $truncated, 0, $last_space );
	}
	return rtrim( $truncated, " \t\n\r\0\x0B,.-" );
}

/**
 * Word count of a plain text string.
 *
 * @param string $string Input string.
 * @return int
 */
function ccseob_word_count( $string ) {
	$string = trim( wp_strip_all_tags( $string ) );
	if ( '' === $string ) {
		return 0;
	}
	return count( preg_split( '/\s+/', $string ) );
}

/**
 * Sanitizes a full generator input payload coming from AJAX/REST-like requests.
 *
 * @param array $raw Raw associative array of input fields.
 * @return array Sanitized associative array.
 */
function ccseob_sanitize_input_payload( $raw ) {
	$defaults = array(
		'category_name'    => '',
		'brand'            => '',
		'audience'         => '',
		'country'          => '',
		'language'         => '',
		'primary_keyword'  => '',
		'secondary_keyword'=> '',
		'search_intent'    => 'commercial',
		'industry'         => 'general',
		'tone'             => 'professional',
		'word_count'       => 'medium',
	);

	$raw = is_array( $raw ) ? $raw : array();
	$out = array();

	foreach ( $defaults as $key => $default ) {
		$value = isset( $raw[ $key ] ) ? $raw[ $key ] : $default;
		$value = sanitize_text_field( wp_unslash( $value ) );
		$out[ $key ] = '' !== $value ? $value : $default;
	}

	if ( ! array_key_exists( $out['search_intent'], ccseob_get_search_intents() ) ) {
		$out['search_intent'] = 'commercial';
	}
	if ( ! array_key_exists( $out['industry'], ccseob_get_industries() ) ) {
		$out['industry'] = 'general';
	}
	if ( ! array_key_exists( $out['tone'], ccseob_get_tones() ) ) {
		$out['tone'] = 'professional';
	}
	if ( ! array_key_exists( $out['word_count'], ccseob_get_word_counts() ) ) {
		$out['word_count'] = 'medium';
	}

	return $out;
}
