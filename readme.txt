=== Microsoft MAI Cost Calculator ===

Contributors: aimonitorbrand
Tags: microsoft mai, ai calculator, ai pricing, ai agents,
      token pricing

Requires at least: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0

License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Interactive Microsoft MAI model pricing and monthly
AI operating cost estimator.


== Description ==

Microsoft MAI Cost Calculator is an independent WordPress
plugin developed by AI Monitor Brand.

The plugin enables developers, businesses and website
visitors to estimate the direct model consumption costs
of Microsoft MAI-powered applications.

The calculator supports:

* Monthly AI task estimation.
* Model requests per task.
* Input token calculations.
* Output token calculations.
* Cached input pricing.
* Monthly operating cost estimates.
* Annualized operating cost estimates.
* Cost per AI task.
* Monthly token consumption.
* Visual cost distribution.
* Configurable model pricing.
* Responsive desktop and mobile layout.
* Multiple shortcode instances.
* Configurable customer acquisition section.


== Supported Models ==

Version 1.0.0 includes the following pricing configurations:

* MAI Thinking 1 - Microsoft Foundry.
* MAI Code 2 - GitHub Promotional.
* MAI Code 2 - GitHub Standard.
* MAI Code 2 Flash - GitHub Promotional.
* MAI Code 2 Flash - GitHub Standard.
* MAI Code 1.1 Flash - GitHub Copilot.

The administrator can modify pricing values and enable
or disable individual model configurations.

Pricing reference for initial defaults:
December 3, 2026.

All prices are expressed in USD per million tokens.

GitHub Copilot model prices must not be interpreted
as standalone Microsoft Foundry API prices.


== Installation ==

1. Download the plugin ZIP file.
2. Open the WordPress administration dashboard.
3. Navigate to Plugins > Add New Plugin.
4. Select Upload Plugin.
5. Upload the plugin ZIP file.
6. Install and activate the plugin.
7. Navigate to Settings > MAI Cost Calculator.
8. Verify model pricing and contact page settings.
9. Add the calculator shortcode to a page or article.
10. Publish and test the page.


== Shortcode ==

Default shortcode:

[mai_cost_calculator]


== Shortcode Parameters ==

title
    Calculator title.

tasks
    Monthly AI tasks.
    Default: 10000

calls
    Model requests per task.
    Default: 3

input
    Total input tokens per request.
    Default: 5000

output
    Billable output tokens per request.
    Default: 2000

cache
    Eligible cached input percentage.
    Default: 0

model
    Default model pricing configuration.
    Default: thinking1

show_cta
    Display customer acquisition section.
    Values: yes or no.
    Default: administrator setting.


== Model Identifiers ==

thinking1
code2_promo
code2_standard
code2_flash_promo
code2_flash_standard
code11_flash


== Shortcode Examples ==

[mai_cost_calculator]

[mai_cost_calculator model="code2_flash_promo"]

[mai_cost_calculator tasks="100000" calls="5"]

[mai_cost_calculator input="10000" output="3000"]

[mai_cost_calculator show_cta="no"]

[mai_cost_calculator title="AI Agent Cost Calculator"]


== Frequently Asked Questions ==

= Does the plugin require a Microsoft MAI API key? =

No. All calculations are performed locally in the
visitor's web browser.


= Does the plugin require an Azure subscription? =

No. The plugin does not communicate with Microsoft
Foundry or any model inference service.


= Can I change model pricing? =

Yes. Navigate to:

Settings > MAI Cost Calculator


= Does the plugin automatically update prices? =

No. Model prices are maintained by the website
administrator.


= Does the plugin automatically switch promotional pricing? =

No. Promotional and standard pricing are separate
selectable configurations.

The administrator should disable expired promotions
when appropriate.


= Does the plugin require jQuery? =

No. The calculator uses native JavaScript.


= Does the plugin create database tables? =

No. Settings are stored using the standard
WordPress Options API.


= Can I use multiple calculators on one page? =

Yes. Each shortcode receives a unique instance ID.


= Can I customize the call-to-action section? =

Yes. Its title, description, button and destination
URL can be configured through the administration page.


= Does the plugin collect visitor information? =

The plugin itself does not store calculator inputs,
create tracking cookies or send calculations to
an external service.

Other WordPress components may implement their own
analytics or tracking.


= Are calculated costs guaranteed? =

No. All costs are illustrative estimates.

Actual expenses depend on model consumption,
billing platform, subscription conditions and
additional application expenses.


== Development ==

The plugin uses:

* PHP.
* WordPress Settings API.
* WordPress Shortcode API.
* Native JavaScript.
* CSS Grid.
* Responsive CSS.
* WordPress Options API.

No external JavaScript or CSS libraries are required.


== Changelog ==

= 1.0.0 =

* Initial implementation.
* Six Microsoft MAI pricing configurations.
* Monthly and annual cost estimator.
* Cached token pricing.
* Model pricing administration.
* Visual cost distribution.
* Monthly token consumption.
* Multiple shortcode instances.
* Configurable call-to-action section.
* Input validation.
* Responsive design.


== Upgrade Notice ==

= 1.0.0 =

Initial release.


== Data Retention ==

Plugin settings remain in the WordPress options table
after deactivation or removal.

Stored option names:

ambc_model_pricing
ambc_settings


== Disclaimer ==

Microsoft MAI Cost Calculator is an independent tool.

AI Monitor Brand is not affiliated with, endorsed by,
or sponsored by Microsoft Corporation.

Microsoft MAI, Microsoft Foundry, GitHub Copilot and
associated trademarks belong to their respective owners.

Pricing and model availability are subject to change.

Website:
https://aimonitorbrand.com/