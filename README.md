<p align="center">
  <img src=".wordpress-org/banner-1544x500.png" alt="Aftercare — Know what changed. Know what it cost." />
</p>

<h1 align="center">Aftercare</h1>

<p align="center">
  <strong>Know what changed. Know what it cost. Prove what you did.</strong>
</p>

<p align="center">
  A free WordPress plugin for agencies, freelancers and site owners who look after WordPress sites long after launch —<br />
  it watches your Core Web Vitals every day, records every change made to the site, and opens an incident<br />
  the moment performance regresses, so you catch problems before your client (or your visitors) do.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/WordPress-6.4%2B-21759b?logo=wordpress&logoColor=white" alt="WordPress 6.4+" />
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777bb4?logo=php&logoColor=white" alt="PHP 8.1+" />
  <img src="https://img.shields.io/badge/Version-1.1.1-d97706" alt="Version 1.1.1" />
  <img src="https://img.shields.io/badge/License-GPL--2.0--or--later-0f766e" alt="License GPL-2.0-or-later" />
</p>

<p align="center">
  <a href="#-quick-start-under-5-minutes">Quick start</a> ·
  <a href="#what-the-free-plugin-includes">Features</a> ·
  <a href="#aftercare-pro">Pro</a> ·
  <a href="#screenshots">Screenshots</a> ·
  <a href="#roadmap-free">Roadmap</a> ·
  <a href="#development">Development</a>
</p>

<p align="center">
  Author: <a href="https://www.nomad-developer.co.uk/">Costin Botez</a> (<a href="https://www.instagram.com/costinbotez/">@costinbotez</a>) ·
  <a href="https://www.nomad-developer.co.uk/">Portfolio</a> ·
  <a href="https://www.instagram.com/costinbotez/">Instagram</a> ·
  <a href="https://github.com/costibotez">GitHub</a>
</p>

---

## Why Aftercare exists

Every site on a care plan eventually produces the same two conversations: *"the site feels slower — what happened?"* and *"what did you actually do this month?"* Aftercare answers both from data it collects automatically:

- A plugin update lands on Tuesday, LCP jumps 40% on Wednesday — Aftercare opens an incident, emails you, and shows every change from the 72 hours before the regression, side by side with the trend.
- A month of updates, publishes and settings changes becomes a scrollable, filterable ledger with a human-readable summary and the responsible user on every line.

## What the free plugin includes

### 📈 Core Web Vitals monitor
- Daily p75 values for **LCP, INP, CLS and TTFB** from the Chrome UX Report (real Chrome-user field data), fetched with your own free Google API key — origin-level fallback when URL-level data is thin, recorded under its own source so the two levels are never averaged together
- Daily **Lighthouse lab checks** through the PageSpeed Insights API with the same key: LCP, CLS, TTFB and Total Blocking Time (the lab stand-in for INP), mobile profile, median of 3 runs, for the homepage and up to 5 tracked URLs. Works on low-traffic sites with no Chrome UX Report record; stored as its own `lab` source and never mixed with field data
- Optional **real-user monitoring beacon**: ~2 KB, dependency-free (native `PerformanceObserver`), loaded for a configurable sample of visits, aggregated to daily p75 on your own site for the pages you track — no third-party service involved
- Homepage plus up to 5 tracked URLs, 30 days of history, sparkline trends with pass / warn / fail status pills

### 💰 Performance budgets & incidents
- Editable budgets per metric (defaults: LCP 2.5 s, INP 200 ms, CLS 0.1, TTFB 800 ms)
- A daily p75 over budget — or 20% worse than the 28-day baseline — opens an **incident** with the breach value, budget and baseline
- The baseline is built from the same data source as the reading it judges, and stays muted until 7 days of same-source history exist — so the day CrUX switches a thin URL-level record to origin-level, you get silence rather than a regression that never happened
- Lab checks open their own incidents, labelled "(lab)", when a reading is 20% worse than the 28-day lab baseline **and** worse by more than normal Lighthouse variation (LCP 300 ms, TBT 100 ms, CLS 0.05, TTFB 150 ms). Lab and field incidents are tracked separately, so recovery in one never resolves the other
- **Re-test after every change**: 15 minutes after a plugin or theme update, plugin activation, theme switch or core update, a lab check runs again (debounced, so a bulk update of 12 plugins is one re-test; at most 4 a day). A regression it catches opens an incident the same day, listing the exact changes that preceded it, and Pro attribution ranks those changes first
- Email alert on every new incident; automatic resolution when the metric recovers
- Incident detail shows the raw change timeline from the 72 hours before the breach

### 📒 Change ledger
- Records plugin updates (old → new version), activations and deactivations, theme updates and switches, core updates, allow-listed settings changes (never secrets, values truncated), content publishes and new users
- Every entry is human-readable — "WP Rocket updated 3.15 to 3.16 by admin" — with actor and timestamp
- Filterable timeline by type and date, CSV export; 90 days of history

### 🚨 Error watch
- **PHP fatal errors** are caught from the moment Aftercare loads, including errors that kill the request while other plugins load and errors after the page started rendering. Each one is grouped by file and line on a **PHP Errors** screen with its message, occurrence count and the plugin or theme it most likely came from (an error raised inside core is traced through its stack to the plugin or theme that called it)
- A new error, or one back after a quiet day, writes a ledger entry and opens an incident with an email alert, even when the request died before the rest of WordPress loaded. The incident resolves once the error has not happened for 24 hours
- **Availability check**: the homepage and tracked URLs are requested every hour and at the start of every post-change re-test. A server error, a missing page or an HTML page cut off before `</html>` fails the check; two failures in a row open an incident, confirmed two minutes after the first, and the first healthy response resolves it. No response at all is never reported as a failure, because the site is checking itself; Site Health explains when the host blocks those loopback requests. It cannot notice the whole server being down, so keep an external uptime monitor for that
- Stored on your site only: file, line and the first line of the message, without server paths, request data or anything about the visitor

### 🧰 Fits into your workflow
- **WordPress dashboard widget** — vitals status pills and open incidents on the main wp-admin screen
- **Admin bar indicator** — a pass/warn/fail dot for administrators, on the front end too
- **Site Health integration** — tests for "API key configured", "daily checks running", "lab checks reach PageSpeed Insights" (flags a key without the PageSpeed Insights API enabled) and "budgets currently breached"
- **WP-CLI commands** — `wp aftercare pull`, `wp aftercare check`, `wp aftercare status`, `wp aftercare run`, `wp aftercare lab [--page=<url>] [--runs=<n>]` (a lab check right now, printed as a table); point a real server cron at `wp aftercare run` and skip WP-Cron entirely
- **Weekly digest email** — vitals status, changes made and incidents from the past 7 days (opt-out in settings)
- **First-run setup guide** — a three-step pointer until vitals collection is configured
- **Privacy-policy helper** — suggested policy text for the RUM beacon via the WordPress privacy tools

### 🔒 Private by design
- **No phoning home.** CrUX calls go directly from your server to Google with your key; RUM beacons post to your own site's REST API; nothing is sent to us — there is no "us" to send it to
- All output escaped, all input sanitized, nonces and `manage_options` capability checks on every form and route
- Uninstall removes all tables and options unless you tick "keep data"

## ⚡ Quick start (under 5 minutes)

1. Install and activate the plugin.
2. Create a free Google API key with the [Chrome UX Report API](https://console.cloud.google.com/apis/library/chromeuxreport.googleapis.com) enabled.
3. Paste it in **Aftercare → Settings**, optionally add tracked URLs and enable RUM.
4. Press **Run daily checks now** on the dashboard — first vitals data appears immediately.

## Aftercare Pro

The free plugin tells you *that* something regressed and *what changed*. [Aftercare Pro](https://github.com/costibotez/aftercare#pro) tells you **which change probably did it** — and turns the month into client-ready proof:

- **Cause attribution** — every change from the 72 hours before a regression, ranked with high / medium / low confidence badges
- **White-label monthly client reports** — vitals vs last month, work performed, incidents caught and resolved; your logo, colours, personal note; print/PDF and email delivery
- **Slack and webhook notifications**, unlimited tracked URLs, per-URL budgets, 13-month history and unlimited ledger retention

## Roadmap (free)

- Guided multi-step onboarding wizard (replacing the current setup notice)
- Multisite network awareness
- Agency Hub: a central dashboard aggregating many sites (the REST endpoints are already versioned and site-agnostic for this)

## Screenshots

| Dashboard | Change Ledger |
|---|---|
| ![Dashboard — vitals cards, budgets, status pills, incidents and recent changes](.wordpress-org/screenshot-1.png) | ![Change Ledger — filterable timeline of every site change](.wordpress-org/screenshot-2.png) |

| Incidents | Settings |
|---|---|
| ![Incidents — regressions with breach value, budget and baseline](.wordpress-org/screenshot-3.png) | ![Settings — API key, tracked URLs, budgets and notifications](.wordpress-org/screenshot-4.png) |

## Development

- WordPress 6.4+, PHP 8.1+. Vanilla PHP with a light PSR-4 structure under the `Aftercare\` namespace — no build step, no framework.
- **Distribution model:** this repository contains the full (premium) codebase. The WordPress.org free build is produced with `bash bin/build-zip.sh`, which excludes the premium-only files listed in `.distignore` (attribution engine, report builder, Slack/webhook notifiers) — directory guidelines forbid shipping locked functionality inside the free plugin. The free code degrades gracefully via `class_exists()` guards, so both builds run from the same source.
- Cron uses Action Scheduler when available (e.g. WooCommerce installs), WP-Cron otherwise, with a health warning when WP-Cron looks unreliable.
- **Compatibility tests:** `.github/workflows/compat.yml` installs the WordPress.org zip on the minimum supported WordPress, the latest release and the nightly build, then runs `bin/compat-test.sh`: activation, every admin screen, settings save, the RUM endpoint, the ledger CSV export, a seeded regression with its emails, deactivation and uninstall. Any PHP message from the plugin fails the run. It also runs weekly. On `main`, when all checks including nightly pass and both latest jobs test the same newer WordPress release, GitHub Actions opens a pull request to raise `Tested up to` in `readme.txt`. This requires Settings > Actions > General > Workflow permissions > Allow GitHub Actions to create and approve pull requests. The workflow never approves or merges the change. To run it locally against a WordPress checkout and an empty database: `bash bin/build-zip.sh && DB_NAME=wp DB_USER=wp DB_PASSWORD=wp bin/compat-test.sh /path/to/wordpress dist/aftercare.*.zip`.

```
aftercare.php          Bootstrap + PSR-4 autoloader
uninstall.php          Clean removal (respects "keep data" setting)
src/
  Core/                Container, activation, migrations, cron, options
  Vitals/              CrUX client, RUM REST endpoint + aggregation, breach detector
  Ledger/              Hook listeners, event storage and queries
  Incidents/           Incident storage + attribution engine
  Reports/             Monthly report builder (Pro)
  Admin/               Dashboard / Ledger / Incidents / Reports / Settings screens
  Notifications/       Email (free), Slack + webhook (Pro)
  Licensing/           Pro gating
assets/                Admin CSS/JS (dependency-free SVG sparklines), RUM beacon
templates/             Incident email, report template
languages/             POT + Romanian translation
```

Useful hooks:

| Hook | Type | Purpose |
|---|---|---|
| `aftercare_incident_opened` / `aftercare_incident_resolved` | action | Incident lifecycle (feeds notifications) |
| `aftercare_budget` | filter | Override a budget per metric/URL |
| `aftercare_is_pro` | filter | Unlock Pro features (development / service installs) |
| `aftercare_attribution_causes` | filter | Adjust ranked causes for an incident |
| `aftercare_pdf_engine` | filter | Plug in a PDF engine (e.g. dompdf) for reports |
| `aftercare_ledger_recorded` | action | A change was written to the ledger (receives the event id and type) |
| `aftercare_lab_max_urls` / `aftercare_lab_runs` | filter | URLs per lab check (default 6) and Lighthouse runs per URL (default 3) |
| `aftercare_lab_change_checks_per_day` | filter | Cap on lab re-tests after changes (default 4 a day) |
| `aftercare_php_error` | action | A fatal error signature was seen for the first time, or again after a quiet day |
| `aftercare_availability_max_urls` | filter | URLs per availability check (default 6) |
| `aftercare_allowed_hosts` | filter | Hosts tracked URLs may point at (default: the site and WordPress address hosts) |
| `aftercare_rum_rate_limit` | filter | RUM beacons one IP address may send per minute (default 30; 0 turns the limit off) |

QA shortcut: **Dashboard → Run daily checks now** runs the full daily pipeline (CrUX pull → RUM aggregation → breach detection → retention) on demand. Lower a budget below the current value and run it to force an incident and the alert email.

## Releasing to WordPress.org

The GitHub workflow validates the free build on pull requests and pushes to `main`. Pushing a plain version tag such as `1.0.4` publishes that package to SVN `trunk/` and `tags/1.0.4/`, and the PNGs in `.wordpress-org/` to SVN `assets/`. It uses the same ZIP build as local releases; premium code, licensing, translations and repository tooling are excluded. Screenshot HTML sources stay in GitHub.

One-time setup:

1. Generate a dedicated [WordPress.org SVN password](https://profiles.wordpress.org/me/profile/edit/group/3/?screen=svn-password).
2. In [repository Actions secrets](https://github.com/costibotez/Aftercare/settings/secrets/actions), add `SVN_USERNAME` with value `costibotez` and `SVN_PASSWORD` with that password. Do not put the password in source files or chat.
3. Merge this workflow into `main` before tagging the first release.

For each release, update the plugin header and `AFTERCARE_VERSION` in `aftercare.php`, the stable tag and changelog in `readme.txt`, and the version badge above. Then build and smoke-test the ZIP on WordPress:

```bash
bash bin/build-zip.sh
```

After committing and pushing the release changes to `main`, publish (substitute the new version for later releases):

```bash
git tag -a 1.0.4 -m "Release 1.0.4"
git push origin 1.0.4
```

Watch the **WordPress.org release** workflow in GitHub Actions. The tag must match the plugin header and stable tag; use `1.0.4`, without a `v` prefix. Pushing the tag is the publication step. Published versions are immutable: use a new version for code changes. Readme and directory image changes are included with the next release.

## Contributing

Contributions are welcome. Please read the [contributing guide](CONTRIBUTING.md) and the [code of conduct](CODE_OF_CONDUCT.md) before you open an issue or a pull request. To report a vulnerability privately, follow the [security policy](SECURITY.md).

## License

GPL-2.0-or-later. See [LICENSE](LICENSE) for the full text.

---

<p align="center">
  <img src=".wordpress-org/icon-128x128.png" alt="Aftercare logo" width="80" height="80">
</p>

<p align="center">
  Built and maintained by <a href="https://www.nomad-developer.co.uk/">Costin Botez</a> — <a href="https://www.nomad-developer.co.uk/">Nomad Developer</a> · <a href="https://www.instagram.com/costinbotez/">@costinbotez</a><br />
  WordPress development, care plans and performance work for agencies and small businesses.
</p>
