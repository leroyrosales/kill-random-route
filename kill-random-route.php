<?php
/**
 * Plugin Name:       Kill Random Route
 * Description:       Turns off the WordPress 7.2 /random/ redirect. Core shipped a slot machine. This site did not ask for one.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Leroy Rosales
 * Author URI:        https://leroyrosales.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kill-random-route
 *
 * WordPress 7.2 grew a /random/ route. Request it and core runs the main
 * query with ORDER BY RAND(), grabs one published post, and sends the
 * visitor there. Same trick for categories, tags, authors, and any post
 * type that registered itself as randomable. The dev note says turn it
 * off if you have a legitimate reason, or if you simply hate fun.
 *
 * This is the hate-fun build.
 *
 * My commentary, since the dev note asked: Matt Mullenweg is making this
 * kind of plugin unnecessary, and WordPress is worse for it. A random
 * redirect is a toy a site used to install on purpose. Shoving it into
 * core means every install inherits a slot machine, then needs a
 * must-use file to put the thing back in the box. A CMS should stay out
 * of that business. Shipping the off switch next to the feature is the
 * concession. The feature still ships on.
 *
 * wp_enable_random_content_redirect is the whole switch. False means no
 * random rewrite rules are generated, the Random base field stays off
 * Settings → Permalinks, and the query var is ignored. On 7.1 and older
 * nothing is listening, so the file sits there and does no harm until
 * the site actually updates.
 *
 * Must-use on purpose. A theme swap will not bring the slot machine
 * back, and it does not show up as something you can casually deactivate.
 *
 * The compiled rules live in the database. This filter does not reach
 * in and delete yesterday's. After the file lands, save Permalinks or
 * run `wp rewrite flush`. Then /random/ should 404 like a well-adjusted URL.
 *
 * @package Kill_Random_Route
 * @author  Leroy Rosales
 * @link    https://make.wordpress.org/core/2026/11/05/your-content-is-going-to-get-more-random/
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * No /random/. Not the bare route, not the taxonomy ones, not the author one.
 *
 * @see https://make.wordpress.org/core/2026/11/05/your-content-is-going-to-get-more-random/
 */
add_filter( 'wp_enable_random_content_redirect', '__return_false' );
