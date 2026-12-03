<?php
/**
 * Plugin Name: WP Staff Profiles
 * Plugin URI: https://duellingpixels.com
 * Description: Gutenberg blocks for displaying staff profile cards and team galleries with photo, position, bio, skills, experience, and social links. The details come from WordPress user profiles.
 * Version: 1.3.3
 * Author: Duelling Pixels
 * Author URI: https://duellingpixels.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wp-staff-profiles
 * Domain Path: /languages
 * Requires at least: 6.0
 * Tested up to: 6.7
 * Requires PHP: 7.4
 */

defined( 'ABSPATH' ) || exit;

define( 'WSP_PLUGIN_FILE', __FILE__ );
define( 'WSP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'WSP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'WSP_VERSION', '1.3.3' );

if ( ! class_exists( 'WP_Staff_Profiles' ) ) {
	require_once WSP_PLUGIN_DIR . 'includes/class-wp-staff-profiles.php';
}

function wsp_init() {
	$plugin = WP_Staff_Profiles::get_instance();
	$plugin->init();
}
add_action( 'plugins_loaded', 'wsp_init' );

register_activation_hook( __FILE__, array( 'WP_Staff_Profiles', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'WP_Staff_Profiles', 'deactivate' ) );
