<?php
/**
 * Plugin Name:       Kaddora Internal Linking SEO Optimizer
 * Description:       AI-powered internal linking optimizer for WordPress.
 * Version:           1.0.0
 * Author:            Kaddora Tech
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kaddora-internal-linking-optimizer
 * Domain Path:       /languages
 *
 * @package KaddoraInternalLinkingOptimizer
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin version.
 */
define( 'KADDORA_ILO_VERSION', '1.0.0' );

/**
 * Plugin file.
 */
define( 'KADDORA_ILO_FILE', __FILE__ );

/**
 * Plugin path.
 */
define( 'KADDORA_ILO_PATH', plugin_dir_path( __FILE__ ) );

/**
 * Plugin URL.
 */
define( 'KADDORA_ILO_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin basename.
 */
define( 'KADDORA_ILO_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Include core files.
 */
require_once KADDORA_ILO_PATH . 'includes/Core/Activator.php';
require_once KADDORA_ILO_PATH . 'includes/Core/Deactivator.php';
require_once KADDORA_ILO_PATH . 'includes/Core/Loader.php';
require_once KADDORA_ILO_PATH . 'includes/Core/Plugin.php';

/**
 * Run plugin activation tasks.
 *
 * @return void
 */
function kaddora_ilo_activate() {
	if ( class_exists( '\Kaddora\ILO\Core\Activator' ) ) {
		\Kaddora\ILO\Core\Activator::activate();
	}
}
register_activation_hook( __FILE__, 'kaddora_ilo_activate' );

/**
 * Run plugin deactivation tasks.
 *
 * @return void
 */
function kaddora_ilo_deactivate() {
	if ( class_exists( '\Kaddora\ILO\Core\Deactivator' ) ) {
		\Kaddora\ILO\Core\Deactivator::deactivate();
	}
}
register_deactivation_hook( __FILE__, 'kaddora_ilo_deactivate' );

/**
 * Initialize the plugin.
 *
 * @return void
 */
function kaddora_ilo_run() {
	if ( class_exists( '\Kaddora\ILO\Core\Plugin' ) ) {
		$plugin = new \Kaddora\ILO\Core\Plugin();
		$plugin->run();
	}
}
kaddora_ilo_run();