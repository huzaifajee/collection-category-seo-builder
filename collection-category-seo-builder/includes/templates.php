<?php
/**
 * Rule-based phrase and template banks.
 *
 * All arrays below feed the deterministic rotation engine in
 * includes/seo-generator.php. Nothing here calls an external service -
 * every string is a static template fragment.
 *
 * @package Collection_Category_SEO_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the full template bank, organized by tone.
 *
 * Each tone provides sentence-fragment pools for the different content
 * blocks the generator assembles. Fragments use {placeholders} that are
 * replaced by ccseob_render_template().
 *
 * @return array
 */
function ccseob_get_template_bank() {
	static $bank = null;

	if ( null !== $bank ) {
		return $bank;
	}

	$bank = array(
		'title_patterns' => array(
			'professional' => array(
				'{category} | {brand} Official Collection',
				'Shop {category} - {brand}',
				'{category} Collection | {brand}',
				'Buy {category} Online | {brand} {country}',
				'{category} - Premium Quality | {brand}',
			),
			'friendly' => array(
				'{category} You\'ll Love | {brand}',
				'Shop Our Favorite {category} | {brand}',
				'{category} for Everyone | {brand}',
				'Find Your Perfect {category} | {brand}',
			),
			'luxury' => array(
				'{category} | Luxury Edit by {brand}',
				'Exclusive {category} Collection | {brand}',
				'{category} - Refined Craftsmanship | {brand}',
				'The {category} Edit | {brand}',
			),
			'premium' => array(
				'{category} | Premium Collection | {brand}',
				'Elevated {category} | {brand}',
				'{category} - Crafted for More | {brand}',
			),
			'minimal' => array(
				'{category} | {brand}',
				'{category} - {brand}',
				'Shop {category} | {brand}',
			),
		),
		'meta_patterns' => array(
			'professional' => array(
				'Shop {category} at {brand}. Discover a curated range built for {audience}, with fast shipping across {country} and easy returns.',
				'Browse our {category} collection at {brand}. Quality-checked pieces for {audience}, delivered across {country}.',
				'Explore {category} from {brand} - designed for {audience} and trusted by shoppers across {country}.',
			),
			'friendly' => array(
				'Looking for {category}? {brand} has you covered with picks {audience} love, shipped fast across {country}.',
				'Say hello to your new favorite {category} at {brand} - made with {audience} in mind.',
				'{brand} makes shopping for {category} easy for {audience}, with friendly support across {country}.',
			),
			'luxury' => array(
				'Discover an exclusive {category} edit by {brand}, curated for {audience} who expect nothing less than excellence.',
				'{brand} presents a refined {category} collection, thoughtfully selected for {audience} across {country}.',
				'Step into the {brand} {category} edit - an exclusive selection reserved for {audience}.',
			),
			'premium' => array(
				'{brand} elevates {category} with a premium selection built for {audience}, shipped across {country}.',
				'Experience {category} reimagined by {brand} - premium materials, premium service, for {audience}.',
			),
			'minimal' => array(
				'{category} by {brand}. Made for {audience}. Shipping to {country}.',
				'{brand}\'s {category} collection - simple, considered, for {audience}.',
			),
		),
		'h1_patterns' => array(
			'professional' => array( '{category} Collection', 'Shop {category}', '{category} - {brand}' ),
			'friendly'     => array( 'Our {category} Picks', 'Shop {category} You\'ll Love', '{category} for {audience}' ),
			'luxury'       => array( 'The {category} Edit', 'Exclusive {category}', '{category} - Curated for You' ),
			'premium'      => array( 'Premium {category}', 'Elevated {category}', '{category} - Crafted for More' ),
			'minimal'      => array( '{category}', 'Shop {category}', '{category} Collection' ),
		),
		'h2_patterns' => array(
			'professional' => array(
				'Why Shop {category} at {brand}',
				'Best-Selling {category}',
				'How to Choose the Right {category}',
				'{category} Buying Guide',
				'{category} Sizing & Fit',
				'Customer Favorites in {category}',
				'New Arrivals in {category}',
				'{category} Care & Maintenance',
			),
			'friendly' => array(
				'What Makes Our {category} Special',
				'Fan-Favorite {category}',
				'Tips for Picking Your {category}',
				'{category} FAQs',
				'What People Say About Our {category}',
				'New {category} Just Landed',
			),
			'luxury' => array(
				'The Craft Behind {category}',
				'Why {brand} {category}',
				'Styling {category}',
				'A Closer Look at {category}',
				'{category} - Made to Last',
			),
			'premium' => array(
				'The {brand} {category} Difference',
				'Built for Performance: {category}',
				'{category} Materials & Quality',
				'{category} Buying Guide',
			),
			'minimal' => array(
				'{category} Essentials',
				'About {category}',
				'{category} FAQs',
			),
		),
		'intro_patterns' => array(
			'professional' => array(
				'Welcome to the {brand} {category} collection. Built for {audience}, every piece is selected for quality, comfort and long-term value, with shipping available across {country}.',
				'At {brand}, our {category} range is designed with {audience} in mind. Each item is chosen for durability and style, so you can shop with confidence.',
			),
			'friendly' => array(
				'Hey, welcome! Our {category} collection was put together with {audience} in mind - comfortable, easy to wear, and ready to ship across {country}.',
				'We built this {category} collection for {audience} who want something that just works, without the guesswork.',
			),
			'luxury' => array(
				'{brand} presents an exclusive {category} edit, curated for {audience} who value craftsmanship and considered design.',
				'Discover a refined {category} selection from {brand}, made for {audience} who expect more from every detail.',
			),
			'premium' => array(
				'{brand}\'s {category} collection blends premium materials with thoughtful design, built for {audience} who don\'t compromise.',
				'Every piece in this {category} range is chosen for {audience} who want performance and polish in equal measure.',
			),
			'minimal' => array(
				'A considered {category} collection from {brand}, made for {audience}.',
				'{category}, simplified. Built for {audience} by {brand}.',
			),
		),
		'collection_description_patterns' => array(
			'professional' => array(
				'Our {category} collection brings together {audience}-approved essentials, chosen for durability and everyday value. Whether you\'re shopping for {primary_keyword} or exploring {secondary_keyword}, you\'ll find options built to last, backed by {brand}\'s quality standards and shipped across {country}.',
				'{brand}\'s {category} range is curated for {audience} looking for reliable, well-made pieces. From {primary_keyword} to {secondary_keyword}, every item is selected with quality and comfort in mind.',
			),
			'friendly' => array(
				'This {category} collection is all about giving {audience} more of what they love - easy shopping, honest quality, and pieces you\'ll actually reach for. Explore our take on {primary_keyword} and {secondary_keyword}, all in one place.',
			),
			'luxury' => array(
				'An exclusive {category} edit for {audience}, where craftsmanship meets considered design. This collection features refined takes on {primary_keyword} and {secondary_keyword}, each piece selected to stand the test of time.',
			),
			'premium' => array(
				'{brand}\'s premium {category} range is engineered for {audience} who expect more. From {primary_keyword} to {secondary_keyword}, every detail is built with performance and quality in mind.',
			),
			'minimal' => array(
				'{category} for {audience}. Featuring {primary_keyword} and {secondary_keyword}, kept simple and considered.',
			),
		),
		'short_description_patterns' => array(
			'professional' => array( 'Quality {category} for {audience}, shipped across {country}.', '{brand}\'s {category} - built for everyday reliability.' ),
			'friendly'     => array( '{category} {audience} actually love. Try it today.', 'Easy, comfortable {category} for {audience}.' ),
			'luxury'       => array( 'An exclusive {category} edit, crafted for {audience}.', 'Refined {category}, made to last.' ),
			'premium'      => array( 'Premium {category}, engineered for {audience}.', 'Elevated {category} for those who expect more.' ),
			'minimal'      => array( '{category}. Considered. Built for {audience}.', 'Simple {category}, made well.' ),
		),
		'buying_guide_patterns' => array(
			'professional' => array(
				'Choosing the right {category} depends on a few key factors: fit, material and intended use. This guide walks {audience} through what to look for before you buy from {brand}.',
			),
			'friendly' => array(
				'Not sure which {category} is right for you? Here\'s a quick, no-jargon guide to help {audience} pick the perfect option.',
			),
			'luxury' => array(
				'Selecting the right {category} is a personal decision. This guide helps {audience} navigate craftsmanship, material and fit within the {brand} edit.',
			),
			'premium' => array(
				'Here\'s what {audience} should evaluate before choosing a {category}: performance, materials and long-term value.',
			),
			'minimal' => array(
				'A short guide to choosing {category}, for {audience}.',
			),
		),
		'cta_patterns' => array(
			'professional' => array( 'Shop {category} Now', 'Browse the Collection', 'View All {category}' ),
			'friendly'     => array( 'Find Your {category}', 'Shop the Collection', 'Explore {category}' ),
			'luxury'       => array( 'Discover the Edit', 'Shop the Collection', 'Explore {category}' ),
			'premium'      => array( 'Shop Premium {category}', 'Explore the Range', 'View the Collection' ),
			'minimal'      => array( 'Shop {category}', 'View Collection', 'Explore' ),
		),
		'faq_question_patterns' => array(
			'What is the best {category} for {audience}?',
			'How do I choose the right {category}?',
			'Are {brand} {category} durable?',
			'Which {category} is best for beginners?',
			'Can {category} be used every day?',
			'How long does {category} typically last?',
			'What sizes are available for {category}?',
			'Does {brand} ship {category} to {country}?',
			'How do I care for my {category}?',
			'What makes {brand} {category} different?',
		),
		'faq_answer_patterns' => array(
			'The best {category} depends on your needs, but {brand} focuses on quality and comfort for {audience} across every option in the range.',
			'Start by considering fit, material and how often you\'ll use it - {brand}\'s {category} guide covers this in more detail.',
			'Yes, {brand} {category} is built with durability in mind and tested for everyday use by {audience}.',
			'For beginners, {brand} recommends starting with our most versatile {category} options, ideal for {audience}.',
			'Most {category} from {brand} is designed for daily use without compromising on comfort or quality.',
			'With proper care, {brand} {category} is built to last well beyond a single season.',
			'{brand} offers a full size range for {category} - check the size guide on each product page for exact measurements.',
			'Yes, {brand} ships {category} across {country} with tracked delivery on every order.',
			'Care instructions vary by material - check the product label, but most {category} from {brand} is low-maintenance by design.',
			'{brand} {category} stands out through consistent quality control and a focus on what {audience} actually need.',
		),
		'alt_patterns' => array(
			'{brand} {category} - Front View',
			'{category} for {audience}',
			'{brand} {category} Close-Up Detail',
			'{category} - Lifestyle Shot',
			'{brand} {category} - Side View',
			'Premium {category} by {brand}',
			'{category} Product Photo',
			'{brand} {category} in Use',
		),
		'internal_link_patterns' => array(
			'Related {category}',
			'Popular {category} Picks',
			'Best-Selling {category}',
			'New Arrivals in {category}',
			'{category} Buying Guide',
			'{category} Accessories',
			'Shop All {brand} Collections',
			'Latest Blog Posts on {category}',
		),
		'related_collection_patterns' => array(
			'{secondary_keyword}',
			'Best-Selling {category}',
			'New {category} Arrivals',
			'{category} Accessories',
			'{category} Essentials',
			'Trending {category}',
		),
		'blog_link_patterns' => array(
			'How to Choose the Right {category}: A Complete Guide',
			'{category} Trends for {country} Shoppers',
			'{brand}\'s Guide to Styling {category}',
			'{category} Care Tips You Should Know',
			'The History Behind {category}',
		),
		'og_title_patterns' => array(
			'{category} | {brand}',
			'Shop {category} - {brand}',
			'{category} Collection | {brand}',
		),
		'og_description_patterns' => array(
			'Discover {category} at {brand}, curated for {audience}.',
			'Shop the {brand} {category} collection - made for {audience}.',
		),
		'twitter_title_patterns' => array(
			'{category} | {brand}',
			'Shop {category} Now - {brand}',
		),
		'twitter_description_patterns' => array(
			'{category} for {audience}, shipped across {country}. Shop now at {brand}.',
			'Discover {brand}\'s {category} collection, built for {audience}.',
		),
		'schema_keyword_pool' => array(
			'{category}',
			'{primary_keyword}',
			'{secondary_keyword}',
			'{brand} {category}',
			'buy {category} online',
			'{category} for {audience}',
			'{category} {country}',
		),
	);

	return $bank;
}

/**
 * Returns static copy for the "Information Section" premium cards.
 *
 * @return array
 */
function ccseob_get_info_cards() {
	return array(
		array(
			'title' => __( 'What is Collection SEO', 'ccseob' ),
			'body'  => __( 'Collection SEO is the practice of optimizing category and collection pages - titles, meta descriptions, headings, and on-page content - so search engines understand what the page offers and rank it for relevant shopping queries.', 'ccseob' ),
		),
		array(
			'title' => __( 'Why Category Pages Matter', 'ccseob' ),
			'body'  => __( 'Category pages sit between your homepage and product pages. They capture broad, high-intent search traffic and pass link equity to individual products, making them one of the highest-leverage pages on an eCommerce site.', 'ccseob' ),
		),
		array(
			'title' => __( 'SEO Title Best Practices', 'ccseob' ),
			'body'  => __( 'Keep titles under 60 characters, lead with the primary keyword, and include your brand name. Avoid keyword stuffing - one clear, natural phrase outperforms a list of repeated terms.', 'ccseob' ),
		),
		array(
			'title' => __( 'Meta Description Guide', 'ccseob' ),
			'body'  => __( 'Write meta descriptions between 150-160 characters that summarize the page and include a soft call to action. They don\'t directly affect rankings, but strongly influence click-through rate.', 'ccseob' ),
		),
		array(
			'title' => __( 'Heading Optimization', 'ccseob' ),
			'body'  => __( 'Use a single H1 per page that matches the page\'s primary topic, then break supporting content into H2s that reflect what shoppers actually search for, such as buying guides or FAQs.', 'ccseob' ),
		),
		array(
			'title' => __( 'Internal Linking', 'ccseob' ),
			'body'  => __( 'Link category pages to related collections, top products, and relevant blog posts. This helps search engines discover your catalog and keeps shoppers browsing longer.', 'ccseob' ),
		),
		array(
			'title' => __( 'Image ALT Optimization', 'ccseob' ),
			'body'  => __( 'Descriptive, keyword-relevant ALT text improves accessibility and gives search engines additional context for image search rankings - avoid generic text like "image1.jpg".', 'ccseob' ),
		),
		array(
			'title' => __( 'Shopify Collection SEO Tips', 'ccseob' ),
			'body'  => __( 'On Shopify, edit the collection\'s SEO title and meta description directly in the "Search engine listing" panel, and add rich collection description content above the product grid.', 'ccseob' ),
		),
		array(
			'title' => __( 'WooCommerce Category SEO Tips', 'ccseob' ),
			'body'  => __( 'In WooCommerce, category descriptions can be displayed above or below products via Appearance > Customize > WooCommerce settings, giving you space for buying guides and FAQ content.', 'ccseob' ),
		),
	);
}

/**
 * Returns static FAQ accordion content for the front-end tool page.
 *
 * @return array
 */
function ccseob_get_static_faqs() {
	return array(
		array(
			'q' => __( 'Does this tool use AI to generate content?', 'ccseob' ),
			'a' => __( 'No. Every output is produced locally using rule-based templates and rotation logic - nothing is sent to an external AI service.', 'ccseob' ),
		),
		array(
			'q' => __( 'Does this work for Shopify and WooCommerce?', 'ccseob' ),
			'a' => __( 'Yes. The generated fields map directly to Shopify\'s collection SEO fields and WooCommerce\'s category fields.', 'ccseob' ),
		),
		array(
			'q' => __( 'Is my data sent anywhere?', 'ccseob' ),
			'a' => __( 'No. All generation happens on your own WordPress installation. Nothing is transmitted to third-party servers.', 'ccseob' ),
		),
		array(
			'q' => __( 'Can I edit the generated content?', 'ccseob' ),
			'a' => __( 'Yes. Every generated field is fully editable before you copy or export it.', 'ccseob' ),
		),
		array(
			'q' => __( 'What export formats are supported?', 'ccseob' ),
			'a' => __( 'You can export as TXT, CSV, or JSON, copy individual fields, copy everything at once, or print the results.', 'ccseob' ),
		),
		array(
			'q' => __( 'How is the SEO score calculated?', 'ccseob' ),
			'a' => __( 'The score checks title length, meta length, keyword usage, slug quality, heading structure, readability and content length against on-page SEO best practices.', 'ccseob' ),
		),
		array(
			'q' => __( 'Will this slow down my site?', 'ccseob' ),
			'a' => __( 'No. The plugin loads a single lightweight CSS and JS file only on pages containing the shortcode, with no jQuery dependency.', 'ccseob' ),
		),
		array(
			'q' => __( 'Can I use this for multiple categories?', 'ccseob' ),
			'a' => __( 'Yes. Generate as many outputs as you need - there\'s no limit, since everything runs locally.', 'ccseob' ),
		),
	);
}
