# SaverTrail Tracking Tools Guide

**Purpose:** Explain a future measurement setup without connecting accounts, installing plugins, changing WordPress, or publishing anything. No external accounts were connected and no site changes were made to create this guide.

## Before connecting any tool

1. Decide who owns each account and who can access reports.
2. Use SaverTrail's production domain and HTTPS; do not configure a local `127.0.0.1` address as the reporting property.
3. Set a consistent time zone and currency.
4. Document what data is collected, why, retention/access, consent or opt-out choices where applicable, and vendors in the Privacy Policy.
5. Do not send personally identifiable information (PII), email addresses, names, or trip details to GA4 in event names or parameters.
6. Use separate test traffic and production traffic where practical; identify internal/test traffic.
7. Keep a measurement log with date, owner, tag/property IDs (not secrets), key changes, and validation status.

## Google Analytics 4 (GA4)

**What it measures:** Website users, sessions, pageviews, acquisition channels, engagement, and configured events.

**Setup requirements to plan:**

- A Google account with appropriate access.
- A GA4 property and web data stream for the production domain.
- A Google tag deployed using an owner-approved method (for example, an approved tag manager or integration). No tag was installed as part of this document.
- A documented consent/privacy approach appropriate to actual site visitors, technologies, and legal requirements.
- A test plan to verify page views and key events in DebugView/Realtime before relying on reports.

**Recommended basic reports:**

- Reports → Acquisition → Traffic acquisition for sessions by channel/source/medium.
- Reports → Engagement → Pages and screens for page-level views and engagement.
- Reports → Engagement for engaged sessions, engagement rate, bounce rate, and average engagement time.

**Recommended events if the site later adds those actions:**

- `affiliate_click`: only after an affiliate program is approved and links are added. Include non-personal context such as page path, destination domain, and link placement.
- `sign_up`: fire only after a successful newsletter signup, not on the form click. Do not send the email address to GA4.
- `purchase`: only for a completed digital-product order, with accurate currency/value and a non-PII transaction ID; reconcile with the checkout platform.
- Keep event definitions and reporting windows consistent. GA4 Enhanced Measurement may collect some interactions automatically, but validate actual settings and data rather than assuming every event is present.

**Reporting cautions:** GA4 uses event-based measurement and modeled/estimated user counts in some contexts. Traffic attribution and user counts can differ from Search Console, Instagram, Pinterest, and server logs.

**Official setup guide:** <https://support.google.com/analytics/answer/9304153?hl=en>

## Google Search Console (GSC)

**What it measures:** How a verified property performs in Google Search and what Google reports about indexing and external links.

**Setup requirements to plan:**

- Verify ownership of the production domain or URL-prefix property using an approved method.
- Submit the production sitemap if one exists and is correct.
- Inspect the homepage and important published article URLs.
- Review Search Console Performance, Page indexing, and Links reports.

**Use these reports:**

- Performance: clicks, impressions, CTR, average position, queries, pages, devices, and countries.
- Page indexing: indexed/excluded URLs and issue reasons. Excluded pages are not always errors; compare with the intended indexable set.
- URL Inspection: inspect a specific important URL; request indexing only when appropriate.
- Links: sample domains and pages linking to SaverTrail. Google describes this report as non-comprehensive.

**Reporting cautions:** GSC clicks are Google Search result clicks, not all search-engine sessions. Average position is aggregated and does not guarantee a user's exact rank. New sites/pages may take time to appear in reports or index.

**Official references:**

- Performance report: <https://support.google.com/webmasters/answer/7576553?hl=en>
- Page indexing: <https://support.google.com/webmasters/answer/7440203?hl=en>
- Links report: <https://support.google.com/webmasters/answer/9049606?hl=en>

## WordPress analytics and plugins

WordPress content management alone should not be treated as a complete audience analytics report. If the site already has a reporting integration, confirm which product it uses, the property/domain, consent settings, and whether its counts match the source platform.

**Optional future choices (not installed or recommended for immediate installation here):**

- **Google Site Kit** is Google's official WordPress plugin and can display data from connected Google products. It requires the relevant Google setup/permissions and site connection. Learn more at <https://sitekit.withgoogle.com/>.
- Another analytics/statistics plugin could be considered only after reviewing its data collection, performance, consent, and privacy implications.

Do not install duplicate analytics tags. If analytics is already injected by a theme, plugin, tag manager, or host, duplicate tags can double-count events.

## Instagram Insights

**What it measures:** Account/content trends and performance for an eligible professional Instagram account. Available metrics and labels vary by content format and Meta's current product interface.

**Setup requirements to plan:**

- Use the SaverTrail account with an eligible professional account type.
- Ensure the account owner/admin can open Insights.
- Select a consistent monthly window and capture audience, reach, impressions/views, saves, shares, profile visits, and website link clicks where available.
- Use UTMs on website links where possible. Match GA4 sessions by UTM source/medium/campaign; Instagram clicks and GA4 sessions will not match perfectly.

**Do not do:** Do not connect the account through an external tool for this plan, request credentials, or treat follower count as website traffic.

**Official reference:** <https://help.instagram.com/788388387972460>

## Pinterest Analytics

**What it measures:** Pinterest describes Analytics as a way to understand performance of published organic and paid content. Its help page says a business account is required to view Analytics.

**Setup requirements to plan:**

- Use a Pinterest business account controlled by the account owner.
- Add a destination URL to relevant Pins and apply consistent UTMs where appropriate.
- Review the Analytics Overview for impressions, saves, Pin clicks, outbound clicks, top Pins, and boards.
- Record the metric labels and date ranges used; Pinterest's real-time numbers can be estimates and may change.

**Metric distinctions:** A Pin click opens a Pin; an outbound click leads to a destination off Pinterest. Monthly viewers, if shown, are not equivalent to clicks or site sessions; verify the current in-product definition.

**Official reference:** <https://help.pinterest.com/en/business/article/pinterest-analytics>

## Newsletter and commerce systems

- Use the email provider's active/confirmed subscriber counts and signup reports. Do not use page analytics to infer the number of subscribers.
- Use the commerce/checkout platform's completed, refunded, and net order reports for product sales.
- Reconcile affiliate program dashboards against approved, reversed, and paid commission reports.
- Keep an internal monthly revenue ledger that records period, currency, source, status, and reconciliation date.

## Source-of-truth hierarchy

| Question | Preferred source |
|---|---|
| How many Google Search clicks/impressions? | Google Search Console |
| How many site users/sessions/pageviews? | GA4, if correctly configured |
| How did a Pin perform on Pinterest? | Pinterest Analytics |
| How did an Instagram post/profile perform? | Instagram Insights |
| How many active email subscribers? | Email service provider |
| How much commission or ad revenue was approved/paid? | Relevant program dashboard/payment record |
| How much product revenue was completed/refunded? | Commerce platform and reconciled ledger |

Do not combine platform reports into a single “visitors” number unless the definitions and deduplication are clearly explained.
