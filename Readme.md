# Bot Traffic Monitor & IP / User-Agent Blocker

Monitor bot visits to your PrestaShop store, review their logs and block requests by IP address or User-Agent.

Compatible with PrestaShop 1.7.7 and later, including PrestaShop 9. Requires PHP 7.1 or later.

## How to install

In the back office, choose **Modules and services** and then **Add a new module**.

Choose the file `bottrafficmonitor.zip` and click **Upload this module**.

## Features

* Detect likely bots on front-office requests by case-insensitive User-Agent keywords, including `bot`, `crawl`, `spider`, `scanner`, `scraper`, `curl`, `wget`, `python-requests` and `headless`. Detection is based on the User-Agent and can be evaded by bots that identify themselves as regular browsers.
* Log detected visits and blocked requests, including the date, visitor IP, request method, URL, User-Agent, blocking status and matching rule.
* View a dashboard with bot visits, blocked requests, top IP addresses and User-Agents, and traffic trends by minute, hour, day or month. Daily and monthly views also show total front-office requests and the estimated share of bot traffic. Dashboard data is limited by the configured log retention.
* Create blocking or allow-list rules for IPv4 and IPv6 addresses, CIDR ranges and IP ranges. User-Agent rules can match contained text or a regular expression; matching is case-insensitive.
* Set rules to expire after one hour, 24 hours, 7 days or 30 days, or leave them permanent. Rules can be enabled, disabled and deleted; blocking rules also show their hit count and last hit.
* Review logs as individual requests or grouped by IP or User-Agent. Filter by date, IP, User-Agent, blocked/detected status or rule ID; export matching results to CSV.
* Optionally block an IP after it exceeds a configurable number of requests per minute. The resulting automatic IP rule expires after the configured duration.
* Optionally send e-mail alerts when an IP or User-Agent reaches a configurable number of logged requests within 10 minutes. Each IP or User-Agent is alerted at most once per hour.
* Configure the visitor IP source for direct connections or supported CDN/reverse-proxy headers, and choose the response for blocked visitors: HTTP 403, 429 or 410. A 429 response includes a `Retry-After` header. The optional `robots.txt` response asks blocked robots not to crawl the shop.

## How to use

* In the back office, open **Modules and services** and configure **Bot Traffic Monitor & IP / User-Agent Blocker**.
* Use the dashboard to review visits and traffic trends. The **Detection** tab explains how bot detection and rule matching work and lists the detection keywords.
* On the **Rules** tab, add blocking or allow-list rules for an IP or User-Agent. Suggested rules for trusted crawlers, SEO/AI scrapers and attack tools are installed inactive; enable only the rules you want. An IP allow-list rule takes precedence over blocking rules and rate limiting. A User-Agent allow-list rule only exempts that User-Agent from User-Agent blocking rules; it does not override an IP block.
* On the **Logs** tab, switch between raw, IP-grouped and User-Agent-grouped views, apply filters, export the results to CSV, or clear all logs. The raw log is paginated.
* On the **Settings** tab, enable or disable monitoring and blocking, configure retention, visitor IP source, blocked-request responses, rate limiting and e-mail alerts. When using a CDN or reverse proxy, select only a header that it always overwrites; otherwise visitors may forge the reported IP address.

Bot detection and rule blocking are independent: requests whose User-Agent matches a blocking rule or whose IP exceeds the rate limit are blocked and logged even if they are not detected as bots. Conversely, detecting a bot does not block it unless an active rule or rate limit applies. Requests without a User-Agent are not detected as bots, but can still be blocked by IP rules or rate limiting. Disabling the main switch disables both monitoring and blocking.

Old logs and statistics are purged periodically while storefront requests are handled. Uninstalling the module deletes its settings, logs, rules and statistics.

The module's interface translations use the standard PrestaShop translation system and are provided in French, German, Spanish, Italian, Polish and Portuguese.

## Support

For questions, bug reports or suggestions, [contact AWebVision](https://www.awebvision.fr/contact-demande-devis/).
