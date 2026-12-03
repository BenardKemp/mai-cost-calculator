/**
 * Microsoft MAI Cost Calculator
 * Version: 1.0.0
 * AI Monitor Brand
 */

(function () {

    "use strict";

    const ONE_MILLION = 1000000;

    /*
     * Format currency values.
     */

    function formatCurrency(value, decimals = 2) {

        return new Intl.NumberFormat("en-US", {

            style: "currency",

            currency: "USD",

            minimumFractionDigits: decimals,

            maximumFractionDigits: decimals

        }).format(value);

    }

    /*
     * Format token pricing without losing
     * small cached-input values.
     */

    function formatRate(value) {

        if (value === null || value === undefined) {

            return "N/A";

        }

        return new Intl.NumberFormat("en-US", {

            style: "currency",

            currency: "USD",

            minimumFractionDigits: 2,

            maximumFractionDigits: 6

        }).format(value);

    }

    /*
     * Format integer values.
     */

    function formatNumber(value) {

        return new Intl.NumberFormat("en-US", {

            maximumFractionDigits: 0

        }).format(value);

    }

    /*
     * Validate pricing received from WordPress.
     */

    function isValidRate(value) {

        return (

            typeof value === "number"

            && Number.isFinite(value)

            && value >= 0

            && value <= 1000000

        );

    }

    function validateModel(model) {

        return (

            model

            && typeof model.name === "string"

            && typeof model.platform === "string"

            && isValidRate(model.input)

            && isValidRate(model.output)

            && (

                model.cached === null

                || isValidRate(model.cached)

            )

        );

    }

    /*
     * Initialize a single calculator instance.
     */

    function initializeCalculator(root) {

        if (root.dataset.ambcInitialized === "true") {

            return;

        }

        root.dataset.ambcInitialized = "true";

        /*
         * Instance-scoped element selectors.
         */

        const field = name => root.querySelector(

            '[data-field="' + name + '"]'

        );

        const result = name => root.querySelector(

            '[data-result="' + name + '"]'

        );

        const bar = name => root.querySelector(

            '[data-bar="' + name + '"]'

        );

        const cacheSection = root.querySelector(

            '[data-section="cache"]'

        );

        /*
         * Update displayed text safely.
         */

        function setResult(name, value) {

            const element = result(name);

            if (element) {

                element.textContent = value;

            }

        }

        /*
         * Display validation errors.
         */

        function showError(message) {

            const element = result("error");

            if (element) {

                element.textContent = message;

                element.hidden = false;

            }

        }

        function clearError() {

            const element = result("error");

            if (element) {

                element.textContent = "";

                element.hidden = true;

            }

        }

        /*
         * Clear numerical results when input is invalid.
         */

        function clearResults() {

            const names = [

                "monthly",

                "annual",

                "task-cost",

                "requests",

                "input-cost",

                "cache-cost",

                "output-cost",

                "total-input",

                "total-cache",

                "total-output"

            ];

            names.forEach(name => {

                setResult(name, "—");

            });

            ["input", "cache", "output"].forEach(name => {

                const element = bar(name);

                if (element) {

                    element.style.width = "0%";

                }

            });

        }

        /*
         * Load model prices.
         */

        let models;

        try {

            models = JSON.parse(

                root.dataset.ambcModels || "{}"

            );

            if (

                !models

                || typeof models !== "object"

                || Array.isArray(models)

                || Object.keys(models).length === 0

            ) {

                throw new Error("Missing model pricing");

            }

        } catch (error) {

            showError(

                "Model pricing could not be loaded. "

                + "Please contact the website administrator."

            );

            return;

        }

        /*
         * Preserve the shortcode's original values.
         */

        const initialValues = {};

        root.querySelectorAll("[data-field]").forEach(

            element => {

                initialValues[element.dataset.field] =

                    element.value;

            }

        );

        /*
         * Read and validate numeric fields.
         */

        function readNumber(name) {

            const element = field(name);

            const rawValue = element.value.trim();

            const value = Number(rawValue);

            const minimum = Number(element.min || 0);

            const maximum = Number(

                element.max || Number.MAX_SAFE_INTEGER

            );

            if (

                rawValue === ""

                || !Number.isFinite(value)

                || !Number.isInteger(value)

                || value < minimum

                || value > maximum

            ) {

                element.setAttribute(

                    "aria-invalid",

                    "true"

                );

                throw new Error(

                    "Please enter valid whole numbers "

                    + "within the permitted ranges."

                );

            }

            element.removeAttribute("aria-invalid");

            return value;

        }

        /*
         * Calculate all model operating costs.
         */

        function calculate() {

            clearError();

            try {

                /*
                 * Model configuration.
                 */

                const modelKey = field("model").value;

                if (

                    !Object.prototype.hasOwnProperty.call(

                        models,

                        modelKey

                    )

                ) {

                    throw new Error(

                        "Please select a valid Microsoft MAI model."

                    );

                }

                const model = models[modelKey];

                if (!validateModel(model)) {

                    throw new Error(

                        "Invalid model pricing configuration."

                    );

                }

                /*
                 * Update displayed token pricing.
                 */

                setResult(

                    "input-rate",

                    formatRate(model.input)

                );

                setResult(

                    "cache-rate",

                    formatRate(model.cached)

                );

                setResult(

                    "output-rate",

                    formatRate(model.output)

                );

                /*
                 * Display or hide cached pricing.
                 */

                const supportsCaching = model.cached !== null;

                cacheSection.hidden = !supportsCaching;

                field("cache").disabled = !supportsCaching;

                if (!supportsCaching) {

                    field("cache").removeAttribute("aria-invalid");

                }

                /*
                 * Display model-specific notes.
                 */

                let note = model.note || "";

                if (model.platform === "GitHub Copilot") {

                    note +=

                        " GitHub Copilot model rates are not "

                        + "standalone Foundry API rates.";

                }

                setResult("model-note", note.trim());

                /*
                 * Read workload configuration.
                 */

                const tasks = readNumber("tasks");

                const calls = readNumber("calls");

                const input = readNumber("input");

                const output = readNumber("output");

                const cachePercent = supportsCaching

                    ? readNumber("cache")

                    : 0;

                /*
                 * Monthly token consumption.
                 */

                const monthlyRequests = tasks * calls;

                const totalInput =

                    monthlyRequests * input;

                const totalOutput =

                    monthlyRequests * output;

                if (

                    !Number.isSafeInteger(monthlyRequests)

                    || !Number.isSafeInteger(totalInput)

                    || !Number.isSafeInteger(totalOutput)

                ) {

                    throw new Error(

                        "The workload exceeds the calculator's "

                        + "numeric precision limit. "

                        + "Please enter smaller values."

                    );

                }

                /*
                 * Calculate cached input.
                 *
                 * Input tokens include cached tokens.
                 * Do not charge both rates for the same token.
                 */

                const cachedInput = Math.round(

                    totalInput * (cachePercent / 100)

                );

                const uncachedInput =

                    totalInput - cachedInput;

                /*
                 * Direct model expenses.
                 */

                const inputCost =

                    uncachedInput / ONE_MILLION

                    * model.input;

                const cacheCost =

                    cachedInput / ONE_MILLION

                    * (model.cached ?? 0);

                const outputCost =

                    totalOutput / ONE_MILLION

                    * model.output;

                const monthlyCost =

                    inputCost

                    + cacheCost

                    + outputCost;

                const annualCost = monthlyCost * 12;

                const taskCost = monthlyCost / tasks;

                /*
                 * Validate calculated results.
                 */

                if (

                    !Number.isFinite(monthlyCost)

                    || !Number.isFinite(annualCost)

                    || !Number.isFinite(taskCost)

                ) {

                    throw new Error(

                        "The workload could not be calculated."

                    );

                }

                /*
                 * Update result cards.
                 */

                setResult(

                    "monthly",

                    formatCurrency(monthlyCost)

                );

                setResult(

                    "annual",

                    formatCurrency(annualCost)

                );

                setResult(

                    "task-cost",

                    formatCurrency(taskCost, 6)

                );

                setResult(

                    "requests",

                    formatNumber(monthlyRequests)

                );

                /*
                 * Update cost breakdown.
                 */

                setResult(

                    "input-cost",

                    formatCurrency(inputCost)

                );

                setResult(

                    "cache-cost",

                    formatCurrency(cacheCost)

                );

                setResult(

                    "output-cost",

                    formatCurrency(outputCost)

                );

                /*
                 * Update token consumption.
                 */

                setResult(

                    "total-input",

                    formatNumber(totalInput)

                );

                setResult(

                    "total-cache",

                    formatNumber(cachedInput)

                );

                setResult(

                    "total-output",

                    formatNumber(totalOutput)

                );

                /*
                 * Update cost distribution chart.
                 */

                const costs = {

                    input: inputCost,

                    cache: cacheCost,

                    output: outputCost

                };

                Object.keys(costs).forEach(name => {

                    const element = bar(name);

                    const percentage = monthlyCost > 0

                        ? costs[name] / monthlyCost * 100

                        : 0;

                    if (element) {

                        element.style.width =

                            percentage + "%";

                    }

                });

            } catch (error) {

                clearResults();

                showError(

                    error instanceof Error

                        ? error.message

                        : "Unable to calculate the estimated cost."

                );

            }

        }

        /*
         * Reset calculator to its shortcode defaults.
         */

        function resetCalculator() {

            Object.keys(initialValues).forEach(name => {

                const element = field(name);

                if (element) {

                    element.value = initialValues[name];

                    element.removeAttribute("aria-invalid");

                }

            });

            calculate();

        }

        /*
         * Register input events.
         */

        root.querySelectorAll("[data-field]").forEach(

            element => {

                element.addEventListener(

                    "input",

                    calculate

                );

                element.addEventListener(

                    "change",

                    calculate

                );

            }

        );

        /*
         * Register reset button.
         */

        const resetButton = root.querySelector(

            '[data-action="reset"]'

        );

        if (resetButton) {

            resetButton.addEventListener(

                "click",

                resetCalculator

            );

        }

        /*
         * Perform initial calculation.
         */

        calculate();

    }

    /*
     * Initialize every calculator on the page.
     */

    function initializeAllCalculators() {

        document.querySelectorAll(

            ".ambc-calculator"

        ).forEach(initializeCalculator);

    }

    /*
     * Start when DOM is available.
     */

    if (document.readyState === "loading") {

        document.addEventListener(

            "DOMContentLoaded",

            initializeAllCalculators

        );

    } else {

        initializeAllCalculators();

    }

})();