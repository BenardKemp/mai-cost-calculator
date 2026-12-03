<?php
/**
 * Plugin Name: Microsoft MAI Cost Calculator
 * Plugin URI: https://aimonitorbrand.com/
 * Description: Interactive Microsoft MAI token pricing
 *              and monthly AI cost estimator.
 * Version: 1.0.0
 * Author: AI Monitor Brand
 * Author URI: https://aimonitorbrand.com/
 * License: GPL-2.0-or-later
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: mai-cost-calculator
 */

if (!defined('ABSPATH')) {
    exit;
}

define('AMBC_VERSION', '1.0.0');
define('AMBC_FILE', __FILE__);
define('AMBC_PATH', plugin_dir_path(__FILE__));
define('AMBC_URL', plugin_dir_url(__FILE__));

/*
 * Load plugin modules.
 */

require_once AMBC_PATH . 'includes/model-pricing.php';
require_once AMBC_PATH . 'includes/shortcode.php';

if (is_admin()) {
    require_once AMBC_PATH . 'includes/admin-settings.php';
}

/*
 * Load frontend assets.
 *
 * Version 1 loads these lightweight assets globally
 * to support shortcodes in pages, widgets and templates.
 */

function ambc_enqueue_assets() {

    wp_enqueue_style(
        'ambc-calculator',
        AMBC_URL . 'assets/css/calculator.css',
        array(),
        AMBC_VERSION
    );

    wp_enqueue_script(
        'ambc-calculator',
        AMBC_URL . 'assets/js/calculator.js',
        array(),
        AMBC_VERSION,
        true
    );

}

add_action(
    'wp_enqueue_scripts',
    'ambc_enqueue_assets'
);

/*
 * Add plugin settings link.
 */

function ambc_plugin_settings_link($links) {

    $url = admin_url(
        'options-general.php?page=ambc-settings'
    );

    $settings_link = sprintf(
        '<a href="%s">%s</a>',
        esc_url($url),
        esc_html__('Settings', 'mai-cost-calculator')
    );

    array_unshift($links, $settings_link);

    return $links;

}

add_filter(
    'plugin_action_links_' . plugin_basename(__FILE__),
    'ambc_plugin_settings_link'
);