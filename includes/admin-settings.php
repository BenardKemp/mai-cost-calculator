<?php
/**
 * WordPress administrator settings.
 */

if (!defined('ABSPATH')) {
    exit;
}

/*
 * Register administration menu.
 */

function ambc_admin_menu() {

    add_options_page(
        'Microsoft MAI Cost Calculator',
        'MAI Cost Calculator',
        'manage_options',
        'ambc-settings',
        'ambc_render_settings_page'
    );

}

add_action(
    'admin_menu',
    'ambc_admin_menu'
);

/*
 * Register plugin settings.
 */

function ambc_register_settings() {

    register_setting(
        'ambc_settings_group',
        'ambc_model_pricing',
        array(
            'type'              => 'array',
            'sanitize_callback' => 'ambc_sanitize_model_pricing',
            'default'           => ambc_default_model_pricing()
        )
    );

    register_setting(
        'ambc_settings_group',
        'ambc_settings',
        array(
            'type'              => 'array',
            'sanitize_callback' => 'ambc_sanitize_settings',
            'default'           => ambc_default_settings()
        )
    );

}

add_action(
    'admin_init',
    'ambc_register_settings'
);

/*
 * Validate numeric pricing values.
 */

function ambc_sanitize_price($value, $fallback) {

    if (
        !is_numeric($value)
        || !is_finite((float) $value)
        || (float) $value < 0
        || (float) $value > 1000000
    ) {
        return $fallback;
    }

    return round(
        (float) $value,
        6
    );

}

/*
 * Sanitize model pricing.
 */

function ambc_sanitize_model_pricing($input) {

    $defaults = ambc_default_model_pricing();
    $previous = ambc_get_model_pricing(false);

    if (!is_array($input)) {
        return $previous;
    }

    $clean = array();

    foreach ($defaults as $key => $default) {

        $row = isset($input[$key])
            && is_array($input[$key])
            ? $input[$key]
            : array();

        $old = $previous[$key];

        $cached = array_key_exists('cached', $row)
            ? $row['cached']
            : $old['cached'];

        $clean[$key] = array(

            'name' => $default['name'],

            'platform' => $default['platform'],

            'input' => ambc_sanitize_price(
                $row['input'] ?? $old['input'],
                $old['input']
            ),

            'cached' => (
                $cached === ''
                || $cached === null
            )
                ? null
                : ambc_sanitize_price(
                    $cached,
                    $old['cached']
                ),

            'output' => ambc_sanitize_price(
                $row['output'] ?? $old['output'],
                $old['output']
            ),

            'enabled' => !empty($row['enabled']),

            'note' => sanitize_textarea_field(
                $row['note'] ?? $old['note']
            )

        );

    }

    return $clean;

}

/*
 * Sanitize general settings.
 */

function ambc_sanitize_settings($input) {

    $defaults = ambc_default_settings();
    $previous = ambc_get_settings();

    if (!is_array($input)) {
        return $previous;
    }

    $pricing_date = sanitize_text_field(
        $input['pricing_date'] ?? $defaults['pricing_date']
    );

    $valid_date = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $pricing_date
    );

    if (
        !$valid_date
        || $valid_date->format('Y-m-d') !== $pricing_date
    ) {
        $pricing_date = $previous['pricing_date'];
    }

    return array(

        'pricing_date' => $pricing_date,

        'cta_title' => sanitize_text_field(
            $input['cta_title'] ?? $defaults['cta_title']
        ),

        'cta_text' => sanitize_textarea_field(
            $input['cta_text'] ?? $defaults['cta_text']
        ),

        'cta_button' => sanitize_text_field(
            $input['cta_button'] ?? $defaults['cta_button']
        ),

        'cta_url' => esc_url_raw(
            $input['cta_url'] ?? $defaults['cta_url'],
            array('http', 'https')
        ),

        'show_cta' => !empty($input['show_cta'])

    );

}

/*
 * Render administration page.
 */

function ambc_render_settings_page() {

    if (!current_user_can('manage_options')) {
        return;
    }

    $models = ambc_get_model_pricing(false);
    $settings = ambc_get_settings();

    ?>

    <div class="wrap">

        <h1>Microsoft MAI Cost Calculator</h1>

        <p>
            Configure model pricing and calculator settings.
            All prices are expressed in USD per million tokens.
        </p>

        <p>
            Plugin version:
            <strong>
                <?php echo esc_html(AMBC_VERSION); ?>
            </strong>
        </p>

        <?php settings_errors(); ?>

        <form method="post" action="options.php">

            <?php
            settings_fields('ambc_settings_group');
            ?>

            <h2>Microsoft MAI Model Pricing</h2>

            <div style="overflow-x:auto;">

                <table class="widefat striped">

                    <thead>
                        <tr>
                            <th scope="col">Enabled</th>
                            <th scope="col">Model</th>
                            <th scope="col">Platform</th>
                            <th scope="col">Input ($)</th>
                            <th scope="col">Cached ($)</th>
                            <th scope="col">Output ($)</th>
                            <th scope="col">Pricing Note</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($models as $key => $model) :

                        $field = 'ambc_model_pricing['
                            . $key . ']';

                    ?>

                        <tr>

                            <td>

                                <input
                                    type="hidden"
                                    name="<?php echo esc_attr($field . '[enabled]'); ?>"
                                    value="0"
                                >

                                <input
                                    type="checkbox"
                                    name="<?php echo esc_attr($field . '[enabled]'); ?>"
                                    value="1"
                                    aria-label="<?php echo esc_attr('Enable ' . $model['name']); ?>"
                                    <?php checked($model['enabled'], true); ?>
                                >

                            </td>

                            <td>
                                <strong>
                                    <?php echo esc_html($model['name']); ?>
                                </strong>
                            </td>

                            <td>
                                <?php echo esc_html($model['platform']); ?>
                            </td>

                            <?php foreach (array('input', 'cached', 'output') as $type) : ?>

                                <td>

                                    <input
                                        type="number"
                                        name="<?php echo esc_attr($field . '[' . $type . ']'); ?>"
                                        value="<?php echo esc_attr($model[$type] ?? ''); ?>"
                                        min="0"
                                        max="1000000"
                                        step="0.000001"
                                        style="width:100px;"
                                        aria-label="<?php echo esc_attr($model['name'] . ' ' . $type . ' price'); ?>"
                                        <?php if ($type !== 'cached') : ?>
                                            required
                                        <?php endif; ?>
                                    >

                                </td>

                            <?php endforeach; ?>

                            <td>

                                <textarea
                                    name="<?php echo esc_attr($field . '[note]'); ?>"
                                    rows="3"
                                    style="width:100%; min-width:180px;"
                                    aria-label="<?php echo esc_attr($model['name'] . ' pricing note'); ?>"
                                ><?php echo esc_textarea($model['note']); ?></textarea>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <p class="description">
                Leave the cached-input price empty when
                cached-input pricing is unavailable.
                Enter zero only when eligible cached input
                is genuinely free.
            </p>

            <h2>Pricing Reference</h2>

            <table class="form-table">

                <tr>

                    <th scope="row">
                        <label for="ambc-pricing-date">
                            Pricing Reference Date
                        </label>
                    </th>

                    <td>

                        <input
                            id="ambc-pricing-date"
                            type="date"
                            name="ambc_settings[pricing_date]"
                            value="<?php echo esc_attr($settings['pricing_date']); ?>"
                            required
                        >

                        <p class="description">
                            Update this date whenever model
                            prices have been reviewed.
                        </p>

                    </td>

                </tr>

            </table>

            <h2>Customer Acquisition Settings</h2>

            <table class="form-table">

                <tr>

                    <th scope="row">
                        Display Call to Action
                    </th>

                    <td>

                        <label>

                            <input
                                type="checkbox"
                                name="ambc_settings[show_cta]"
                                value="1"
                                <?php checked($settings['show_cta'], true); ?>
                            >

                            Show contact section below calculator

                        </label>

                    </td>

                </tr>

                <tr>

                    <th scope="row">
                        <label for="ambc-cta-title">
                            CTA Title
                        </label>
                    </th>

                    <td>

                        <input
                            id="ambc-cta-title"
                            type="text"
                            class="regular-text"
                            name="ambc_settings[cta_title]"
                            value="<?php echo esc_attr($settings['cta_title']); ?>"
                        >

                    </td>

                </tr>

                <tr>

                    <th scope="row">
                        <label for="ambc-cta-text">
                            CTA Description
                        </label>
                    </th>

                    <td>

                        <textarea
                            id="ambc-cta-text"
                            name="ambc_settings[cta_text]"
                            rows="4"
                            class="large-text"
                        ><?php echo esc_textarea($settings['cta_text']); ?></textarea>

                    </td>

                </tr>

                <tr>

                    <th scope="row">
                        <label for="ambc-cta-button">
                            Button Text
                        </label>
                    </th>

                    <td>

                        <input
                            id="ambc-cta-button"
                            type="text"
                            class="regular-text"
                            name="ambc_settings[cta_button]"
                            value="<?php echo esc_attr($settings['cta_button']); ?>"
                        >

                    </td>

                </tr>

                <tr>

                    <th scope="row">
                        <label for="ambc-cta-url">
                            Contact Page URL
                        </label>
                    </th>

                    <td>

                        <input
                            id="ambc-cta-url"
                            type="url"
                            class="large-text"
                            name="ambc_settings[cta_url]"
                            value="<?php echo esc_attr($settings['cta_url']); ?>"
                        >

                    </td>

                </tr>

            </table>

            <?php submit_button('Save Calculator Settings'); ?>

        </form>

        <hr>

        <h2>WordPress Shortcode</h2>

        <p>
            Insert the following shortcode into any
            WordPress page or article:
        </p>

        <input
            type="text"
            class="regular-text"
            value="[mai_cost_calculator]"
            readonly
            onclick="this.select();"
            aria-label="Calculator shortcode"
        >

        <h2>Official Pricing Sources</h2>

        <p>
            <a
                href="https://azure.microsoft.com/en-us/pricing/details/ai-foundry-models/microsoft/"
                target="_blank"
                rel="noopener noreferrer"
            >
                Microsoft Foundry Pricing
            </a>
        </p>

        <p>
            <a
                href="https://docs.github.com/en/copilot/reference/copilot-billing/models-and-pricing"
                target="_blank"
                rel="noopener noreferrer"
            >
                GitHub Copilot Model Pricing
            </a>
        </p>

        <p class="description">
            GitHub Copilot model rates should not be
            interpreted as standalone Foundry API rates.
        </p>

    </div>

    <?php

}