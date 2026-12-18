# Elementor Free 4.4.3

## Role and boundaries

The free edition provides responsive Flexbox Containers, Heading and Shortcode widgets. These three features cover all nine pages. WordPress supplies the page title and the theme supplies the header, footer, PHP sections and card grids. No Pro theme builder, form widget or hosted templates are required.

## Rebuild and configuration

1. Run `start-local.ps1` under PowerShell 7. The script extracts the versioned plugin package into `wordpress/wp-content/plugins/elementor`. The CLI installer calls `activate_plugin('elementor/elementor.php')`.
2. In Plugins, confirm Elementor is active. In Elementor settings, keep Pages enabled. Default colors and typography are disabled through `elementor_disable_color_schemes` and `elementor_disable_typography_schemes`. The theme filters Google Fonts off and uses system fonts.
3. Open Pages → Home → Edit with Elementor. The Structure panel should contain eight top-level containers. Select the Departments heading and edit its Title. Use responsive mode to inspect alignment and spacing. Update to save or exit without saving to keep the seed.
4. To reuse a section, copy its container into another page or insert a Shortcode widget with `[medibook section="doctors"]`. Use the CSS classes `mb-panel inset` on a full-width parent for the constrained layout. The same PHP renderer serves every instance. Edit roster data through [ACF in Pages](advanced-custom-fields.md). Editing a shortcode widget changes its reference, not its PHP output.

## What is saved

- The installer creates normal published pages in `wp_posts` with shortcode fallback content. It stores a JSON array in `wp_postmeta._elementor_data` (that is the meta key). Each container has an ID, settings and child widget records. The builder flag is `_elementor_edit_mode=builder`, the document type is `_elementor_template_type=wp-page`, and `_elementor_version` records the seed format.
- `wp_options` holds active plugins, settings and the active kit reference. Elementor may create library posts and internal tables. The theme makes no direct queries against plugin tables.
- On a page request the theme calls `the_content()`. Elementor renders the saved tree. The Shortcode widget invokes WordPress shortcode processing, and the theme callback returns buffered HTML from `sections.php`. CSS generated under uploads is disposable.
- `scripts/pages.php` sets `medibook_seeded` after initial import. A normal restart preserves visual edits. Changes in the editor live in MySQL. Reproduce intentional layout changes in the seed before committing. Never commit a database export.

## Troubleshooting

If a section shows raw shortcode text, check the active theme and exact shortcode spelling. For stale styles use Elementor's tools to clear generated files and data, then reload. If the editor cannot preview a page, check the permalink, localhost port, PHP log and browser console. The PHP development server handles one request at a time, so admin requests may queue behind frontend requests.

## Interview questions

**Why retain the_content in index.php?** Elementor uses the content pipeline to render its saved tree. Bypassing it could return the fallback content instead.

**What survives a clean checkout?** The versioned seed recreates the starting tree. The database holds subsequent edits. See [pages.php](../../scripts/pages.php) and [the theme callback](../../wordpress/wp-content/themes/medibook/functions.php).
