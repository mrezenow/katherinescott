<?php
/**
 * Plugin Name:       KS Travel Collection
 * Description:       Destinations, experiences, the enquiry form, social links and search-engine structured data for Katherine Scott Travel Collection. Kept separate from the theme so content survives a redesign.
 * Version:           0.12.0
 * Requires at least: 6.5
 * Requires PHP:      7.4
 * Author:            Katherine Scott Travel Collection
 * License:           GPL-2.0-or-later
 * Text Domain:       ks-private-travel
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

define( 'KSPT_FILE', __FILE__ );
define( 'KSPT_DIR', plugin_dir_path( __FILE__ ) );

require_once KSPT_DIR . 'includes/settings.php';
require_once KSPT_DIR . 'includes/content-types.php';
require_once KSPT_DIR . 'includes/external-images.php';
require_once KSPT_DIR . 'includes/shortcodes.php';
require_once KSPT_DIR . 'includes/enquiries.php';
require_once KSPT_DIR . 'includes/enquiry-retention.php';
require_once KSPT_DIR . 'includes/testimonials.php';
require_once KSPT_DIR . 'includes/seo.php';
require_once KSPT_DIR . 'includes/search-listings.php';
require_once KSPT_DIR . 'includes/lean-head.php';
require_once KSPT_DIR . 'includes/starter-content.php';
require_once KSPT_DIR . 'includes/site-update.php';

register_activation_hook(
	__FILE__,
	function () {
		kspt_register_content_types();
		flush_rewrite_rules();
	}
);
register_deactivation_hook(
	__FILE__,
	function () {
		wp_clear_scheduled_hook( 'kspt_enquiry_retention' );
		flush_rewrite_rules();
	}
);
