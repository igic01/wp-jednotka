<?php
/**
 * Plugin Name: wp-jednotka
 * Description: Custom Elementor Free widgets for the Jednotka website.
 * Version: 0.41.1
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Requires Plugins: elementor
 * Text Domain: jednotka-elementor
 * License: GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

define( 'JEDNOTKA_ELEMENTOR_VERSION', '0.41.1' );
define( 'JEDNOTKA_ELEMENTOR_PATH', plugin_dir_path( __FILE__ ) );
define( 'JEDNOTKA_ELEMENTOR_URL', plugin_dir_url( __FILE__ ) );

require_once JEDNOTKA_ELEMENTOR_PATH . 'includes/class-plugin.php';
require_once JEDNOTKA_ELEMENTOR_PATH . 'includes/class-company.php';
require_once JEDNOTKA_ELEMENTOR_PATH . 'includes/class-blog-visibility.php';
require_once JEDNOTKA_ELEMENTOR_PATH . 'includes/class-seo.php';
require_once JEDNOTKA_ELEMENTOR_PATH . 'includes/class-privacy-page.php';
require_once JEDNOTKA_ELEMENTOR_PATH . 'includes/class-page-transition.php';
require_once JEDNOTKA_ELEMENTOR_PATH . 'includes/class-services-layout.php';
require_once JEDNOTKA_ELEMENTOR_PATH . 'includes/class-contact-page.php';

add_action( 'plugins_loaded', array( '\Jednotka\Elementor\Plugin', 'init' ) );
\Jednotka\Elementor\Seo::init();
\Jednotka\Elementor\Privacy_Page::init();
\Jednotka\Elementor\Page_Transition::init();
\Jednotka\Elementor\Services_Layout::init();
\Jednotka\Elementor\Contact_Page::init();
