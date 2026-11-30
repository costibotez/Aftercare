=== Aftercare ===
Contributors: costibotez
Tags: core web vitals, performance, monitoring, activity log, client reports
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.1.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Daily Core Web Vitals monitoring, a complete change ledger and performance regression alerts. Catch problems before your visitors do.

== Description ==

**Know what changed. Know what it cost. Prove what you did.**

Aftercare watches your WordPress site after launch. Every day it records your real-world Core Web Vitals; every second it records the changes made to the site. When performance regresses, it connects the two — an incident opens, an email goes out, and the incident page shows every change from the 72 hours before the regression, right next to the trend.

It is built for agencies and freelancers who maintain client sites on monthly care plans — and for any site owner who wants an answer to "why did the site just get slower?" that is based on data instead of guesswork.

= 📈 Core Web Vitals monitor =

* Daily p75 values for **LCP, INP, CLS and TTFB** from the Chrome UX Report — real field data from actual Chrome users, fetched with your own free Google API key
* Daily **Lighthouse lab checks** (mobile, median of 3 runs) through the PageSpeed Insights API with the same key: LCP, CLS, TTFB and Total Blocking Time, so sites with too little traffic for the Chrome UX Report still get data. Shown separately from field data, never mixed with it
* Optional **real-user monitoring beacon**: ~2 KB, no external libraries or services, loaded for a configurable sample of visits and aggregated to daily p75 on your own site for the pages you track
* Track the homepage plus as many other pages of your site as you like, with sparkline trends and pass / warn / fail status pills

= 💰 Performance budgets and incidents =

* Editable budgets per metric (defaults: LCP 2.5 s, INP 200 ms, CLS 0.1, TTFB 800 ms)
* A daily p75 over budget — or 20% worse than your 28-day baseline — opens an incident and emails you
* A lab reading 20% worse than the 28-day lab baseline, and worse by more than normal Lighthouse variation, opens a separate lab incident the same day it is measured
* **Re-test after every change**: 15 minutes after a plugin or theme update, plugin activation, theme switch or core update, Aftercare runs a lab check again. A bulk update produces one re-test, and an incident it opens names the changes it was re-testing
* Incidents track status (open, acknowledged, resolved, dismissed) and resolve automatically when the metric recovers
* Every incident shows the raw change timeline from the 72 hours before the breach

= 📒 Change ledger =

* Records plugin updates (old → new version), activations, deactivations, theme updates and switches, core updates, allow-listed settings changes, content publishes and new users
* Human-readable entries with the responsible user: "WP Rocket updated 3.15 to 3.16 by admin"
* Filterable timeline by type and date, CSV export, and the full history kept by default

= 🚨 Error watch =

* **PHP fatal errors** are recorded from the moment Aftercare loads, grouped by file and line on a PHP Errors screen with the plugin or theme that most likely caused them
* A new fatal error writes a ledger entry and opens an incident with an email alert, even when it broke the site while plugins were loading
* An **availability check** requests the homepage and tracked URLs every hour and shortly after each update, and opens an incident when a page returns a server error, goes missing or is cut off before it finishes rendering. Each request adds an `aftercare_check` parameter so it gets past page caches and reaches your server (see the FAQ)
* Only the file, line and first line of the message are stored, on your own site, with nothing about the visitor

= 🧰 Fits into your workflow =

* **Dashboard widget** with vitals status and open incidents on the main wp-admin screen, plus a pass / warn / fail dot in the admin bar
* **Site Health integration** — checks that vitals collection is configured, daily checks are running, lab checks reach PageSpeed Insights and budgets are not breached
* **WP-CLI commands** — `wp aftercare pull`, `wp aftercare check`, `wp aftercare status`, `wp aftercare run` and `wp aftercare lab` for scripted setups and real server crons
* **Weekly digest email** — vitals status, changes made and incidents from the past 7 days (opt-out in settings)
* **Guided first run** — a three-step setup pointer until first data arrives, and suggested privacy-policy text for the RUM beacon

= 🔒 Private by design =

* No phoning home, no accounts, no external service. CrUX calls go straight from your server to Google with your key; RUM beacons post to your own site's REST API
* Uninstall removes every table and option unless you choose to keep the data

This plugin is complete in itself. Nothing here is capped, timed or held back: every URL you add is monitored, vitals are kept for thirteen months and the change ledger is kept in full.

A separate add-on plugin, distributed outside this directory, adds ranked cause attribution and white-label monthly client reports with Slack and webhook delivery. It is not required, and this plugin does not check for a licence, prompt for one or change behaviour without it.

Aftercare is built and maintained by [Nomad Developer](https://www.nomad-developer.co.uk/).

= Privacy =

Aftercare does not phone home. CrUX data is fetched directly from Google's API using the key you provide. The optional RUM beacon posts anonymous metric values (no cookies, no personal data, no IPs stored) to your own site's REST API and can be disabled at any time. Only pages you track are recorded. To limit abuse, a one-way hash of each visitor's IP address is kept for one minute to count their measurements; the address itself is never stored.

== External Services ==

Aftercare connects to the following external services. No connection is made until you configure it.

**Chrome UX Report API (Google)** — used to retrieve real-user Core Web Vitals field data for the URLs you choose to track. Once you enter your own Google API key, the plugin sends your tracked URLs (or your site's origin) together with that API key to `https://chromeuxreport.googleapis.com` once per day per URL. No visitor data, personal data or site content is sent. This service is provided by Google: [Terms of Service](https://developers.google.com/terms), [Privacy Policy](https://policies.google.com/privacy). If no API key is configured, no request is ever made.

**PageSpeed Insights API (Google)**: used for the daily Lighthouse lab checks. When lab checks are enabled and a Google API key is configured, the plugin sends the homepage and up to 5 tracked URLs together with that API key to `https://www.googleapis.com/pagespeedonline/v5/runPagespeed`, 3 times per URL per day, plus at most 4 re-tests a day after plugin, theme or core changes. Google then loads those public pages from its own servers. No visitor data or personal data is sent. This service is provided by Google: [Terms of Service](https://developers.google.com/terms), [Privacy Policy](https://policies.google.com/privacy). Lab checks can be turned off in Settings, and no request is made without an API key.

== Installation ==

1. Install and activate the plugin.
2. Open **Aftercare → Settings** and paste a Google API key with the Chrome UX Report API enabled (free).
3. Optionally add up to 5 extra tracked URLs and enable real-user monitoring.
4. Vitals appear after the first daily pull — or press "Run daily checks now" on the dashboard.

== Frequently Asked Questions ==

= Where does the vitals data come from? =

From the Chrome UX Report (field data from real Chrome users), fetched daily with your own Google API key. Optionally, a small RUM beacon collects vitals from your own visitors as a second source.

= Does this plugin limit anything? =

No. Tracked URLs are unlimited, vitals are kept for thirteen months and the ledger is kept in full. Both retention windows can be shortened with the `aftercare_vitals_retention_days` and `aftercare_ledger_retention_days` filters if you would rather keep the tables small.

= What happens to my data when I delete the plugin? =

By default all Aftercare tables and options are removed on uninstall. Tick "Keep Aftercare data" in Settings to preserve them.

= Does the availability check bypass my page cache or CDN? =

Yes, on purpose. Every availability request adds `?aftercare_check=<timestamp>` to the tracked URL, so page caches and CDNs pass it through to your server instead of answering from a cached copy that could hide a broken page. Each check therefore reaches the origin server: one request per URL (the homepage and up to 5 tracked URLs, adjustable with the `aftercare_availability_max_urls` filter) every hour, a confirming request 2 minutes after a failure and a check after each plugin, theme or core update. The requests come from your own server with the user agent "Aftercare availability check". Turn the availability check off in Settings if you would rather not have this traffic.

= Can I run the checks from a server cron instead of WP-Cron? =

Yes. `wp aftercare run` executes the full daily pipeline (CrUX pull, RUM aggregation, breach detection, retention). Aftercare also uses Action Scheduler automatically when another plugin (such as WooCommerce) provides it.

== Screenshots ==

1. Dashboard — vitals cards with budgets, status pills, sparklines, incidents and recent changes
2. Change ledger — filterable timeline of every site change
3. Incident detail — breach versus budget and baseline, with the changes from the 72 hours before (ranked cause attribution shown is a Pro feature)
4. Settings — API key, tracked URLs, performance budgets and notifications

== Changelog ==

= Unreleased =
* New: a "Leave a review" link in the plugin's row on the Plugins screen and in the footer of Aftercare screens
* New: after two weeks of use, a dismissible notice on Aftercare screens invites administrators to review the plugin on WordPress.org. "Maybe later" hides it for 30 days; "Leave a review" and "I already did" hide it for good

= 1.1.1 =
Security and robustness release from an audit of 1.1.0.

* Security: the real-user monitoring endpoint only records pages you track. Beacons for any other address are ignored before anything is written, so a script posting made-up addresses can no longer grow the database
* Security: beacons are kept in their own table, one row each, instead of one shared settings row rewritten on every visit. This removes lost updates and lock contention on busy sites. Each page and metric keeps at most 500 values a day, request bodies over 1 KB are refused and each IP address may send 30 beacons a minute (filter `aftercare_rum_rate_limit`)
* Security: page addresses are normalised before matching, so /page, /page/ and /page/?utm_source=x count as one page. The beacon no longer sends the query string
* Security: the change ledger CSV export prefixes an apostrophe to cells starting with =, +, -, @, a tab or a carriage return, so post titles and display names cannot run as spreadsheet formulas. The export now streams in pages of 1,000 rows instead of loading the whole ledger into memory
* Security: tracked URLs must be on this site (the hosts of the site address and the WordPress address, or domains added with the new `aftercare_allowed_hosts` filter). Other lines are refused with a notice when you save, and tracked URLs saved earlier for other hosts are no longer requested
* Security: the availability check follows redirects one hop at a time. Only requests to this site use the `https_local_ssl_verify` setting; any other host goes through the WordPress safe request functions with TLS always verified
* Security: Slack and webhook URLs must be https URLs and are sent to with the WordPress safe request functions
* Security: requests to internal addresses are refused on every supported WordPress version, including link-local cloud metadata (169.254.169.254) and carrier-grade NAT addresses, which WordPress before 7.1 does not block itself
* Security: the Google API key and the Slack and webhook URLs are no longer written into the settings page. Their fields show a "Saved" placeholder, a blank field keeps the stored value and a checkbox removes it
* Security: stored PHP error messages are scrubbed of passwords, tokens, keys and database user and host names, and the WordPress root path is shown as ~/
* Documented that the availability check adds an `aftercare_check` parameter to get past page caches, so each hourly request reaches your server
* Database upgrade runs automatically: one new table for real-user monitoring beacons. Values buffered by 1.1.0 are kept

= 1.1.0 =
* New: daily Lighthouse lab checks through the PageSpeed Insights API with your existing Google key (LCP, CLS, TTFB and Total Blocking Time), shown separately from field data. Sites with too little traffic for the Chrome UX Report now get data too
* New: lab incidents open when a reading is clearly worse than its 28-day lab baseline, the same day it is measured
* New: a re-test runs 15 minutes after plugin, theme and core updates, plugin activations and theme switches, and an incident it opens lists the changes it was re-testing
* New: PHP fatal errors are recorded on a PHP Errors screen with the plugin or theme that most likely caused them, written to the ledger and alerted by email, even when the error broke the site while plugins were loading
* New: an availability check requests the homepage and tracked URLs every hour and after each update, and opens an incident when a page returns a server error, goes missing or is cut off mid-render
* New: `wp aftercare lab` command, Site Health tests for lab checks, fatal errors and failing pages, and an Error watch section in Settings
* Database upgrade runs automatically: one new table for fatal errors and two new incident columns

= 1.0.4 =
* The change ledger CSV export no longer raises PHP 8.4 deprecation notices
* The CSV export now follows the standard CSV format, so entries whose details contain a backslash before a quote open correctly in spreadsheet apps
* Tested with WordPress 7.1.3 and the minimum supported WordPress 6.4

= 1.0.3 =
* Removed every limit that depended on a licence check: tracked URLs are unlimited, vitals are kept for thirteen months and the change ledger is kept in full
* Settings fields are never disabled and are always saved. Settings belonging to the separate add-on are shown only when that add-on is installed, instead of being displayed in a locked state
* Removed the licensing code, the upgrade prompts and the reports screen that existed only to advertise the add-on. Features now appear when the code implementing them is present
* Removed the bundled translation files and the load_plugin_textdomain call, since translations come from translate.wordpress.org

= 1.0.2 =
* Vitals queries now bind the table name and the source ranking list as parameters instead of interpolating them into the SQL string
* Readme: a Frequently Asked Questions entry that had been placed inside the Screenshots section now renders where it belongs
* Declared compatibility with WordPress 7.1

= 1.0.1 =
* CrUX samples now record which level they came from — `crux_url` (the tracked URL) or `crux_origin` (the whole site, used when the URL-level record is too thin)
* The 28-day baseline is built from a single source, so a URL-level reading is never compared against an origin-level average
* The baseline comparison stays muted until 7 days of same-source history exist, preventing a false "20% regression" the day CrUX switches levels
* Sparklines plot one point per day from the preferred source instead of blending levels together

= 1.0.0 =
* Vitals monitoring: daily CrUX p75 pull (LCP, INP, CLS, TTFB) with your own Google API key, optional ~2 KB real-user monitoring beacon
* Performance budgets with breach detection against budget and 28-day baseline; incidents with status workflow and email alerts
* Change ledger: plugin/theme/core updates, activations, theme switches, settings changes, publishes and new users
* Dashboard widget, admin bar status indicator, Site Health tests, first-run setup guide
* WP-CLI commands: pull, check, status, run
* Weekly digest email (opt-out)
* Privacy-policy content for the RUM beacon
* Pro: cause attribution, white-label client reports, Slack/webhooks, extended retention

== Upgrade Notice ==

= 1.1.1 =
Security hardening for real-user monitoring, the CSV export, tracked URLs, webhooks, stored secrets and error messages. Tracked URLs on other domains are no longer checked; allow extra domains with the aftercare_allowed_hosts filter.

= 1.1.0 =
Adds lab checks, re-tests after updates, fatal error tracking and an availability check. The database upgrades automatically and existing data and settings are kept. Lab checks need the PageSpeed Insights API enabled for your Google key.

= 1.0.4 =
Fixes PHP 8.4 notices and malformed rows in the change ledger CSV export. No changes to stored data or settings.

= 1.0.3 =
Tracked URL and history limits are gone. Existing data and settings are untouched, and retention now keeps more than before rather than less.

= 1.0.2 =
Hardening and documentation fixes only. No changes to stored data or settings.

= 1.0.0 =
Initial release.
