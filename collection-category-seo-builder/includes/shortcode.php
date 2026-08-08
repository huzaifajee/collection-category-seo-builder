<?php
/**
 * [category_seo_builder] shortcode.
 *
 * @package Collection_Category_SEO_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_shortcode( 'category_seo_builder', 'ccseob_render_shortcode' );

/**
 * Determines whether the current post/page contains the shortcode, so
 * assets are only enqueued where actually needed.
 *
 * @return bool
 */
function ccseob_current_page_has_shortcode() {
	global $post;

	if ( is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'category_seo_builder' ) ) {
		return true;
	}

	// Widgets/theme builders may render the shortcode outside $post->post_content.
	return (bool) apply_filters( 'ccseob_force_load_assets', false );
}

/**
 * Renders the [category_seo_builder] shortcode output.
 *
 * @param array $atts Shortcode attributes (unused - no configuration required).
 * @return string
 */
function ccseob_render_shortcode( $atts ) {
	unset( $atts );

	ccseob_enqueue_shortcode_assets();

	$settings = ccseob_get_settings();

	ob_start();
	?>
	<div class="ccseob-app" id="ccseob-app" data-ccseob-app>

		<!-- Hero -->
		<section class="ccseob-hero">
			<div class="ccseob-hero__inner">
				<span class="ccseob-badge"><?php esc_html_e( 'SMART SEO CONTENT GENERATOR', 'ccseob' ); ?></span>
				<h1 class="ccseob-hero__title"><?php esc_html_e( 'Collection & Category SEO Builder', 'ccseob' ); ?></h1>
				<p class="ccseob-hero__desc">
					<?php esc_html_e( 'Generate SEO titles, meta descriptions, category content, headings, FAQs, image ALT tags and internal linking suggestions for Shopify and WooCommerce using intelligent rule-based templates.', 'ccseob' ); ?>
				</p>
				<button type="button" class="ccseob-mode-toggle" data-ccseob-mode-toggle aria-label="<?php esc_attr_e( 'Toggle dark mode', 'ccseob' ); ?>">
					<span class="ccseob-mode-toggle__icon" aria-hidden="true"></span>
					<span class="ccseob-mode-toggle__label" data-ccseob-mode-label><?php esc_html_e( 'Dark Mode', 'ccseob' ); ?></span>
				</button>
			</div>
		</section>

		<!-- Tool Navigation -->
		<nav class="ccseob-tabs" data-ccseob-tabs role="tablist" aria-label="<?php esc_attr_e( 'SEO Builder Tools', 'ccseob' ); ?>">
			<button type="button" class="ccseob-tab is-active" data-ccseob-tab="builder" role="tab" aria-selected="true"><?php esc_html_e( 'SEO Builder', 'ccseob' ); ?></button>
			<button type="button" class="ccseob-tab" data-ccseob-tab="meta" role="tab" aria-selected="false"><?php esc_html_e( 'Meta Generator', 'ccseob' ); ?></button>
			<?php if ( $settings['enable_faq_generator'] ) : ?>
				<button type="button" class="ccseob-tab" data-ccseob-tab="faq" role="tab" aria-selected="false"><?php esc_html_e( 'FAQ Generator', 'ccseob' ); ?></button>
			<?php endif; ?>
			<?php if ( $settings['enable_alt_generator'] ) : ?>
				<button type="button" class="ccseob-tab" data-ccseob-tab="alt" role="tab" aria-selected="false"><?php esc_html_e( 'ALT Generator', 'ccseob' ); ?></button>
			<?php endif; ?>
			<?php if ( $settings['enable_internal_linking'] ) : ?>
				<button type="button" class="ccseob-tab" data-ccseob-tab="links" role="tab" aria-selected="false"><?php esc_html_e( 'Internal Links', 'ccseob' ); ?></button>
			<?php endif; ?>
			<button type="button" class="ccseob-tab" data-ccseob-tab="export" role="tab" aria-selected="false"><?php esc_html_e( 'Export', 'ccseob' ); ?></button>
		</nav>

		<div class="ccseob-layout">

			<!-- Input Panel -->
			<section class="ccseob-card ccseob-input-panel" aria-label="<?php esc_attr_e( 'Category Inputs', 'ccseob' ); ?>">
				<h2 class="ccseob-card__title"><?php esc_html_e( 'Category Details', 'ccseob' ); ?></h2>

				<div class="ccseob-field">
					<label for="ccseob_category_name"><?php esc_html_e( 'Category Name', 'ccseob' ); ?> <span class="ccseob-required">*</span></label>
					<input type="text" id="ccseob_category_name" data-ccseob-field="category_name" placeholder="<?php esc_attr_e( 'e.g. Running Shoes', 'ccseob' ); ?>" autocomplete="off" />
				</div>

				<div class="ccseob-field-grid">
					<div class="ccseob-field">
						<label for="ccseob_brand"><?php esc_html_e( 'Brand', 'ccseob' ); ?></label>
						<input type="text" id="ccseob_brand" data-ccseob-field="brand" placeholder="<?php esc_attr_e( 'e.g. Nike', 'ccseob' ); ?>" autocomplete="off" />
					</div>
					<div class="ccseob-field">
						<label for="ccseob_audience"><?php esc_html_e( 'Audience', 'ccseob' ); ?></label>
						<input type="text" id="ccseob_audience" data-ccseob-field="audience" placeholder="<?php esc_attr_e( 'e.g. runners', 'ccseob' ); ?>" autocomplete="off" />
					</div>
					<div class="ccseob-field">
						<label for="ccseob_country"><?php esc_html_e( 'Country', 'ccseob' ); ?></label>
						<input type="text" id="ccseob_country" data-ccseob-field="country" value="<?php echo esc_attr( $settings['default_country'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. United States', 'ccseob' ); ?>" autocomplete="off" />
					</div>
					<div class="ccseob-field">
						<label for="ccseob_language"><?php esc_html_e( 'Language', 'ccseob' ); ?></label>
						<input type="text" id="ccseob_language" data-ccseob-field="language" value="<?php echo esc_attr( $settings['default_language'] ); ?>" placeholder="<?php esc_attr_e( 'e.g. English', 'ccseob' ); ?>" autocomplete="off" />
					</div>
				</div>

				<div class="ccseob-field-grid">
					<div class="ccseob-field">
						<label for="ccseob_primary_keyword"><?php esc_html_e( 'Primary Keyword', 'ccseob' ); ?></label>
						<input type="text" id="ccseob_primary_keyword" data-ccseob-field="primary_keyword" placeholder="<?php esc_attr_e( 'e.g. running shoes', 'ccseob' ); ?>" autocomplete="off" />
					</div>
					<div class="ccseob-field">
						<label for="ccseob_secondary_keyword"><?php esc_html_e( 'Secondary Keyword', 'ccseob' ); ?></label>
						<input type="text" id="ccseob_secondary_keyword" data-ccseob-field="secondary_keyword" placeholder="<?php esc_attr_e( 'e.g. marathon shoes', 'ccseob' ); ?>" autocomplete="off" />
					</div>
				</div>

				<div class="ccseob-field-grid">
					<div class="ccseob-field">
						<label for="ccseob_search_intent"><?php esc_html_e( 'Search Intent', 'ccseob' ); ?></label>
						<select id="ccseob_search_intent" data-ccseob-field="search_intent">
							<?php foreach ( ccseob_get_search_intents() as $key => $label ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="ccseob-field">
						<label for="ccseob_industry"><?php esc_html_e( 'Industry', 'ccseob' ); ?></label>
						<select id="ccseob_industry" data-ccseob-field="industry">
							<?php foreach ( ccseob_get_industries() as $key => $label ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>" <?php selected( 'fashion', $key ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="ccseob-field">
						<label for="ccseob_tone"><?php esc_html_e( 'Tone', 'ccseob' ); ?></label>
						<select id="ccseob_tone" data-ccseob-field="tone">
							<?php foreach ( ccseob_get_tones() as $key => $label ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $settings['default_tone'], $key ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="ccseob-field">
						<label for="ccseob_word_count"><?php esc_html_e( 'Word Count', 'ccseob' ); ?></label>
						<select id="ccseob_word_count" data-ccseob-field="word_count">
							<?php foreach ( ccseob_get_word_counts() as $key => $label ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>" <?php selected( 'medium', $key ); ?>><?php echo esc_html( $label ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
				</div>

				<div class="ccseob-seo-score" data-ccseob-score>
					<div class="ccseob-seo-score__ring" data-ccseob-score-ring>
						<span data-ccseob-score-value>0</span>
					</div>
					<div class="ccseob-seo-score__body">
						<h3><?php esc_html_e( 'Live SEO Score', 'ccseob' ); ?></h3>
						<ul class="ccseob-seo-score__checks" data-ccseob-score-checks></ul>
						<ul class="ccseob-seo-score__recs" data-ccseob-score-recs></ul>
					</div>
				</div>
			</section>

			<!-- Output Panel -->
			<section class="ccseob-card ccseob-output-panel" aria-label="<?php esc_attr_e( 'Generated SEO Content', 'ccseob' ); ?>">

				<div class="ccseob-tabpanel is-active" data-ccseob-tabpanel="builder">
					<div class="ccseob-result" data-field="seo_title" data-label="<?php esc_attr_e( 'SEO Title', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="h1" data-label="<?php esc_attr_e( 'H1 Heading', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="h2_headings" data-label="<?php esc_attr_e( 'Suggested H2 Headings', 'ccseob' ); ?>" data-list="1"></div>
					<div class="ccseob-result" data-field="slug" data-label="<?php esc_attr_e( 'SEO URL Slug', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="intro_paragraph" data-label="<?php esc_attr_e( 'Intro Paragraph', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="collection_description" data-label="<?php esc_attr_e( 'Collection Description', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="short_description" data-label="<?php esc_attr_e( 'Short Description', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="long_description" data-label="<?php esc_attr_e( 'Long Description', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="buying_guide_intro" data-label="<?php esc_attr_e( 'Buying Guide Intro', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="cta_text" data-label="<?php esc_attr_e( 'CTA Text', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="schema_keywords" data-label="<?php esc_attr_e( 'Schema Keywords', 'ccseob' ); ?>" data-list="1"></div>

					<div class="ccseob-preview" data-ccseob-preview>
						<h3><?php esc_html_e( 'Live Preview', 'ccseob' ); ?></h3>
						<div class="ccseob-preview__google ccseob-preview__google--desktop">
							<span class="ccseob-preview__label"><?php esc_html_e( 'Desktop Google Preview', 'ccseob' ); ?></span>
							<div class="ccseob-google-snippet">
								<div class="ccseob-google-snippet__url" data-ccseob-preview-url></div>
								<div class="ccseob-google-snippet__title" data-ccseob-preview-title></div>
								<div class="ccseob-google-snippet__desc" data-ccseob-preview-desc></div>
							</div>
						</div>
						<div class="ccseob-preview__google ccseob-preview__google--mobile">
							<span class="ccseob-preview__label"><?php esc_html_e( 'Mobile Google Preview', 'ccseob' ); ?></span>
							<div class="ccseob-google-snippet ccseob-google-snippet--mobile">
								<div class="ccseob-google-snippet__url" data-ccseob-preview-url-m></div>
								<div class="ccseob-google-snippet__title" data-ccseob-preview-title-m></div>
								<div class="ccseob-google-snippet__desc" data-ccseob-preview-desc-m></div>
							</div>
						</div>
					</div>
				</div>

				<div class="ccseob-tabpanel" data-ccseob-tabpanel="meta">
					<div class="ccseob-result" data-field="meta_description" data-label="<?php esc_attr_e( 'Meta Description', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="og_title" data-label="<?php esc_attr_e( 'Open Graph Title', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="og_description" data-label="<?php esc_attr_e( 'Open Graph Description', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="twitter_title" data-label="<?php esc_attr_e( 'Twitter Title', 'ccseob' ); ?>"></div>
					<div class="ccseob-result" data-field="twitter_description" data-label="<?php esc_attr_e( 'Twitter Description', 'ccseob' ); ?>"></div>
				</div>

				<?php if ( $settings['enable_faq_generator'] ) : ?>
				<div class="ccseob-tabpanel" data-ccseob-tabpanel="faq">
					<div class="ccseob-result ccseob-result--faq" data-field="faqs" data-label="<?php esc_attr_e( 'FAQ Suggestions', 'ccseob' ); ?>" data-faq="1"></div>
				</div>
				<?php endif; ?>

				<?php if ( $settings['enable_alt_generator'] ) : ?>
				<div class="ccseob-tabpanel" data-ccseob-tabpanel="alt">
					<div class="ccseob-result" data-field="image_alt_suggestions" data-label="<?php esc_attr_e( 'Image ALT Suggestions', 'ccseob' ); ?>" data-list="1"></div>
				</div>
				<?php endif; ?>

				<?php if ( $settings['enable_internal_linking'] ) : ?>
				<div class="ccseob-tabpanel" data-ccseob-tabpanel="links">
					<div class="ccseob-result" data-field="internal_links" data-label="<?php esc_attr_e( 'Internal Link Suggestions', 'ccseob' ); ?>" data-list="1"></div>
					<div class="ccseob-result" data-field="related_collections" data-label="<?php esc_attr_e( 'Related Collections', 'ccseob' ); ?>" data-list="1"></div>
					<div class="ccseob-result" data-field="blog_links" data-label="<?php esc_attr_e( 'Suggested Blog Links', 'ccseob' ); ?>" data-list="1"></div>
				</div>
				<?php endif; ?>

				<div class="ccseob-tabpanel" data-ccseob-tabpanel="export">
					<div class="ccseob-export-actions">
						<button type="button" class="ccseob-btn ccseob-btn--primary" data-ccseob-export="copy-all"><?php esc_html_e( 'Copy All', 'ccseob' ); ?></button>
						<button type="button" class="ccseob-btn" data-ccseob-export="txt"><?php esc_html_e( 'Download TXT', 'ccseob' ); ?></button>
						<button type="button" class="ccseob-btn" data-ccseob-export="csv"><?php esc_html_e( 'Download CSV', 'ccseob' ); ?></button>
						<button type="button" class="ccseob-btn" data-ccseob-export="json"><?php esc_html_e( 'Download JSON', 'ccseob' ); ?></button>
						<button type="button" class="ccseob-btn" data-ccseob-export="print"><?php esc_html_e( 'Print', 'ccseob' ); ?></button>
					</div>
					<p class="ccseob-export-hint"><?php esc_html_e( 'Use the Copy icon on any field above to copy it individually.', 'ccseob' ); ?></p>
				</div>

			</section>
		</div>

		<!-- Information Section -->
		<section class="ccseob-info">
			<h2 class="ccseob-section-title"><?php esc_html_e( 'Collection SEO Knowledge Base', 'ccseob' ); ?></h2>
			<div class="ccseob-info-grid">
				<?php foreach ( ccseob_get_info_cards() as $card ) : ?>
					<div class="ccseob-card ccseob-info-card">
						<h3><?php echo esc_html( $card['title'] ); ?></h3>
						<p><?php echo esc_html( $card['body'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<!-- FAQ Section -->
		<section class="ccseob-faq-section">
			<h2 class="ccseob-section-title"><?php esc_html_e( 'Frequently Asked Questions', 'ccseob' ); ?></h2>
			<div class="ccseob-accordion" data-ccseob-accordion>
				<?php foreach ( ccseob_get_static_faqs() as $i => $faq ) : ?>
					<div class="ccseob-accordion__item">
						<button type="button" class="ccseob-accordion__trigger" aria-expanded="false" aria-controls="ccseob-faq-panel-<?php echo esc_attr( $i ); ?>">
							<span><?php echo esc_html( $faq['q'] ); ?></span>
							<span class="ccseob-accordion__icon" aria-hidden="true"></span>
						</button>
						<div class="ccseob-accordion__panel" id="ccseob-faq-panel-<?php echo esc_attr( $i ); ?>">
							<p><?php echo esc_html( $faq['a'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

	</div>
	<?php
	return ob_get_clean();
}

/**
 * Enqueues front-end assets and localizes data required by script.js.
 * Only called from within the shortcode render, so assets never load
 * on pages that don't use the tool.
 */
function ccseob_enqueue_shortcode_assets() {
	wp_enqueue_style( 'ccseob-style' );
	wp_enqueue_script( 'ccseob-script' );

	wp_localize_script(
		'ccseob-script',
		'ccseobData',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'nonce'        => wp_create_nonce( 'ccseob_nonce' ),
			'action'       => 'ccseob_generate',
			'fieldLabels'  => ccseob_get_export_field_labels(),
			'exportFormat' => ccseob_get_settings()['default_export_format'],
			'i18n'         => array(
				'copy'         => __( 'Copy', 'ccseob' ),
				'copied'       => __( 'Copied!', 'ccseob' ),
				'copyAll'      => __( 'Copy All', 'ccseob' ),
				'copiedAll'    => __( 'All fields copied!', 'ccseob' ),
				'emptyState'   => __( 'Enter a category name to generate SEO content.', 'ccseob' ),
				'generating'   => __( 'Generating...', 'ccseob' ),
				'noRecommendations' => __( 'All checks passed. Great work!', 'ccseob' ),
				'lightMode'    => __( 'Light Mode', 'ccseob' ),
				'darkMode'     => __( 'Dark Mode', 'ccseob' ),
			),
		)
	);
}
