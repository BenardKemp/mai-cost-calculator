![GitHub Release](https://img.shields.io/github/v/release/BenardKemp/mai-cost-calculator)
![GitHub Downloads](https://img.shields.io/github/downloads/BenardKemp/mai-cost-calculator/total)
![GitHub Stars](https://img.shields.io/github/stars/BenardKemp/mai-cost-calculator)
![GitHub Issues](https://img.shields.io/github/issues/BenardKemp/mai-cost-calculator)


# Microsoft MAI Cost Calculator

![Version](https://img.shields.io/badge/version-1.0.0-blue)
![WordPress](https://img.shields.io/badge/WordPress-6.4%2B-21759B)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E)
![Status](https://img.shields.io/badge/status-active-brightgreen)
![Microsoft MAI](https://img.shields.io/badge/Microsoft-MAI-0078D4)

A free, lightweight WordPress plugin for estimating the monthly
and annual model consumption costs of Microsoft MAI-powered
applications, intelligent AI agents, agentic software engineering
and enterprise automation solutions.

Developed and maintained by **AI Monitor Brand**.


## Download Latest Release

Download the Microsoft MAI Cost Calculator WordPress
plugin directly from GitHub.

[Download Microsoft MAI Cost Calculator](https://github.com/BenardKemp/mai-cost-calculator/releases/latest)

Install the plugin through your WordPress administration
dashboard and activate it.

Add the following shortcode to any page or article:

`[mai_cost_calculator]`


## Live Demonstration

Try the Microsoft MAI Cost Calculator directly on our website:

**[Launch Microsoft MAI API Cost Calculator](https://aimonitorbrand.com/microsoft-mai-api-cost-calculator/)**

No registration, Microsoft account, Azure subscription or API key
is required to use the calculator.

## Table of Contents

- [Overview](#overview)
- [Key Features](#key-features)
- [Supported Microsoft MAI Models](#supported-microsoft-mai-models)
- [System Requirements](#system-requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Shortcode Usage](#shortcode-usage)
- [Calculation Methodology](#calculation-methodology)
- [Practical Example](#practical-example)
- [Business Use Cases](#business-use-cases)
- [Plugin Architecture](#plugin-architecture)
- [Technology Stack](#technology-stack)
- [Security and Privacy](#security-and-privacy)
- [Testing](#testing)
- [Development Roadmap](#development-roadmap)
- [Contributing](#contributing)
- [License](#license)
- [Author](#author)
- [Disclaimer](#disclaimer)

## Overview

Microsoft MAI foundation models can support a wide range of
artificial intelligence applications, including advanced reasoning,
software development, intelligent AI agents and automated
business workflows.

Understanding model consumption costs is an important part of
designing commercially sustainable AI applications.

The Microsoft MAI Cost Calculator enables developers, software
architects, IT consultants and business decision-makers to estimate
direct model expenses before implementing an AI solution.

The calculator considers:

- Monthly AI tasks.
- Model requests per task.
- Input token consumption.
- Output token consumption.
- Eligible cached input tokens.
- Model-specific token pricing.
- Billing platform.

All calculations are performed locally in the visitor's browser.

The plugin does not communicate with Microsoft MAI models,
Microsoft Foundry or external inference APIs.

## Key Features

### Interactive Cost Estimation

- Real-time monthly model cost calculation.
- Annualized model cost estimation.
- Cost per AI task.
- Monthly model request estimation.
- Input and output token consumption.
- Cached input token calculations.
- Visual cost distribution.
- Instant recalculation when parameters change.
- Reset calculator functionality.

### Microsoft MAI Model Support

- Multiple model pricing configurations.
- Microsoft Foundry pricing configurations.
- GitHub Copilot pricing configurations.
- Promotional and standard pricing.
- Configurable cached token rates.
- Model-specific pricing notes.

### WordPress Integration

- Native WordPress shortcode.
- WordPress administration settings page.
- Support for multiple calculators on one page.
- Configurable shortcode parameters.
- Responsive desktop and mobile layout.
- Compatibility with standard WordPress themes.
- No external JavaScript libraries.
- No custom database tables.

### Administration

- Enable or disable individual model configurations.
- Modify input token pricing.
- Modify cached input token pricing.
- Modify output token pricing.
- Maintain pricing reference dates.
- Configure model-specific pricing notes.
- Customize customer acquisition content.

### Privacy

- Browser-based calculations.
- No Microsoft MAI API key required.
- No visitor calculator inputs stored.
- No external inference requests.
- No tracking cookies created by the plugin.

## Supported Microsoft MAI Models

Version 1.0.0 includes the following predefined pricing
configurations:

| Model | Billing Platform | Configuration |
|---|---|---|
| MAI Thinking 1 | Microsoft Foundry | Starting rates |
| MAI Code 2 | GitHub Copilot | Promotional |
| MAI Code 2 | GitHub Copilot | Standard |
| MAI Code 2 Flash | GitHub Copilot | Promotional |
| MAI Code 2 Flash | GitHub Copilot | Standard |
| MAI Code 1.1 Flash | GitHub Copilot | Standard |

Model pricing is maintained centrally and can be modified
through the WordPress administration interface.

All predefined model prices are expressed in USD per
one million tokens.

The initial pricing reference date in version 1.0.0
is December 3, 2026.

**Important:** GitHub Copilot model rates must not be interpreted
as standalone Microsoft Foundry API rates.

Promotional pricing configurations do not expire automatically.
Administrators are responsible for reviewing current pricing
and disabling expired promotional configurations.

### Official Pricing Resources

- [Microsoft Foundry Model Pricing](https://azure.microsoft.com/en-us/pricing/details/ai-foundry-models/microsoft/)
- [GitHub Copilot Models and Pricing](https://docs.github.com/en/copilot/reference/copilot-billing/models-and-pricing)
- [Microsoft AI](https://microsoft.ai/)
- [Microsoft Foundry Documentation](https://learn.microsoft.com/en-us/azure/foundry/)

## System Requirements

| Component | Minimum Requirement |
|---|---|
| WordPress | 6.4 or later |
| PHP | 7.4 or later |
| Database | Existing WordPress MySQL or MariaDB database |
| Browser | Modern JavaScript-enabled browser |
| External libraries | None |
| Microsoft API key | Not required |
| Azure subscription | Not required |

The WordPress and PHP versions listed above are the declared
minimum requirements. Compatibility should be verified within
your specific hosting environment.

A currently supported PHP version is recommended for
production installations.

## Installation

### Method 1: WordPress Plugin Upload

1. Download the repository source code from GitHub.
2. Extract the downloaded ZIP archive.
3. Rename the extracted folder to `mai-cost-calculator`.
4. Verify that `mai-cost-calculator.php` is directly inside
   the plugin folder.
5. Compress the plugin folder into a new ZIP archive.
6. Log in to your WordPress administration dashboard.
7. Navigate to **Plugins > Add New Plugin**.
8. Select **Upload Plugin**.
9. Upload the plugin ZIP archive.
10. Select **Install Now**.
11. Activate the plugin.

The expected archive structure is:

    mai-cost-calculator.zip
    └── mai-cost-calculator/
        ├── mai-cost-calculator.php
        ├── readme.txt
        ├── README.md
        ├── LICENSE
        ├── assets/
        ├── includes/
        └── templates/

Ensure that ZIP archive paths use standard forward slashes.

Incorrect archive paths or unnecessary nested directories
may cause WordPress installation or activation errors.

### Method 2: Manual Installation

Clone the GitHub repository:

    git clone https://github.com/BenardKemp/mai-cost-calculator.git

Upload the complete plugin directory to:

    /wp-content/plugins/mai-cost-calculator/

The main plugin file should be located at:

    /wp-content/plugins/mai-cost-calculator/mai-cost-calculator.php

Navigate to:

    WordPress Dashboard > Plugins > Installed Plugins

Locate **Microsoft MAI Cost Calculator** and select **Activate**.

## Configuration

After activating the plugin, navigate to:

    WordPress Dashboard > Settings > MAI Cost Calculator

The administration interface allows you to manage:

### Model Pricing

- Model availability.
- Input token pricing.
- Cached input token pricing.
- Output token pricing.
- Model-specific pricing notes.
- Pricing reference date.

Leave the cached input price empty when cached pricing
is unavailable for a particular model.

Enter zero only when eligible cached input is genuinely free.

### Customer Acquisition Settings

The optional customer acquisition section supports:

- Display or hide call-to-action.
- Custom heading.
- Custom description.
- Button text.
- Contact page URL.

The administrator can customize this section to match
the branding and commercial services of the website.

Select **Save Calculator Settings** to apply your changes.

## Shortcode Usage

The calculator can be inserted into any WordPress page or
article using the following shortcode:

    [mai_cost_calculator]

In the WordPress Gutenberg editor:

1. Add a Shortcode block.
2. Insert the shortcode.
3. Save or publish the page.

### Available Shortcode Parameters

| Parameter | Default | Description |
|---|---|---|
| title | Microsoft MAI Monthly Cost Estimator | Calculator heading |
| tasks | 10000 | Monthly AI tasks |
| calls | 3 | Model requests per task |
| input | 5000 | Input tokens per request |
| output | 2000 | Billable output tokens per request |
| cache | 0 | Eligible cached input percentage |
| model | thinking1 | Default model configuration |
| show_cta | Admin setting | Display customer acquisition section |

### Model Identifiers

| Identifier | Model |
|---|---|
| thinking1 | MAI Thinking 1 |
| code2_promo | MAI Code 2 Promotional |
| code2_standard | MAI Code 2 Standard |
| code2_flash_promo | MAI Code 2 Flash Promotional |
| code2_flash_standard | MAI Code 2 Flash Standard |
| code11_flash | MAI Code 1.1 Flash |

### Default Calculator

    [mai_cost_calculator]

### MAI Code 2 Calculator

    [mai_cost_calculator model="code2_promo"]

### MAI Code 2 Flash Calculator

    [mai_cost_calculator model="code2_flash_promo"]

### Enterprise Workload Calculator

    [mai_cost_calculator tasks="100000" calls="5" input="10000" output="3000"]

### Calculator With Cached Input

    [mai_cost_calculator model="code2_flash_promo" cache="50"]

### Calculator Without Customer Acquisition Section

    [mai_cost_calculator show_cta="no"]

### Customized AI Agent Calculator

    [mai_cost_calculator title="Microsoft MAI Agent Cost Estimator" tasks="50000" calls="10"]

This example customizes the existing model cost estimator.
It does not provide a separate agent orchestration cost engine.

Multiple shortcode instances can be placed on the same page.

Each calculator operates independently and receives a unique
HTML instance identifier.

## Calculation Methodology

The calculator estimates direct AI model consumption expenses
using token-based pricing.

### Step 1: Monthly Model Requests

    Monthly Model Requests =
        Monthly AI Tasks × Model Requests per Task

### Step 2: Monthly Input Tokens

    Monthly Input Tokens =
        Monthly Model Requests × Input Tokens per Request

### Step 3: Monthly Output Tokens

    Monthly Output Tokens =
        Monthly Model Requests × Output Tokens per Request

### Step 4: Cached Input Tokens

    Cached Input Tokens =
        Round(Monthly Input Tokens × Cache Percentage / 100)

### Step 5: Uncached Input Tokens

    Uncached Input Tokens =
        Monthly Input Tokens - Cached Input Tokens

### Step 6: Input Token Costs

    Input Cost =
        (Uncached Input Tokens / 1,000,000) × Input Price

### Step 7: Cached Input Token Costs

    Cached Input Cost =
        (Cached Input Tokens / 1,000,000) × Cached Input Price

### Step 8: Output Token Costs

    Output Cost =
        (Monthly Output Tokens / 1,000,000) × Output Price

### Step 9: Total Monthly Costs

    Monthly Model Cost =
        Input Cost + Cached Input Cost + Output Cost

### Step 10: Annualized Costs

    Annualized Model Cost =
        Monthly Model Cost × 12

### Step 11: Cost per AI Task

    Cost per AI Task =
        Monthly Model Cost / Monthly AI Tasks

Annualized expenses assume unchanged pricing and workload
consumption throughout the year.

When cached input pricing is not configured for a model,
all input tokens are calculated at the regular input rate.

## Practical Example

Consider a business implementing an intelligent AI agent
with the following monthly workload.

### Workload Configuration

| Parameter | Value |
|---|---:|
| Monthly AI tasks | 10,000 |
| Model requests per task | 3 |
| Input tokens per request | 5,000 |
| Output tokens per request | 2,000 |
| Eligible cached input | 0% |

### Monthly Consumption

| Consumption | Value |
|---|---:|
| Model requests | 30,000 |
| Input tokens | 150,000,000 |
| Output tokens | 60,000,000 |
| Total tokens | 210,000,000 |

Assume illustrative model pricing of:

- Input: $2.00 per million tokens.
- Output: $8.00 per million tokens.

### Estimated Results

| Cost Component | Estimated Cost |
|---|---:|
| Monthly input cost | $300.00 |
| Monthly output cost | $480.00 |
| Monthly model cost | $780.00 |
| Annualized model cost | $9,360.00 |
| Cost per AI task | $0.078 |

The example demonstrates how developers and business
decision-makers can translate technical token consumption
into estimated financial operating costs.

These estimates do not constitute an official commercial
pricing quotation.

## Business Use Cases

The Microsoft MAI Cost Calculator can support project planning
across a wide range of artificial intelligence applications.

| Application | Example |
|---|---|
| Agentic AI | Intelligent multi-step business workflows |
| AI Agents | Autonomous and semi-autonomous software agents |
| Agentic Coding | AI-powered code generation and debugging |
| Software Engineering | Repository analysis and automated testing |
| Customer Support | AI-powered customer service applications |
| Enterprise Automation | Repetitive business process automation |
| Knowledge Management | Enterprise knowledge assistants |
| RAG Applications | Retrieval-augmented generation |
| Document Analysis | Document extraction and summarization |
| Business Intelligence | Automated business reporting |
| Research Automation | AI-powered research workflows |
| Proof of Concept | Initial AI project feasibility assessment |

The calculator is particularly useful during the early stages
of AI application development, when operating budgets and
technical architecture are being evaluated.

## Plugin Architecture

The Microsoft MAI Cost Calculator uses a modular architecture
that separates plugin initialization, model pricing,
administration, presentation and calculation logic.

### Directory Structure

    mai-cost-calculator/
    │
    ├── mai-cost-calculator.php
    ├── README.md
    ├── readme.txt
    ├── LICENSE
    │
    ├── assets/
    │   ├── css/
    │   │   └── calculator.css
    │   │
    │   └── js/
    │       └── calculator.js
    │
    ├── includes/
    │   ├── admin-settings.php
    │   ├── shortcode.php
    │   └── model-pricing.php
    │
    └── templates/
        └── calculator.php

### File Responsibilities

| File | Responsibility |
|---|---|
| mai-cost-calculator.php | Plugin initialization and asset loading |
| model-pricing.php | Central model pricing configuration |
| admin-settings.php | WordPress administration interface |
| shortcode.php | Shortcode registration and configuration |
| calculator.php | Frontend HTML template |
| calculator.css | Responsive visual design |
| calculator.js | Client-side calculation engine |
| readme.txt | WordPress plugin documentation |
| README.md | GitHub repository documentation |

### Application Flow

```mermaid
flowchart TD
    A[WordPress Plugin Initialization]
    A --> B[Model Pricing Configuration]
    A --> C[Administration Settings]
    A --> D[Shortcode Registration]
    C --> E[WordPress Options Database]
    E --> B
    B --> F[Calculator Template]
    D --> F
    F --> G[JavaScript Calculation Engine]
    G --> H[Monthly Cost Estimation]
    G --> I[Annual Cost Estimation]
    G --> J[Token Consumption]
    G --> K[Cost Distribution]
    H --> L[Interactive Frontend]
    I --> L
    J --> L
    K --> L
```

### Database Storage

The plugin uses the native WordPress Options API.

No additional database tables are created.

The following WordPress option names are used:

| Option | Description |
|---|---|
| ambc_model_pricing | Model prices and availability |
| ambc_settings | General settings and customer acquisition configuration |

These settings remain stored in WordPress after plugin
deactivation or removal.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP | WordPress backend development |
| JavaScript | Client-side calculation engine |
| HTML5 | Calculator interface |
| CSS3 | Responsive visual design |
| CSS Grid | Calculator layout |
| CSS Container Queries | Responsive component sizing |
| WordPress Settings API | Administration configuration |
| WordPress Shortcode API | Frontend integration |
| WordPress Options API | Configuration storage |
| Git | Source code version control |
| GitHub | Source code repository |

The plugin does not require jQuery, React, Vue.js, Node.js
at runtime or external frontend frameworks.

## Security and Privacy

The plugin is designed to operate without external AI
inference services.

Security-related implementation features include:

- WordPress administrator capability checks.
- WordPress Settings API nonce handling.
- Administrator input sanitization.
- HTML output escaping.
- Numeric pricing validation.
- Client-side workload validation.
- Instance-scoped JavaScript selectors.
- Protection against direct PHP file execution.

The plugin does not:

- Store visitor calculator inputs.
- Require Microsoft credentials.
- Require API authentication.
- Send calculation data to an external AI service.
- Create tracking cookies.
- Require an external database.

Other WordPress plugins, hosting services or website
analytics tools may independently collect visitor information.

These implementation features do not constitute a formal
security audit or a guarantee of application security.

## Testing

### PHP Syntax Validation

Validate PHP files before deploying a new release.

Linux:

    find . -name "*.php" -exec php -l {} \;

Windows PowerShell:

    Get-ChildItem -Recurse -Filter *.php |
        ForEach-Object {
            php -l $_.FullName
        }

### JavaScript Syntax Validation

    node --check assets/js/calculator.js

### Functional Test Checklist

- [ ] Plugin installs successfully.
- [ ] Plugin activates without PHP errors.
- [ ] Administration settings page is accessible.
- [ ] Model pricing can be updated and saved.
- [ ] Disabled models are removed from the calculator.
- [ ] Default shortcode renders correctly.
- [ ] Monthly cost calculations are correct.
- [ ] Annualized cost calculations are correct.
- [ ] Cached token calculations are correct.
- [ ] Invalid numeric inputs are rejected.
- [ ] Empty input fields display validation errors.
- [ ] Zero-token workloads calculate correctly.
- [ ] Reset functionality restores shortcode defaults.
- [ ] Multiple calculators operate independently.
- [ ] Calculator adapts to mobile devices.
- [ ] Customer acquisition button uses the configured URL.
- [ ] Browser console contains no JavaScript errors.

### Release Verification

Version 1.0.0 has been installed and activated on
AIMonitorBrand.com.

The corrected distribution archive has undergone PHP
and JavaScript syntax validation.

Full compatibility and functional acceptance testing
should be completed before broader production deployment.

## Development Roadmap

The long-term objective is to develop a comprehensive
Microsoft MAI Developer Tools platform for businesses,
software engineers and AI application developers.

| Version | Planned Functionality | Status |
|---|---|---|
| 1.0.0 | Microsoft MAI Monthly Cost Calculator | Published |
| 1.1.0 | USD and EUR currency support | Planned |
| 1.2.0 | Model comparison calculator | Planned |
| 1.3.0 | CSV export and printable reports | Planned |
| 1.4.0 | Microsoft MAI Agent Cost Calculator | Planned |
| 1.5.0 | Microsoft MAI ROI Calculator | Planned |
| 1.6.0 | Microsoft Phi Hardware Calculator | Planned |
| 1.7.0 | Hybrid AI Cost Calculator | Planned |
| 1.8.0 | Microsoft MAI RAG Cost Calculator | Planned |
| 1.9.0 | Image Generation Cost Calculator | Planned |
| 2.0.0 | Complete Microsoft MAI Developer Tools platform | Planned |

The roadmap represents development objectives and may
change based on technical requirements, user feedback
and Microsoft MAI model availability.

## Frequently Asked Questions

### Is the Microsoft MAI Cost Calculator free?

Yes. The calculator is available free of charge.

### Do I need a Microsoft MAI API key?

No. All calculations are performed in the visitor's browser.

### Does the plugin require Microsoft Foundry?

No. The plugin estimates model expenses without connecting
to Microsoft Foundry.

### Can I update model pricing?

Yes. Model prices can be modified through the WordPress
administration interface.

### Does pricing update automatically?

No. Model pricing is maintained manually by the
website administrator.

### Can I calculate the expenses of an AI agent?

Yes. Specify the number of tasks, model requests per task
and estimated token consumption.

Version 1.0.0 estimates model consumption only, rather than
the total cost of agent orchestration and infrastructure.

### Can I compare model costs?

Yes. Select different models while maintaining identical
workload parameters.

A dedicated side-by-side comparison interface is planned
for a future release.

### Does the plugin calculate total application costs?

No. The calculator focuses on direct model consumption.

Additional costs may include:

- Cloud hosting.
- Database infrastructure.
- Vector databases.
- External API services.
- Software development.
- Application maintenance.
- Security and monitoring.
- Subscription fees.
- Taxes.

### Can I use multiple calculators on one page?

Yes. Each calculator instance operates independently.

## Contributing

Contributions, suggestions and technical feedback are welcome.

Potential contribution areas include:

- Bug fixes.
- Calculation accuracy.
- User interface improvements.
- Accessibility.
- WordPress compatibility.
- Model pricing configurations.
- Cost optimization features.
- Additional calculator functionality.
- Automated testing.
- Technical documentation.

### Contribution Workflow

1. Fork the repository.
2. Create a feature branch.
3. Implement your changes.
4. Validate PHP and JavaScript syntax.
5. Test changes in a WordPress environment.
6. Commit your changes.
7. Submit a pull request.

Example:

    git checkout -b feature/calculator-improvement
    git add .
    git commit -m "Improve calculator functionality"
    git push origin feature/calculator-improvement

### Reporting Issues

Report bugs and feature requests through:

[GitHub Issues](https://github.com/BenardKemp/mai-cost-calculator/issues)

When reporting a problem, include:

- WordPress version.
- PHP version.
- Plugin version.
- Browser version.
- Description of the issue.
- Steps to reproduce the issue.
- Expected behavior.
- Actual behavior.
- Relevant screenshots or error messages.

Do not include passwords, API keys, access tokens
or other confidential information.

## License

The current repository contains an Apache License 2.0
license file, while the WordPress plugin header and
readme.txt declare GPL-2.0-or-later.

These licensing declarations require reconciliation by
the repository maintainer.

Refer to the repository's LICENSE file and obtain
clarification from the maintainer before redistribution.

## Author

**Ben Kemp**

Founder of AI Monitor Brand.

An experienced IT professional and software developer
with more than 35 years of experience in information
technology, software engineering, technical consulting
and business applications.

AI Monitor Brand focuses on Microsoft MAI technology,
intelligent AI agents, agentic software engineering,
custom AI application development and enterprise
business automation.

### Website

[AI Monitor Brand](https://aimonitorbrand.com/)

### GitHub

[BenardKemp](https://github.com/BenardKemp)

### Live Calculator

[Microsoft MAI API Cost Calculator](https://aimonitorbrand.com/microsoft-mai-api-cost-calculator/)

## Microsoft MAI Development Services

AI Monitor Brand provides specialized development
and consultancy services for businesses exploring
Microsoft MAI technology.

### Microsoft MAI Consulting

Identify AI opportunities, evaluate technical feasibility,
select foundation models and develop practical AI
implementation strategies.

### Microsoft MAI Application Development

Develop custom AI-powered applications, API integrations,
enterprise software and intelligent business solutions.

### Microsoft MAI Agents and Automation

Implement intelligent AI agents and automated workflows
designed to improve productivity and operational efficiency.

Learn more at:

[AI Monitor Brand](https://aimonitorbrand.com/)

## Disclaimer

Microsoft MAI Cost Calculator is an independent
software development project.

AI Monitor Brand is not affiliated with, endorsed by,
or sponsored by Microsoft Corporation.

Microsoft MAI, Microsoft Foundry, GitHub Copilot
and associated trademarks belong to their
respective owners.

Model pricing, availability, promotional periods and
billing conditions are subject to change.

The calculator provides illustrative financial estimates
and does not constitute an official Microsoft or GitHub
pricing quotation.

Always consult official provider documentation before
making commercial or technical commitments.

---

Developed by **[AI Monitor Brand](https://aimonitorbrand.com/)**

Building practical AI solutions with Microsoft MAI.

