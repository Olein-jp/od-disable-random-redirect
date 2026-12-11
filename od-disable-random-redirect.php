<?php
/**
 * Plugin Name: OD Disable Random Redirect
 * Description: Disables the random content redirect functionality introduced in WordPress 7.2.
 * Version: 1.0.0
 * Requires at least: 7.2
 * Requires PHP: 7.4
 * Author: Koji Kuno
 * Author URI: https://olein-design.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: od-disable-random-redirect
 * Update URI: https://github.com/Olein-jp/od-disable-random-redirect
 *
 * @package ODDisableRandomRedirect
 */

defined( 'ABSPATH' ) || exit;

/**
 * Disable random content redirects.
 *
 * @return bool Always false.
 */
function od_disable_random_redirect_disable() {
	return false;
}

add_filter( 'wp_enable_random_content_redirect', 'od_disable_random_redirect_disable' );

/**
 * Regenerate rewrite rules for a site after changing the filter.
 *
 * Network toggles require a flush in each site's own request context.
 *
 * @param bool $network_wide Whether the plugin is being toggled for the network.
 */
function od_disable_random_redirect_flush_rules( $network_wide ) {
	if ( ! $network_wide && function_exists( 'wp_is_random_content_redirect_enabled' ) ) {
		flush_rewrite_rules( false );
	}
}

/**
 * Remove this plugin's filter before regenerating rewrite rules.
 *
 * @param bool $network_wide Whether the plugin is being deactivated for the network.
 */
function od_disable_random_redirect_deactivate( $network_wide ) {
	remove_filter( 'wp_enable_random_content_redirect', 'od_disable_random_redirect_disable' );
	od_disable_random_redirect_flush_rules( $network_wide );
}

register_activation_hook( __FILE__, 'od_disable_random_redirect_flush_rules' );
register_deactivation_hook( __FILE__, 'od_disable_random_redirect_deactivate' );
