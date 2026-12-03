<?php
/**
 * Microsoft MAI model pricing configuration.
 */

if (!defined('ABSPATH')) {
    exit;
}

/*
 * Default model pricing.
 */

function ambc_default_model_pricing() {

    return array(

        'thinking1' => array(
            'name'     => 'MAI Thinking 1',
            'platform' => 'Microsoft Foundry',
            'input'    => 2.00,
            'cached'   => null,
            'output'   => 8.00,
            'enabled'  => true,
            'note'     => 'Announced Foundry starting rates. '
                        . 'Cached input pricing is not included.'
        ),

        'code2_promo' => array(
            'name'     => 'MAI Code 2 - Promotional',
            'platform' => 'GitHub Copilot',
            'input'    => 0.50,
            'cached'   => 0.025,
            'output'   => 2.50,
            'enabled'  => true,
            'note'     => 'Promotional pricing before May 17, 2027.'
        ),

        'code2_standard' => array(
            'name'     => 'MAI Code 2 - Standard',
            'platform' => 'GitHub Copilot',
            'input'    => 1.00,
            'cached'   => 0.05,
            'output'   => 5.00,
            'enabled'  => true,
            'note'     => 'Announced standard pricing from May 17, 2027.'
        ),

        'code2_flash_promo' => array(
            'name'     => 'MAI Code 2 Flash - Promotional',
            'platform' => 'GitHub Copilot',
            'input'    => 0.05,
            'cached'   => 0.005,
            'output'   => 0.25,
            'enabled'  => true,
            'note'     => 'Promotional pricing before May 17, 2027.'
        ),

        'code2_flash_standard' => array(
            'name'     => 'MAI Code 2 Flash - Standard',
            'platform' => 'GitHub Copilot',
            'input'    => 0.10,
            'cached'   => 0.01,
            'output'   => 0.50,
            'enabled'  => true,
            'note'     => 'Announced standard pricing from May 17, 2027.'
        ),

        'code11_flash' => array(
            'name'     => 'MAI Code 1.1 Flash',
            'platform' => 'GitHub Copilot',
            'input'    => 0.20,
            'cached'   => 0.02,
            'output'   => 1.20,
            'enabled'  => true,
            'note'     => 'Published GitHub Copilot model rates.'
        )

    );

}

/*
 * Default plugin settings.
 */

function ambc_default_settings() {

    return array(
        'pricing_date' => '2026-12-03',

        'cta_title' => 'Planning a Microsoft MAI Project?',

        'cta_text' => 'We help businesses develop custom AI '
                    . 'applications, intelligent agents and '
                    . 'automated workflows using Microsoft MAI.',

        'cta_button' => 'Discuss Your Microsoft MAI Project',

        'cta_url' => home_url('/contact/'),

        'show_cta' => true
    );

}

/*
 * Retrieve stored plugin settings.
 */

function ambc_get_settings() {

    $saved = get_option(
        'ambc_settings',
        array()
    );

    if (!is_array($saved)) {
        $saved = array();
    }

    return wp_parse_args(
        $saved,
        ambc_default_settings()
    );

}

/*
 * Retrieve current model pricing.
 *
 * Administrator-defined values override defaults.
 */

function ambc_get_model_pricing($enabled_only = true) {

    $defaults = ambc_default_model_pricing();

    $saved = get_option(
        'ambc_model_pricing',
        array()
    );

    if (!is_array($saved)) {
        $saved = array();
    }

    $models = array();

    foreach ($defaults as $key => $default) {

        $override = isset($saved[$key])
            && is_array($saved[$key])
            ? $saved[$key]
            : array();

        $model = wp_parse_args(
            $override,
            $default
        );

        if ($enabled_only && empty($model['enabled'])) {
            continue;
        }

        $models[$key] = $model;

    }

    return $models;

}