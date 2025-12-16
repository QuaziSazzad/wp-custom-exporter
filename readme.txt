=== New Export ===
Contributors: yourname
Tags: export, backup, xml, content, migration
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.1
Requires PHP: 7.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A simple and user-friendly WordPress content exporter plugin with enhanced error handling and diagnostic tools.

== Description ==

New Export provides a clean, intuitive interface for exporting your WordPress content as XML files. It enhances the built-in WordPress export functionality with better error handling, diagnostic tools, and a modern UI.

**Features:**

* Export all content (posts, pages, media) in one click
* Export specific content types separately
* Modern, user-friendly admin interface
* Built-in system diagnostics and troubleshooting tools
* Test export functionality to verify everything works
* Detailed server configuration information
* Enhanced error logging for debugging
* Automatic memory and execution time optimization

**Export Options:**

* **Export Everything** – Full site export including all posts, pages, and media
* **Export Posts Only** – Export only blog posts
* **Export Pages Only** – Export only static pages
* **Export Media Only** – Export only media attachments

== Installation ==

1. Upload the `wp-custom-exporter` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Tools > Export Tool to access the export interface

== Frequently Asked Questions ==

= Where can I find the export tool? =

After activation, go to **Tools > Export Tool** in your WordPress admin dashboard.

= What format is the export file? =

The export creates a standard WordPress eXtended RSS (WXR) XML file, compatible with the WordPress importer.

= I'm getting a 500 error when exporting. What should I do? =

1. Use the "Run System Check" button to diagnose server issues
2. Try the "Test Export" button to export just one post
3. Check if your server has sufficient memory (256MB+ recommended)
4. Ensure max execution time is at least 120 seconds
5. Contact your hosting provider if limits cannot be increased

= Can I import this export file to another WordPress site? =

Yes! Use the built-in WordPress Importer (Tools > Import > WordPress) on your destination site.

= The export is taking too long. Is this normal? =

Large sites with many posts and media attachments may take several minutes to export. The plugin automatically increases PHP limits where possible.

== Screenshots ==

1. Export Tool main interface showing site information and export options
2. Server configuration and diagnostic information

== Changelog ==

= 1.1 =
* Added test export functionality
* Added system check diagnostic tool
* Improved error handling and logging
* Added server configuration display
* Enhanced UI with warning and status messages

= 1.0 =
* Initial release
* Basic export functionality for posts, pages, and media
* Clean admin interface

== Upgrade Notice ==

= 1.1 =
This version adds diagnostic tools and improved error handling for better troubleshooting.

== Requirements ==

* WordPress 5.0 or higher
* PHP 7.2 or higher
* Recommended: 256MB PHP memory limit
* Recommended: 120+ seconds max execution time

