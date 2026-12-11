<?php
/**
 * Plugin Name: OD Disable Random Redirect
 * Description: Disables WordPress URL guessing for 404 requests.
 * Version: 1.0.0
 * Requires at least: 5.9
 * Requires PHP: 7.4
 * Author: Koji Kuno
 * Author URI: https://olein-design.com
 * License: GPL-2.0-or-later
 * Update URI: https://github.com/Olein-jp/od-disable-random-redirect
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'do_redirect_guess_404_permalink', '__return_false' );

add_action(
	'init',
	static function () {
		$autoload = __DIR__ . '/vendor/autoload.php';
		if ( ! is_readable( $autoload ) ) {
			return;
		}

		require_once $autoload;

		new \Inc2734\WP_GitHub_Plugin_Updater\Bootstrap(
			plugin_basename( __FILE__ ),
			'Olein-jp',
			'od-disable-random-redirect'
		);
	}
);
