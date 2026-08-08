=== Collection & Category SEO Builder ===
Contributors: devzaic
Tags: seo, ecommerce, woocommerce, shopify, collections
Requires at least: 5.8
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Generate SEO titles, meta descriptions, category content, headings, FAQs, image ALT tags and internal linking suggestions for Shopify and WooCommerce collection pages - 100% local, rule-based, no AI.

== Description ==

Collection & Category SEO Builder is part of the Devzaic Commerce Tools suite. It gives merchants and SEO teams a fast, offline way to generate complete on-page SEO content for eCommerce collection and category pages.

Everything is produced locally on your own WordPress installation using intelligent, rule-based sentence templates with rotation logic to avoid repetitive wording. No AI models, no external APIs, and no data ever leaves your server.

**Key features**

* SEO title, meta description, H1 and suggested H2 headings
* SEO-friendly URL slug generator
* Intro paragraph, collection description, short & long description, buying guide intro
* FAQ generator with natural question/answer pairs
* Image ALT text suggestions
* Internal linking, related collection and blog link suggestions
* CTA text, schema keywords, Open Graph and Twitter Card fields
* Live, on-page SEO score with recommendations
* Desktop and mobile Google search preview
* Copy individual fields, copy all, and export as TXT, CSV or JSON, plus print
* Light Mode by default with a built-in Dark Mode (remembered per browser)
* Fully responsive: desktop, laptop, tablet, mobile and large displays
* No jQuery - lightweight vanilla JavaScript only
* Works completely offline once the page has loaded
* Simple shortcode: `[category_seo_builder]`

**No AI. No external services.**

This plugin does not connect to OpenAI, Gemini, Claude, HuggingFace or any other AI or third-party API. All content generation happens through local PHP rule-based templates.

== Installation ==

1. Upload the `collection-category-seo-builder` folder to `/wp-content/plugins/`, or install the ZIP directly from Plugins > Add New > Upload Plugin.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Add the `[category_seo_builder]` shortcode to any page or post.
4. Optionally configure defaults under Settings > SEO Builder.

== Frequently Asked Questions ==

= Does this tool use AI? =

No. Every output is generated locally using rule-based templates and rotation logic.

= Does this work with Shopify? =

The generated fields (SEO title, meta description, description, ALT text, etc.) map directly to the fields you would paste into Shopify's collection editor.

= Is any data sent to external servers? =

No. Generation happens through your own site's `admin-ajax.php` endpoint - no third-party services are contacted.

= Does this create custom database tables? =

No. The plugin stores only a single lightweight settings option and creates no custom tables.

== Screenshots ==

1. SEO Builder tab with live SEO score
2. Meta Generator tab with Open Graph and Twitter fields
3. FAQ Generator output
4. Export tab with TXT/CSV/JSON download options

== Changelog ==

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.0.0 =
Initial release.
