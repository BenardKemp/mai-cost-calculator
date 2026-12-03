<?php
/**
 * Microsoft MAI calculator shortcode.
 */

if (!defined('ABSPATH')) {
    exit;
}

/*
 * Render the calculator.
 */

function ambc_render_shortcode($atts = array()) {

    $settings = ambc_get_settings();

    $atts = shortcode_atts(
        array(
            'title' => 'Microsoft MAI Monthly Cost Estimator',

            'tasks' => 10000,

            'calls' => 3,

            'input' => 5000,

            'output' => 2000,

            'cache' => 0,

            'model' => 'thinking1',

            'show_cta' => $settings['show_cta']
                ? 'yes'
                : 'no'
        ),
        $atts,
        'mai_cost_calculator'
    );

    $models = ambc_get_model_pricing(true);

    if (empty($models)) {

        return '<p>'
            . esc_html__(
                'The Microsoft MAI calculator is temporarily unavailable.',
                'mai-cost-calculator'
            )
            . '</p>';

    }

    /*
     * Generate unique instance ID.
     */

    $instance_id = wp_unique_id('ambc-calculator-');

    /*
     * Validate shortcode defaults.
     */

    $title = sanitize_text_field($atts['title']);

    $tasks = max(
        1,
        min(1000000000, absint($atts['tasks']))
    );

    $calls = max(
        1,
        min(1000, absint($atts['calls']))
    );

    $input = min(
        100000000,
        absint($atts['input'])
    );

    $output = min(
        100000000,
        absint($atts['output'])
    );

    $cache = min(
        100,
        absint($atts['cache'])
    );

    $default_model = sanitize_key(
        $atts['model']
    );

    if (!isset($models[$default_model])) {

        $default_model = array_key_first($models);

    }

    $show_cta = (
        strtolower((string) $atts['show_cta']) === 'yes'
    );

    /*
     * Render template and return its HTML.
     */

    ob_start();

    include AMBC_PATH . 'templates/calculator.php';

    return ob_get_clean();

}

/*
 * Register shortcode.
 */

function ambc_register_shortcode() {

    add_shortcode(
        'mai_cost_calculator',
        'ambc_render_shortcode'
    );

}

add_action(
    'init',
    'ambc_register_shortcode'
);