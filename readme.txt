=== Slickplan Importer ===
Contributors: slickplan
Donate link: https://slickplan.com/
Tags: slickplan, import, xml
Requires at least: 6.0
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: 2.6.1
License: GPL-3.0
License URI: https://www.gnu.org/licenses/gpl-3.0.html

The Slickplan import plugin allows you to quickly import your Slickplan projects into your WordPress site.

== Description ==

The Slickplan import plugin allows you to quickly import your Slickplan projects into your WordPress site.

When you are finished planning your website project, import your Slickplan website plan. Upon import, your pages, navigation structure, and content will be instantly ready in your CMS.

This plugin is compatible with the Gutenberg page builder. It automatically imports your Slickplan's Content Planner blocks into corresponding blocks in WordPress.

== Installation ==

1. Upload the `slickplan-importer` folder to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to the 'Tools' -> 'Import' screen, Click on 'Slickplan'

== External services ==

The plugin makes requests to other servers only for the features below. Your server's requests include its IP address and the standard WordPress user agent, which contains your WordPress version and site address.

**Files referenced in your Slickplan XML file**

* Content Planner files and images are downloaded to your Media Library from the addresses listed in the XML file, when you run an import with "Import files to Media Library" checked.
* Featured images are downloaded from the addresses listed in the XML file during the import, even if that option is unchecked.
* Images added to Content Planner by address (not uploaded) are not downloaded. The imported page links to them, so your visitors' browsers load them from the server hosting them.

These addresses can belong to Slickplan or to any other host used in your project. Slickplan [Terms of Service and Privacy Policy](https://slickplan.com/terms-conditions).

**Embedded videos (oEmbed)**

When the block editor is in use, the plugin checks the address of each linked (not uploaded) video or file during the import, to see whether it can be embedded. This contacts the server at that address, or its oEmbed provider (for example YouTube or Vimeo). The terms and privacy policy of that provider apply.

**WordPress.org translations**

If your XML file specifies a site language, the plugin asks WordPress.org for the list of available translations when it shows the import options. If you choose to update the site language, it downloads that language pack from WordPress.org. WordPress.org [Privacy Policy](https://wordpress.org/about/privacy/).

== Changelog ==

= 2.6.0 =
* Security: General security hardening, including permission checks and sanitization of imported content
* Fix: Overwriting a page no longer erases its content or changes its status, order or parent when the import has nothing to replace them with
* Fix: Trashed posts can no longer be overwritten
* Fix: Options unchecked after going back to the import options are no longer applied
* Fix: A failed file download no longer stops the import with a fatal error
* Fix: Backslashes in imported content are preserved
* Fix: A page which fails to save no longer stalls the import, and import errors are now displayed
* Fix: Page order, menu items for custom post types, tables, image markup, file names, attachment titles and alt text
* Changed: Requires WordPress 6.0 and PHP 7.4 or newer
* Changed: The plugin loads only in the admin area, and its scripts and styles only on the importer screen

= 2.5 =
* New: Support for new meta fields and featured image import

= 2.4 =
* New: Per-page mapping

= 2.3 =
* New: Custom post type mapping

= 2.2 =
* New: Basic support for Gutenberg
* New: Dropped support for PHP 5
* Fix: Unrecognized files in Content Planner upload blocks with the "multiple" option enabled

= 2.1.3 =
* Fix: Custom menu name now works as expected

= 2.1.2 =
* Fix: Unrecognized XML file when section ID is missing

= 2.1.1 =
* Fix: Import content blocks in the correct order
* Fix: File download bug

= 2.1 =
* New: Support for internal links when importing content
* New: Approximate total file size information added to the "import files" option
* Fix: Don't use AJAX importer when importing content from notes
* Fix: Hide the "import files" option when there are no files to import

= 2.0 =
* New: Import is now a 2-step process — import options have been moved to Step 2
* New: Content Planner support — plugin can now import page content, SEO meta, and download files to the media library
* Fix: Dropped the PHP libxml extension requirement; plugin now requires DOMElement, which is a default PHP 5 extension

= 1.2 =
* New: Automatically add correct page order attribute

= 1.1 =
* Fix: Support for PHP 5.2

= 1.0.1 =
* New: WordPress 4.x compatibility

= 1.0 =
* New: Options to manipulate page titles prior to import
* Fix: Updated styling to match WordPress 3.8

= 0.4 =
* New: Option to ignore pages marked as 'External' page type

= 0.3 =
* New: Import sections

= 0.2 =
* New: Import notes as page content
* New: Import footer section items

= 0.1 =
* Initial release
