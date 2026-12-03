<?php
/**
 * Frontend calculator template.
 */

if (!defined('ABSPATH')) {
    exit;
}

$model_json = wp_json_encode($models);

?>

<section
    id="<?php echo esc_attr($instance_id); ?>"
    class="ambc-calculator"
    data-ambc-models="<?php echo esc_attr($model_json); ?>"
    aria-labelledby="<?php echo esc_attr($instance_id . '-title'); ?>"
>

    <header class="ambc-header">

        <div class="ambc-eyebrow">
            AI MONITOR BRAND | FREE AI TOOLS
        </div>

        <h2
            id="<?php echo esc_attr($instance_id . '-title'); ?>"
            class="ambc-title"
        >
            <?php echo esc_html($title); ?>
        </h2>

        <p class="ambc-intro">
            Estimate the monthly operating costs of your
            Microsoft MAI applications and intelligent AI agents.
        </p>

    </header>

    <div class="ambc-layout">

        <div class="ambc-controls">

            <div class="ambc-section-title">
                Workload Configuration
            </div>

            <div class="ambc-field">

                <label for="<?php echo esc_attr($instance_id . '-model'); ?>">
                    Microsoft MAI Model
                </label>

                <select
                    id="<?php echo esc_attr($instance_id . '-model'); ?>"
                    data-field="model"
                >

                    <?php foreach ($models as $key => $model) : ?>

                        <option
                            value="<?php echo esc_attr($key); ?>"
                            <?php selected($default_model, $key); ?>
                        >
                            <?php
                            echo esc_html(
                                $model['name'] . ' | '
                                . $model['platform']
                            );
                            ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <small>
                    Select the model and billing platform.
                </small>

            </div>

            <div class="ambc-rate-grid">

                <div class="ambc-rate">
                    <span>Input / 1M</span>
                    <strong data-result="input-rate">—</strong>
                </div>

                <div class="ambc-rate">
                    <span>Cached / 1M</span>
                    <strong data-result="cache-rate">—</strong>
                </div>

                <div class="ambc-rate">
                    <span>Output / 1M</span>
                    <strong data-result="output-rate">—</strong>
                </div>

            </div>

            <div class="ambc-field">

                <label for="<?php echo esc_attr($instance_id . '-tasks'); ?>">
                    Monthly AI Tasks
                </label>

                <input
                    id="<?php echo esc_attr($instance_id . '-tasks'); ?>"
                    data-field="tasks"
                    type="number"
                    value="<?php echo esc_attr($tasks); ?>"
                    min="1"
                    max="1000000000"
                    step="1"
                >

                <small>
                    Number of business or development tasks per month.
                </small>

            </div>

            <div class="ambc-field">

                <label for="<?php echo esc_attr($instance_id . '-calls'); ?>">
                    Model Requests per Task
                </label>

                <input
                    id="<?php echo esc_attr($instance_id . '-calls'); ?>"
                    data-field="calls"
                    type="number"
                    value="<?php echo esc_attr($calls); ?>"
                    min="1"
                    max="1000"
                    step="1"
                >

                <small>
                    Include agent iterations and additional model calls.
                </small>

            </div>

            <div class="ambc-field">

                <label for="<?php echo esc_attr($instance_id . '-input'); ?>">
                    Input Tokens per Request
                </label>

                <input
                    id="<?php echo esc_attr($instance_id . '-input'); ?>"
                    data-field="input"
                    type="number"
                    value="<?php echo esc_attr($input); ?>"
                    min="0"
                    max="100000000"
                    step="1"
                >

                <small>
                    Include prompts, context and cached input tokens.
                </small>

            </div>

            <div class="ambc-field">

                <label for="<?php echo esc_attr($instance_id . '-output'); ?>">
                    Billable Output Tokens per Request
                </label>

                <input
                    id="<?php echo esc_attr($instance_id . '-output'); ?>"
                    data-field="output"
                    type="number"
                    value="<?php echo esc_attr($output); ?>"
                    min="0"
                    max="100000000"
                    step="1"
                >

                <small>
                    Include reasoning tokens where billable.
                </small>

            </div>

            <div
                class="ambc-field"
                data-section="cache"
                hidden
            >

                <label for="<?php echo esc_attr($instance_id . '-cache'); ?>">
                    Eligible Cached Input (%)
                </label>

                <input
                    id="<?php echo esc_attr($instance_id . '-cache'); ?>"
                    data-field="cache"
                    type="number"
                    value="<?php echo esc_attr($cache); ?>"
                    min="0"
                    max="100"
                    step="1"
                >

                <small>
                    Percentage of input eligible for cached pricing.
                </small>

            </div>

            <div class="ambc-actions">

                <button
                    type="button"
                    class="ambc-button ambc-button-secondary"
                    data-action="reset"
                >
                    Reset Calculator
                </button>

            </div>

            <p
                class="ambc-error"
                data-result="error"
                role="alert"
                hidden
            ></p>

        </div>

        <div class="ambc-results-panel">

            <div class="ambc-section-title">
                Estimated AI Operating Costs
            </div>

            <div
                class="ambc-result-grid"
                aria-live="polite"
                aria-atomic="true"
            >

                <div class="ambc-result ambc-result-primary">

                    <span>Monthly Model Cost</span>

                    <strong data-result="monthly">
                        —
                    </strong>

                    <small>USD per month</small>

                </div>

                <div class="ambc-result">

                    <span>Annualized Model Cost</span>

                    <strong data-result="annual">
                        —
                    </strong>

                    <small>USD per year</small>

                </div>

                <div class="ambc-result">

                    <span>Cost per AI Task</span>

                    <strong data-result="task-cost">
                        —
                    </strong>

                    <small>USD per task</small>

                </div>

                <div class="ambc-result">

                    <span>Monthly Model Requests</span>

                    <strong data-result="requests">
                        —
                    </strong>

                    <small>Model interactions</small>

                </div>

            </div>

            <div class="ambc-breakdown">

                <h3>Monthly Cost Breakdown</h3>

                <div
                    class="ambc-cost-bar"
                    aria-hidden="true"
                >

                    <div
                        class="ambc-bar-input"
                        data-bar="input"
                    ></div>

                    <div
                        class="ambc-bar-cache"
                        data-bar="cache"
                    ></div>

                    <div
                        class="ambc-bar-output"
                        data-bar="output"
                    ></div>

                </div>

                <div class="ambc-breakdown-row">

                    <span>
                        <i class="ambc-dot ambc-dot-input"></i>
                        Uncached Input
                    </span>

                    <strong data-result="input-cost">
                        —
                    </strong>

                </div>

                <div class="ambc-breakdown-row">

                    <span>
                        <i class="ambc-dot ambc-dot-cache"></i>
                        Cached Input
                    </span>

                    <strong data-result="cache-cost">
                        —
                    </strong>

                </div>

                <div class="ambc-breakdown-row">

                    <span>
                        <i class="ambc-dot ambc-dot-output"></i>
                        Output Tokens
                    </span>

                    <strong data-result="output-cost">
                        —
                    </strong>

                </div>

            </div>

            <div class="ambc-usage">

                <h3>Monthly Token Consumption</h3>

                <div class="ambc-breakdown-row">
                    <span>Total Input Tokens</span>
                    <strong data-result="total-input">—</strong>
                </div>

                <div class="ambc-breakdown-row">
                    <span>Cached Input Tokens</span>
                    <strong data-result="total-cache">—</strong>
                </div>

                <div class="ambc-breakdown-row">
                    <span>Total Output Tokens</span>
                    <strong data-result="total-output">—</strong>
                </div>

            </div>

            <p
                class="ambc-model-note"
                data-result="model-note"
            ></p>

        </div>

    </div>

    <noscript>

        <p class="ambc-error">
            JavaScript must be enabled to use this calculator.
        </p>

    </noscript>

    <footer class="ambc-footer">

        <p>
            <strong>Pricing reference:</strong>

            <?php echo esc_html($settings['pricing_date']); ?>
        </p>

        <p>
            Estimates are expressed in USD and exclude
            taxes, infrastructure, subscriptions, external
            services and software development expenses.
            Annualized costs assume unchanged rates.
        </p>

        <p>
            GitHub Copilot model rates are not standalone
            Microsoft Foundry API rates. Actual charges and
            subscription allowances may differ.
        </p>

        <p>

            Pricing sources:

            <a
                href="https://azure.microsoft.com/en-us/pricing/details/ai-foundry-models/microsoft/"
                target="_blank"
                rel="noopener noreferrer"
            >
                Microsoft Foundry
            </a>

            |

            <a
                href="https://docs.github.com/en/copilot/reference/copilot-billing/models-and-pricing"
                target="_blank"
                rel="noopener noreferrer"
            >
                GitHub Copilot
            </a>

        </p>

    </footer>

    <?php if ($show_cta && !empty($settings['cta_url'])) : ?>

        <div class="ambc-cta">

            <h3>
                <?php echo esc_html($settings['cta_title']); ?>
            </h3>

            <p>
                <?php echo esc_html($settings['cta_text']); ?>
            </p>

            <a
                href="<?php echo esc_url($settings['cta_url']); ?>"
                class="ambc-button ambc-button-primary"
            >
                <?php echo esc_html($settings['cta_button']); ?>
            </a>

        </div>

    <?php endif; ?>

</section>