# Katherine Scott Travel Collection: website

First draft of the WordPress site for Katherine Scott Travel Collection, a luxury, enquiry-led travel agency. It is a showcase, not a booking site.

## What is in the repo

| Path | What it is |
|---|---|
| `wp-content/themes/katherine-scott/` | Block theme (Full Site Editing). Colours, fonts and spacing live in `theme.json`; header and footer in `parts/`; page layouts in `templates/`; page content starters in `patterns/`. Fonts (Cormorant Garamond, Jost) are self-hosted, so no Google Fonts call. |
| `wp-content/plugins/ks-private-travel/` | Everything that should survive a redesign: Destinations and Experiences post types, Region taxonomy, the enquiry form, social links, structured data (schema.org) and the starter content importer. |
| `CREDITS.md` | Every draft photo, its photographer and Unsplash page. |

## Pages

Home, About Me, Experiences, Destinations, Postcards, Testimonials and Contact. In the desktop menu, Home is the logo and Contact is the envelope icon; both, and Testimonials, appear as text links in the mobile menu and the footer.

- **Postcards** is the blog (WordPress "Posts page"). New postcards are ordinary posts.
- **Destinations** and **Experiences** are pages with an editable introduction followed by a grid of every Destination / Experience entry. Individual entries live at `/destinations/<name>/` and `/experiences/<name>/` and each ends with an "Enquire about …" button that prefills the form.

## Installing on a WordPress site

Requires WordPress 6.5+ and PHP 7.4+ (tested on WordPress 7.2 with PHP 8.3; passes the WordPress coding standards and PHPCompatibility checks for PHP 7.4 to 8.4).

1. Copy both folders into the site's `wp-content/` (or zip each and upload via Appearance → Themes and Plugins → Add New).
2. Activate the **KS Travel Collection** plugin, then the **Katherine Scott Travel Collection** theme.
3. Go to **Tools → KS Starter Content → Import starter content**. This creates the pages, 9 destinations, 10 experiences and Katherine's 3 postcards (Maldives, Uganda, Puglia), sets the home page and posts page, and downloads the photos into the Media Library. It works in short passes and carries on by itself for a few minutes: keep the page open until it says Done.
4. Go to **Settings → Travel Collection** and check phone (07805 756309), email and enquiry address (enquiries@katherinescott.travel) and location, which are pre-set, the agency and its memberships and the social profile URLs. Blank profiles are hidden; filled ones appear in the footer, on the Contact page and in the structured data (`sameAs`), which links the website to Katherine's existing accounts for Google and AI assistants.
5. Settings → Permalinks: confirm "Post name".
6. Upload a square site icon (Appearance → Editor → Site Identity, or Settings → General): it is also used as the logo in structured data.

### Updating a site that is already set up

Upload the new plugin zip (Plugins → Add New → Upload → *Replace current with uploaded*), then **Tools → KS Starter Content → Apply changes**. Keep the page open until it says Done; if it is interrupted, press the button again and it resumes. It works from any earlier version (`includes/site-update.php`) and applies:

- 1 January 2027, search (version 0.12.0; no theme upload needed): the line over the home page heading reads "Luxury travel agent · Harrogate"; a short "Your luxury travel agent in Harrogate" section sits before Postcards (added once, so it stays away if it is deleted); About Me says thirty years in travel, not in luxury travel. The Google titles and descriptions need no button: see "Google listings" below.
- 1 January 2027: Instagram link (version 0.11.1).
- 1 January 2027 (version 0.11.0 with theme 0.3.0; **upload the plugin first**, because the theme's header uses its `[ks_contact_icons]`): envelope, telephone and WhatsApp icons replace the Enquire button; the registered office shows only on the terms page; new Facebook link, LinkedIn and Google Business Profile; Formula 1 cars at Austin as the main picture of Sporting Journeys, with its licence credit; all holidays are described as covered by ATOL and/or ABTA (footer, FAQs, About Me, terms); WhatsApp on the privacy policy. Hand-edited passages are left alone and reported, as is any other page that still shows the address and a header customised in the Site Editor.
- 31 December 2026: one larger, solid gold "Start an enquiry" button in the home page hero; "Discover the difference" is removed (version 0.10.2). It runs once: later edits to the button are kept.
- 31 December 2026: Privacy policy covers card payments, newsletters and the 24-month limit; the terms give Select World Travel's legal name (version 0.10.0). Only those passages change on pages already created, and only where they have not been edited.
- 31 December 2026: Privacy policy page at `/privacy-policy/` (version 0.9.0), adapted from Select World Travel's. It takes over the unedited draft WordPress makes at that address, is set as the site's privacy page, and is written once. **It says the site has no analytics, advertising or tracking cookies, that Hostinger runs the hosting and email, and that some photos come from Unsplash: update the page before changing any of these.**
- 31 December 2026: Terms and conditions page, new FAQs, footer company wording, Harrogate and Leeds, and new main pictures for Experiences, Destinations, Sporting Journeys and Wellness (version 0.8.0; the footer link to the terms comes with theme 0.2.5; 0.8.2 adds the embossed footer logos; 0.8.5 calls Katherine a partner of Select World Travel, and the terms say she works in partnership with Select and acts as its agent when arranging a booking, on pages already created too). The terms page and the FAQs are written once: later edits in WordPress are never overwritten.
- 29 December 2026: five client testimonials and the Testimonials page (version 0.7.0; the menu and footer links to it come with theme 0.2.4).
- 29 December 2026: Katherine's own text and photos on six Experiences (Yachts & Private Charters, Villas & Private Homes and Private Aviation are renamed Crewed Yachts & Private Charters, Villa Stays and Private Jets), the new Sporting Journeys & VIP Events, nine new Destinations, and new main pictures for Destinations and Grand Rail Journeys. The nine sample place pages become drafts and their addresses forward to the new pages.
- 24 December 2026: Maldives photo on About Me, new line on Destinations, new Villas photo, Wellness in place of City Breaks, and the ABTA, IATA, ATOL, AITO and Facebook details.

Each step replaces only the original text or photo; anything edited by hand is left alone and listed on screen. Page edits can be undone from the page's revisions and City Breaks can be restored from the Bin. Do not use *Import starter content* on a live site: it resets the site title, tagline and home page setting.

### ABTA, IATA, ATOL and AITO

The memberships belong to Select World Travel, the agency Katherine works through, so the site always names that agency beside them (Settings → Travel Collection). ABTA's Code of Conduct (6E) forbids presenting a non-member as a member, and the CAA requires agents to name the ATOL holder (ORS3, Agency Term 2.2). For the same reason they are not in the structured data. If the agency field is blank the site still says Select World Travel.

Versions 0.4.0 to 0.7.0 blanked the agency, IATA and AITO settings when *Apply changes* was pressed. From 0.7.1 the plugin fills them in once by itself (`kspt_repair_settings()`); anything cleared after that stays cleared.

The four logos in `assets/logos` of the plugin (ABTA, ATOL, IATA, AITO) are tonal, embossed versions of the files Ian supplied on 31 December 2026, at Ian's request; Ian confirmed on 24 December that Katherine has permission to show the logos. They are transparent and made for the footer's slate, so remake them if that colour changes. Each appears while its number is set. AITO is shown without its strapline, at Ian's request; it was made from the sharp vector file of the same logo he sent on 24 December. To remake a logo, run `tools/emboss-logo.py`. The files are larger than shown: since 0.10.1 they are displayed at three quarters of their first size. The earlier full-colour files are in the repository's history (plugin 0.8.0).

**Each January**, update the dates on the Sporting Journeys page: edit the block named "Sports calendar: update each year".

To swap a stock photo: open the postcard or experience, then Featured image → Replace. Cards, page header and social sharing image all follow.

## Google listings

Every page has a search title and description separate from the lines shown on the page. Defaults are in `includes/search-listings.php`; the **Google listing** box under each page, postcard, destination and experience overrides them, and a blank field goes back to the default. A new page without either uses "Page name | Katherine Scott".

- First target, chosen by Ian on 1 January 2027: **luxury travel agent Harrogate**. The home page is the page for it. Do not add near-identical pages for other towns: Google's spam policies call those doorway pages.
- Settings → Travel Collection takes the verification codes for Google Search Console and Bing Webmaster Tools. They set no cookies.
- Category, tag, region and date lists are `noindex` and out of the sitemap.
- FAQ markup stays but earns no special result: Google retired FAQ rich results in May 2026. `/llms.txt` is harmless and Google says it does not use it.

## Testimonials

Add them under **Testimonials** in wp-admin: title = client name as shown ("Sarah & James, London"), content = the quote, excerpt = the trip. The **Review details** box in the sidebar holds the date written, the stars, an optional shorter version for the carousel and the Google link.

- The **carousel** (shortcode `[ks_testimonials]`, on Home and About Me) shows the 12 newest, in the shorter version where there is one. The **Testimonials page** (`/testimonials/`, shortcode `[ks_testimonials_list]`) shows all of them in full.
- **Newest first**, by the date written. Without a date, the day the testimonial was added sets its place and no date is shown. Testimonials of the same day follow the Order field.
- The page is linked under the carousel, in the footer and in the mobile menu; the desktop menu is unchanged.
- Hold each client's permission and contact details before publishing (CAP Code rules on testimonials), and never show stars a client did not give.

Google reviews, now: paste the Google reviews link into Settings → Travel Collection to show "Read all reviews on Google" under the carousel and the list. Tick "This is a Google review" on a testimonial for the badge.

Google reviews, later: feed them in through the `kspt_testimonials` filter; sorting happens after it, so new reviews go to the front without touching the page or the carousel. Each item needs `quote`, `name` and `date` (Y-m-d), plus `stars`, `source` = `google` and `url`. Two official sources, checked 29 December 2026:

| | Business Profile API | Places API (New) |
|---|---|---|
| Reviews returned | All, 50 a page | At most 5 |
| Order | Newest first by default | By relevance only |
| Needs | Owner's or manager's Google sign-in, a verified profile active for 60+ days, and Google's approval | An API key |
| Storage | Up to 30 days, unaltered | None, apart from the place ID |

The Business Profile API is the one that fits "newest first". No review schema is output, because Google gives no stars to reviews of a business on its own site.

## Enquiries

Every "Enquire" button leads to one form, `[ks_enquiry_form]` on the Contact page (`/contact/#enquiry`). Destination and experience pages link to it with `?interest=<name>` so the form arrives prefilled.

What happens on submit:

1. The enquiry is **saved first** under **Enquiries** in wp-admin (private, with email and phone columns), so a lead survives even if email fails. The list shows "Failed: reply from here" when an email could not be sent.
2. It is **emailed** to Settings → Travel Collection → *Send enquiries to* (default `enquiries@katherinescott.travel`) with **Reply-To set to the client**, so Katherine just presses Reply.
3. Optionally the client gets a short **acknowledgement** (Settings → *Email each client a short confirmation*). Off by default: turn it on only after SMTP and DNS below are done, or it will land in clients' spam folders.
4. The visitor sees a thank-you message. If something is wrong (missing name, bad email, no consent tick) the form comes back with their answers still filled in.

Spam protection, no third-party scripts: honeypot field, minimum fill time (3 s), strict validation (dropdowns accept only their own options, length limits), five enquiries per hour per connection (after that the visitor is shown the phone number and email instead). A nonce is checked for logged-in users only: WordPress nonces are the same for every logged-out visitor, so they stop no bot, and they expire on cached pages, which would silently reject real clients. If spam gets through later, add Cloudflare Turnstile or Akismet rather than a CAPTCHA.

Stored enquiries are included in Tools → Export / Erase Personal Data (UK GDPR). 

**Kept for 24 months after the final contact, then deleted for good** (`includes/enquiry-retention.php`, checked daily; the Privacy policy page states the same limit, so change both together). The website cannot see emails or calls, so it counts from the enquiry date, a later enquiry from the same address, or the **Last contact** date set on the enquiry, whichever is latest. Katherine is emailed a list at least 30 days before; if that email fails, nothing on it is deleted. Copies in the mailbox are not touched.

**Newsletter:** the form has a separate, optional, unticked box. The Newsletter column under Enquiries shows who ticked it, and the wording and time are stored with the enquiry as the record of consent (`_kspt_news`). Nothing is sent and no list is kept by the website: that needs a mailing service, which must then be named on the Privacy policy page, with any open or click tracking it does.

### Email deliverability (do this before launch)

WordPress sends with PHP `mail()` by default. On shared hosting that mail is often unauthenticated and lands in spam or disappears. Before launch:

1. Install an SMTP / transactional email plugin (for example WP Mail SMTP, FluentSMTP or Post SMTP) and connect it to the mailbox provider for `katherinescott.travel` (Google Workspace, Microsoft 365) or a transactional service (Brevo, Postmark, Mailgun, Amazon SES).
2. In the `katherinescott.travel` DNS add **SPF** (authorise that sender), **DKIM** (the signing key the provider gives you) and **DMARC** (start with `v=DMARC1; p=none; rua=mailto:...`, tighten to `quarantine` once reports are clean). Google and Yahoo have required SPF/DKIM/DMARC for bulk senders since February 2024, and unauthenticated mail is increasingly rejected.
3. Send a test enquiry and check it arrives in the inbox, not spam, with Reply-To pointing at the client.

## SEO and AI search

- **Registered office:** SI 2015/17, regulation 25, requires it somewhere on a company's website, so it must stay on the terms page, which the footer links to from every page.

- **One JSON-LD graph** on every page: `TravelAgency` (phone in +44 form, email, Harrogate address, `areaServed`, `sameAs` → Instagram and any other profile filled in), `Person` (Katherine), `WebSite`; plus `BlogPosting`, `TouristDestination`, `TouristTrip`, `AboutPage`, `ContactPage`, `FAQPage` and `BreadcrumbList` where relevant. FAQ answers that still start with "Placeholder" are left out.
- **SEO plugins:** with Yoast, Rank Math, SEOPress or AIOSEO active, this plugin stops printing meta description, canonical and Open Graph tags, and switches off the SEO plugin's own JSON-LD, so there is never a second, competing Organization. To keep the SEO plugin's schema instead: `add_filter( 'kspt_output_schema', '__return_false' );`.
- Without an SEO plugin: meta description, Open Graph/Twitter tags, and canonicals for the Postcards page and archives (WordPress core already handles posts and pages).
- **Indexing:** core sitemap at `/wp-sitemap.xml` without the user sitemap (which would publish the admin login name); author archives redirect to About Me; search results and form result URLs (`?enquiry=`, `?interest=`) are `noindex`.
- **/llms.txt** is generated from live content (summary, contact details, every page, destination, experience and postcard). It costs nothing to serve, but no major AI search engine has said it reads it, so treat it as a bonus, not a strategy.
- Page excerpts are used as the hero subtitle and the meta description, so write them for both.

## Performance

- Fonts are self-hosted with `font-display: swap`; the two faces used above the fold (Cormorant 500, Jost 300) are preloaded.
- JavaScript is two small deferred files (mobile menu fallback, testimonials carousel, the latter only on pages that show it). No jQuery.
- Emoji scripts, the generator tag, RSD and shortlink tags are removed (`includes/lean-head.php`).
- Draft Unsplash images get a responsive `srcset`, so phones download a phone-sized hero. Media Library images get this from WordPress automatically.
- Nothing in the theme or plugin varies per visitor, so full-page caching (host cache, LiteSpeed Cache, WP Super Cache) is safe, including on the Contact page.

## Draft-stage notes

- Photos are free-licence Unsplash images (see `CREDITS.md`). A few decorative ones in the theme patterns (home introduction, enquiry band, Postcards header, About portrait) are hotlinked from Unsplash's CDN; swap them in the editor for Media Library images before launch.
- Header, footer and page links are root-relative (`/contact/`), so install WordPress at the domain root, not in a subfolder.
- The Destinations, seven Experiences, three postcards, About Me and the testimonials are genuine. The Expedition Cruise, Ski and Wellness copy is a draft for Katherine to check. Lines starting "Placeholder" need Katherine's own words.
