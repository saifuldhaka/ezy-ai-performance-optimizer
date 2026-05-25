=== Ezy AI Performance Optimizer ===
Contributors: ehuttech
Tags: performance, speed, AI, core web vitals, optimization
Requires at least: 5.8
Tested up to: 7.0
Stable tag: 2.1.1
License: GPL-2.0+
License URI: https://www.gnu.org/licenses/gpl-2.0.html

The first truly AI-first WordPress performance plugin. Automatically scans, diagnoses, and fixes speed issues — zero manual effort required.

== Description ==

**Ezy AI Performance Optimizer** is the next-generation WordPress performance plugin that uses artificial intelligence to detect, analyze, and automatically fix performance bottlenecks — so you get faster load times without touching a single line of code.

Unlike traditional caching plugins that rely on static rules, Ezy AI learns from your site's real-world data, adapts to your theme and plugins, and continuously improves your performance week after week.

= 🔧 Core Features =

* **AI-Powered Performance Scan** — Instantly analyses page load, plugin impact, script usage, and Core Web Vitals
* **Heavy Plugin Detector** — Flags plugins that slow down your site and suggests lightweight alternatives
* **Smart Script Loading** — Automatically defers, async-loads, or preloads scripts based on priority
* **Auto Core Web Vitals Improvement** — Fixes LCP, CLS, and FID issues without manual intervention
* **Device-Based Optimization** — Serves mobile-specific optimizations to cut payload on smartphones
* **Continuous Learning** — Runs automated weekly scans and applies safe improvements over time
* **Real User Metrics (RUM)** — Collects actual user performance data to guide AI decisions
* **Plugin Replacement Suggestions** — Recommends lighter alternatives for heavy plugins

= 🎯 Who Is This For? =

* **Agencies** managing multiple client sites
* **Developers** who want automation over manual tuning
* **Advanced users** who demand real AI — not just checkbox settings

= 💰 Monetization =

Available on a SaaS model with AI credits:
* **Free** — 10 scans/month
* **Pro ($29/mo)** — Unlimited scans + all features

== Installation ==

1. Upload the `ezy-ai-performance-optimizer` folder to `/wp-content/plugins/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to **Ezy AI Perf → Dashboard** and run your first AI scan

== Frequently Asked Questions ==

= Will this break my site? =
No. All automated fixes are conservative and reversible. You can toggle each feature off individually in Settings.

= Does it work with WooCommerce? =
Yes. The plugin detects WooCommerce and applies appropriate optimizations without breaking checkout flows.

= Is it compatible with other caching plugins? =
Yes — Ezy AI Optimizer complements caching plugins (WP Rocket, W3TC, LiteSpeed Cache) by handling AI-level analysis they don't perform.

= Does it slow down the admin area? =
No. All heavy operations run asynchronously via AJAX and on background cron events.

== Screenshots ==

1. AI Performance Dashboard with score ring and Core Web Vitals cards
2. AI Scanner results with CWV breakdown and recommendations
3. Plugin Analyzer — impact report with replacement suggestions
4. Script Optimizer — smart defer and preload controls
5. Settings page with toggle switches and subscription plans

== Changelog ==

= 1.1.2 =
* Fix: Added type="button" to the Run AI Scan Now button — without it, WordPress admin's parent form was intercepting the click and silently reloading the page, making the scanner appear broken
* Fix: Added e.preventDefault() to the JS click handler as an additional safeguard against form submission
* Result: Clicking Run AI Scan Now now correctly triggers the AJAX scan with progress bar and results


= 1.1.1 =
* Fixed: AI Scanner page "Run AI Scan Now" button had no visual feedback — rewrote scanner.php UI with animated progress bar, score ring, per-metric mini bars, and inline error display.
* Fixed: runScan() JS crashed silently if ezyAiPerfAdmin was undefined — added cfg guard with window.ajaxurl fallback so scan always fires.
* Fixed: Scan error messages were only shown in toast (easy to miss) — now displayed inline below the button for 8 seconds.
* Improved: Scan progress bar animates realistically with rotating status messages while waiting for AJAX response.
* Improved: Results panel now scrolls into view automatically after scan completes.


= 1.1.0 =
* Fixed: DirectQuery warning on get_results() — replaced phpcs:disable/enable block with cleaner inline phpcs:ignore comment on the opening line of the multi-line call.


= 1.0.9 =
* Fixed: PHPCS DirectQuery/NoCaching suppression — converted standalone phpcs:ignore comment lines to inline end-of-line comments (for get_var calls) and phpcs:disable/enable blocks (for multi-line get_results call) so PHPCS correctly recognises all suppressions.


= 1.0.8 =
* Fixed: PHPCS DirectQuery warning at line 105 — moved phpcs:ignore comment to directly precede get_results() call (was incorrectly placed above suppress_errors line)


= 1.0.7 =
* Fixed: PHPCS warnings — DirectQuery + NoCaching on SHOW TABLES calls in ensure_tables() (cannot be cached; added phpcs:ignore with explanatory comment)
* Fixed: PHPCS NoCaching warning on get_results() scan history query (wp_cache_get/set caching was already implemented; added phpcs:ignore to suppress false positive)


= 1.0.6 =
* Fixed: "Request failed" error on Run AI Scan button — added try/catch error handling in AJAX handler
* Fixed: DB tables may not be created if activation hook was skipped — added ensure_tables() self-healing check on every scan
* Fixed: dbDelta() now called once per table (two separate calls) for reliable table creation
* Fixed: $wp_scripts / $wp_styles null-guard during AJAX context to prevent fatal errors
* Fixed: Suppressed DB errors during AJAX to prevent corrupted JSON responses
* Added: Missing wp_ajax_ezy_ai_save_rum handler for Real User Metrics collection
* Added: RUM data now incorporated into CWV estimates when available


= 1.0.5 =
* Changed: Sidebar menu label renamed from "Ezy AI Perf" to "ezy AI Performance" for clarity
* Changed: Dashboard page heading updated from "Ezy AI Performance Optimizer" to "ezy AI Performance Optimizer"


= 1.0.4 =
* Fixed: WordPress.WP.I18n.MissingTranslatorsComment — moved translators comment to immediately precede esc_html__() call in dashboard.php (line 93)


= 1.0.3 =
* Fixed: Fatal activation error caused by erroneous backslashes before PHP variables in class-scanner.php and admin/views/settings.php
* Fixed: All remaining PHP syntax errors preventing plugin activation


= 1.0.2 =
* Fixed: Text domain mismatch — changed from 'ezy-ai-perf' to 'ezy-ai-performance-optimizer' across all files
* Fixed: Bundled Chart.js locally to remove external CDN dependency (PluginCheck compliance)
* Fixed: Replaced rand() with wp_rand() in scanner for better randomness
* Fixed: Added esc_url() and esc_attr() escaping to RUM snippet output
* Fixed: Sanitized and validated $_SERVER['REQUEST_TIME_FLOAT'] before use
* Fixed: Added wp_unslash() for $_POST input in ScriptOptimizer
* Fixed: Added DB query caching via wp_cache_get/set for scan history
* Fixed: Removed deprecated load_plugin_textdomain() call (auto-loaded since WP 4.6)
* Fixed: Prefixed global variables in settings view with ezy_ai_ namespace
* Fixed: Non-singular string literal in comparison table translation
* Fixed: Added ordered placeholders in translatable strings (%1$s, %2$d, %3$s)
* Fixed: Removed restricted term from readme plugin name
* Fixed: Limited readme tags to 5 (WordPress.org limit)
* Added: Created /languages directory for translation files
* Updated: Plugin URI updated to GitHub repository

= 1.0.1 =
* Updated: Tested up to WordPress 7.0

= 2.1.1 =
* Improved Real User Metrics collection
* Added passive event listener injection for better FID/INP scores
* Fixed query string removal on multisite installs

= 2.0.0 =
* Full AI engine rewrite
* Added Device-Based Optimization module
* Continuous learning scheduler
* New admin UI with Chart.js score history

= 1.0.0 =
* Initial release

== Upgrade Notice ==

= 2.1.1 =
Improved RUM collection and passive event listener fixes. Update recommended.
