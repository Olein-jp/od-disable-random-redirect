=== OD Disable Random Redirect ===
Contributors: olein
Tags: random, redirect, permalinks
Requires at least: 7.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html

Disables the random content redirect functionality introduced in WordPress 7.2.

== Description ==

This plugin uses the WordPress core filter to disable random content redirects, including the random endpoint, archive-specific random endpoints, and the random query parameter. It also hides the Random base field on the Permalinks screen. Queries that use `orderby => 'rand'` continue to work.

== Installation ==

1. Upload the plugin ZIP using Plugins > Add New Plugin, or extract it into `wp-content/plugins/`.
2. Activate OD Disable Random Redirect on the Plugins screen.

Activating or deactivating the plugin for an individual site automatically regenerates that site's rewrite rules.

== Frequently Asked Questions ==

= Can I install this as a must-use plugin? =

Yes. Place `od-disable-random-redirect.php` directly in `wp-content/mu-plugins/`. After adding or removing the file, save Settings > Permalinks or run `wp rewrite flush`. On Multisite, do this for each affected site.

= What should I do after network activation or deactivation? =

Regenerate rewrite rules for each site by saving its Permalinks settings or running `wp rewrite flush --url=<site-url>` for each site.

== Changelog ==

= 1.0.0 =
* Initial release.
