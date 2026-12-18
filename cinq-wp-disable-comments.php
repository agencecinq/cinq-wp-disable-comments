<?php
/**
 * Plugin Name: CINQ Disable Comments
 * Plugin URI: https://github.com/agencecinq/cinq-wp-disable-comments
 * Description: Turns comments and pings off on every post type, hides existing comments, and removes the Comments menu, toolbar item and feed link. No settings screen.
 * Version: 1.0.0
 * Author: CINQ
 * Author URI: https://agencecinq.com/
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * License: MIT
 * License URI: https://opensource.org/licenses/MIT
 * Text Domain: cinq-wp-disable-comments
 *
 * @package CinqWpDisableComments
 */

defined( 'ABSPATH' ) || exit;

/*
 * Closed everywhere, existing posts included: wp-comments-post.php and
 * XML-RPC pingbacks check these filters before accepting anything.
 */
add_filter( 'comments_open', '__return_false' );
add_filter( 'pings_open', '__return_false' );

/*
 * Comments already stored stay in the database but no longer reach the
 * theme: neither the list nor the count.
 */
add_filter( 'comments_array', '__return_empty_array' );
add_filter( 'get_comments_number', '__return_zero' );

add_filter( 'feed_links_show_comments_feed', '__return_false' );

add_action( 'init', 'cinq_wp_disable_comments_remove_post_type_supports', 100 );

/**
 * Remove comments and trackbacks from every post type that supports them.
 *
 * Late on `init`, so post types registered by the theme and other plugins
 * are covered.
 *
 * @return void
 */
function cinq_wp_disable_comments_remove_post_type_supports(): void {
	foreach ( array( 'comments', 'trackbacks' ) as $feature ) {
		foreach ( get_post_types_by_support( $feature ) as $post_type ) {
			remove_post_type_support( $post_type, $feature );
		}
	}
}

add_action( 'admin_menu', 'cinq_wp_disable_comments_remove_menu_page' );

/**
 * Remove the Comments menu.
 *
 * @return void
 */
function cinq_wp_disable_comments_remove_menu_page(): void {
	remove_menu_page( 'edit-comments.php' );
}

add_action( 'add_admin_bar_menus', 'cinq_wp_disable_comments_remove_admin_bar_menu' );

/**
 * Remove the Comments item from the toolbar.
 *
 * @return void
 */
function cinq_wp_disable_comments_remove_admin_bar_menu(): void {
	remove_action( 'admin_bar_menu', 'wp_admin_bar_comments_menu', 60 );
}
