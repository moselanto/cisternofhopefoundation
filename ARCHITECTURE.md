# Architecture - Cistern of Hope Foundation WordPress platform

Full reference. For a one-page map read `ARCHITECTURE-ESSENTIALS.md` first.

## 1. System overview

```mermaid
flowchart TB
    V[Visitor / donor / shopper] -->|HTTPS| WP[WordPress + cohf-child theme]
    S[Staff in wp-admin] -->|HTTPS, 8h session| WP
    WP --> DB[(MySQL: posts, options, transients)]
    WP -->|server-side initialise + verify| PS[Paystack API]
    PS -->|signed webhook| WP
    WP --> WC[WooCommerce - Hope Market]
    WP -->|wp_mail via SMTP plugin| MAIL[Foundation inbox]
    V -.->|order link| WA[WhatsApp wa.me]
```

- `cohf/` (COHF Base) provides document structure, menus and template fallbacks. It is the `Template:` of the child and is never activated.
- `cohf-child/` holds everything that makes the site: templates, CSS/JS, and about 47 PHP modules in `inc/`.

## 2. Boot and load order

`cohf-child/functions.php` defines constants and loads modules in this order (order matters - later modules call helpers from earlier ones):

theme-functions, nav-walker, nav-structure, mobile-actions, whatsapp-chat, leader-photos, media, performance, **security**, **anti-spam**, accessibility, seo, schema, seo-keywords, rank-math, rank-math-fill, redirects, page-body, block-patterns, shortcodes, page-seeds, story-seeds, gallery, videos, privacy, customizer, photos, custom-post-types, custom-fields, partners, admin-experience, content-defaults, **forms**, **form-guard**, **giving**, **giving-checkout**, **giving-records**, shop, shop-seeds, shop-categories, shop-cart, shop-checkout, shop-search, shop-premium, home-market, site-text, template-tags.

`cohf_giving_client_ip()` is defined in `giving-checkout.php` but is called lazily (inside hooks) by `security.php` and `form-guard.php`, with a `REMOTE_ADDR` fallback, so load order is safe.

## 3. Module reference (`cohf-child/inc/`)

| Module | Responsibility |
| --- | --- |
| `theme-functions.php` | Theme setup, menus, image sizes, enqueue glue, organisation number migration |
| `nav-walker.php`, `nav-structure.php` | Accessible menu walker; one-click menu import (`admin_post_cohf_import_nav`) |
| `mobile-actions.php`, `whatsapp-chat.php` | Mobile quick-actions bar; floating WhatsApp chat |
| `media.php`, `leader-photos.php`, `photos.php`, `videos.php`, `gallery.php` | Image sync from theme assets, gallery post type and rendering |
| `performance.php` | Asset registration with filemtime versions, preloads, dequeues |
| `login.php` | Branded wp-login.php: photo panel, headings per screen, footer, honeypot, no enumeration, no-cache |
| `two-factor.php` | 2FA via the official Two Factor plugin: install prompt, grace period, enforcement for staff, Users column |
| `ai-discovery.php` | robots.txt crawler policy (search/AI-answer bots, optional training opt-out) and generated `/llms.txt` |
| `security.php` | Headers, HTTPS redirect, secure cookies, session length, password policy, login throttle, user-enumeration block, XML-RPC off, comments off, CORS for `cohf/v1`, upload type guard, application passwords off |
| `anti-spam.php` | Mail circuit breaker, checkout/Store API/search/registration/password-reset rate limits |
| `form-guard.php` | Shared honeypot/time-trap/spam score, `/cohf/v1/form-token` |
| `forms.php` | Enquiry form handler (nonce, validation, rate limits, mail) |
| `giving.php` | Paystack settings screen, giving config, enqueue of Paystack Inline on Support page only |
| `giving-checkout.php` | `/cohf/v1/initialize`, `/cohf/v1/giving-nonce`, amount bounds, client IP resolution |
| `giving-records.php` | Secret key resolution, transaction verification, `cohf_donation` records, `/cohf/v1/paystack` webhook, notifications |
| `shop*.php`, `home-market.php` | Hope Market: cart drawer, quantity AJAX, WhatsApp ordering, categories, search (prepared SQL), seeds, premium product cards |
| `custom-post-types.php`, `custom-fields.php`, `partners.php` | Content model and meta boxes (consent and partnership gates) |
| `content-defaults.php`, `page-seeds.php`, `story-seeds.php`, `page-body.php` | One-time setup and seeding; never overwrite existing content |
| `seo*.php`, `schema.php`, `rank-math*.php`, `redirects.php` | Titles, OG, JSON-LD, Rank Math integration, legacy redirects |
| `site-text.php`, `template-tags.php`, `customizer.php` | Editable wording, impact figures, Customizer controls |
| `accessibility.php`, `privacy.php`, `admin-experience.php`, `block-patterns.php`, `shortcodes.php` | A11y helpers, privacy tools, admin dashboard/guide, patterns, shortcodes |

## 4. Content model

Post types: `cohf_programme`, `cohf_story` (publish blocked until consent ticked), `cohf_news`, `cohf_event`, `cohf_report`, `cohf_resource`, `cohf_leader`, `cohf_partner` (hidden until confirmed in writing), `cohf_photo`, `cohf_video`, `cohf_donation` (private, admin only), WooCommerce `product`.

Taxonomies: `cohf_programme_area`, `cohf_location`, `cohf_audience`, `cohf_content_type`, `cohf_team_group`, `cohf_year`, `cohf_photo_cat`.

## 5. Giving flow

```mermaid
sequenceDiagram
    autonumber
    participant D as Donor browser
    participant WP as WordPress (cohf/v1)
    participant PS as Paystack
    D->>WP: GET /giving-nonce (rate limited, no-store)
    D->>WP: POST /initialize {nonce, amount, email, ...}
    WP->>WP: verify nonce, rate limit, validate amount 50-1,000,000 KES
    WP->>PS: initialise transaction (secret key, server side)
    WP-->>D: access code + reference
    D->>PS: pay in Paystack Inline
    PS->>WP: POST /paystack (x-paystack-signature HMAC-SHA512)
    WP->>PS: verify transaction, compare amount with stored expectation
    WP->>WP: record cohf_donation once, notify Foundation
```

## 6. Hope Market flow

Visitor -> shop / homepage cards -> cart drawer (`wc-ajax=cohf_cart_qty`, nonce) -> WooCommerce checkout (rate limited) or "Order on WhatsApp" (`?cohf-wa-order=`, fixed wa.me destination).

## 7. Caching

- Full-page caching (LiteSpeed) is safe on every page: forms fetch fresh nonces from no-store REST routes.
- Theme CSS/JS/fonts: 1-year immutable (filemtime-versioned). Images: 30 days (`.htaccess`).
- All `cohf/v1` REST responses send `Cache-Control: no-store`.

## 8. Changelog (recent)

| Version | Date | Change |
| --- | --- | --- |
| 15.3.2 | 1 Jan 2027 | **Leadership and registration.** All leader portraits (`assets/images/leader-*.jpg`) on one clean white background; new portrait of Moses Munyi Njeru; new Board portraits for Margret Gacheri (Secretary) and Christabel Khavere (Treasurer); leadership seed data updated (`inc/template-tags.php`, `inc/media.php`). Registration certificate number `SOCF-JRSWAJV` added to the organisation details (`cohf_org()['reg_no']` in `inc/theme-functions.php`), shown in the footer copyright line (`.copyright__reg`) and as a "Registration No." card on the Contact page. |
| 15.3.1 | 1 Jan 2027 | **Balance fixes.** WhatsApp chat: the 15-second "Hello there" teaser no longer opens by itself (it covered page content); only the "Chat with us" button shows, and the chat opens on tap. Re-enable with `add_filter( 'cohf_whatsapp_teaser', '__return_true' )` (`inc/whatsapp-chat.php` prints `data-teaser`, `assets/js/whatsapp-chat.js` checks it). Hope Market "Shop now" bar hidden on all WooCommerce pages (`is_woocommerce()`, cart, checkout, account) in `inc/home-market.php`. Programmes portfolio (`#programme-list`) wraps as a centred flex row so the 13th card sits centred (3/2/1 columns at >900/600-900/<600px). Story/news lead fixed to 20-24px (was outranked by `.single-cohf_story .story-copy p`). CSS in `ux-refinements.css` section 38. |
| 15.3.0 | 31 Dec 2026 | **Balanced article layout + footer year.** `single-cohf_story.php` and `single-cohf_news.php` (also used by events, reports and resources) no longer use the homepage `.story` two-column teaser, which stacked in-story photos and videos down the right column and left the left half empty. New `.article` layout: featured photo shown whole in a sage panel above the text, excerpt as a lede, 720px reading column, consecutive photos paired side by side (4:5), portrait videos letterboxed (max 640px). CSS in `ux-refinements.css` section 37. Footer copyright year now `wp_date( 'Y' )` (site timezone) instead of `gmdate( 'Y' )` (UTC). |
| 15.2.0 | 31 Dec 2026 | **Support Our Work redesign.** `#give` rebuilt as `give-layout--v2`: intro, "How giving works" steps, safe-hands assurances and a help box beside a "Make a donation" card (Secure payment badge, six amounts, KES custom amount from 50, support area, name/email/phone, optional cover-fee checkbox ~3% sent to Paystack metadata as "Covers payment fee", folded message/anonymous row, live total on the button e.g. "Give KES 5,150 now", M-PESA/VISA/Mastercard badges). New Elementor section `05-questions-about-giving.php` (8 FAQs); later support sections renumbered 06-08 (registry regenerated). Read-only "Donation details" meta box on `cohf_donation`. Name/email labels aligned (`.give__row .give__field{margin-top:0}`). Checked at 1440/390/320 with no sideways scroll; live Paystack window opens at the right amount. Backup: `wp-content/themes/cohf-child-backup-15.0.1.zip`. |
| 15.0.1 | 22 Dec 2026 | **Header fit.** `wp-adapt.css` set `.brand>span:last-child{white-space:nowrap;font-size:13px}` (0-2-1), so every later `.brand > span` (0-1-1) rule lost: the name stayed on one 238px line in a 200px box and ran into the menu (-7px at 1440, 2px at 1366, 5px at 1180) and under the cart on phones (-53px at 320). The top contact strip (388px, nowrap) was wider than phones under 400px, cutting off the phone number. New `header .brand > span:last-child` rules wrap the name to two lines (min. 28px gap to Home at all desktop widths, 32px to the cart at 320) and wrap the contact strip under 440px. Header and footer switched to the Elementor templates. |
| 15.0.0 | 22 Dec 2026 | **Elementor editing layer** (free Elementor): every section of all 19 page templates is an Elementor widget (97 sections + 13 building blocks, 991 editable sentences, 28 photo slots) generated by `scripts/build-elementor-widgets.py`; `elementor-page.php` layout; Foundation > Elementor set-up screen (build layouts from the design, per-page classic fallback, Elementor header/footer); header and footer split into `template-parts/site-header.php` and `site-footer.php`; `cohf_image_override` filter in `media.php`; `assets/css/elementor.css`. Classic templates unchanged. See `docs/ELEMENTOR.md` |
| 14.21.0 | 20 Oct 2026 | Gallery video support (optional "Video" box on Gallery photos, play button, video plays in the viewer); October 2026 school pad visit added to the top of the gallery once (1 photo, 2 videos from the Media Library, theme-shipped covers) |
| 14.20.0 | 20 Oct 2026 | Programme pages: complete schema graph (organisation, WebPage, BreadcrumbList, Service using the quick answer) added only when Rank Math has not printed them; llms.txt titles decoded (no HTML entities) |
| 14.19.0 | 20 Oct 2026 | Programme "At a glance" answer block (`template-parts/programme-glance.php`) with new editable fields: quick answer, where it runs, delivery, status, facts-checked date |
| 14.18.1 | 20 Oct 2026 | Foundation confirmations: Facebook, map pin, founder, Kiambu; registration details never displayed |
| 14.18.0 | 20 Oct 2026 | SEO/GEO/AEO Phase A: verified-only `sameAs`, office address without another venue's name, map only from a saved verified link, keyword list removed from schema, redundant hreflang removed, explicit search/AI crawler groups in robots.txt (private paths blocked), `/llms.txt` summary (`inc/ai-discovery.php`), full audit set in `docs/seo-audit/` |
| 14.17.1 | 20 Oct 2026 | Login readability: heading no longer clipped (safe centring), larger type, dark 2px field borders, white fields, gold focus ring, bigger buttons, logo above heading, lighter photo overlay with text shadow |
| 14.17.0 | 20 Oct 2026 | Branded international staff login (`inc/login.php`, `assets/css/login.css`, `assets/js/login.js`): split-screen photo panel, RTL-ready, language switcher kept, Caps Lock hint, busy state, styled 2FA code screen with one-time-code autofill, honeypot, no account enumeration, no-cache. Two-step verification (`inc/two-factor.php`) through the official Two Factor plugin: install prompt, 7-day grace then required for staff, Users-screen 2FA column, `COHF_REQUIRE_2FA` emergency switch |
| 14.16.0 | 20 Oct 2026 | Mobile quick-actions bar becomes a floating blurred dock that hides on scroll down and returns on scroll up (WhatsApp button follows), clearer active dot, tactile press, haptic tap, focus ring; Speculation Rules prefetch (moderate) with shop/account exclusions, touchstart/hover prefetch fallback for Safari/Firefox, footer `content-visibility` |
| 14.15.0 | 20 Oct 2026 | Security review: HTTPS redirect, secure cookies, 8h/7d session expiry, password policy (12+ chars), CORS lock for `cohf/v1`, no-store on `cohf/v1`, upload type/double-extension guard, application passwords off, Paystack secret from env var, Cloudflare-aware client IP, rate limit on `/giving-nonce`, salted rate-limit keys, `payment` allowed for Paystack only, extra CSP directives, CI lint + Dependabot, full documentation set |
| 14.14.1 | Oct 2026 | Previous release (see git history) |
| 14.3.0 | 3 Oct 2026 | Fresh giving nonce endpoint, `.htaccess` PHP rule fixed, `X-Powered-By` removed |
| 12.1.0 | 1 Oct 2026 | Anti-spam module and mail circuit breaker |
