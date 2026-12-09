# Katherine Scott Private Travel: website

First draft of the WordPress site for Katherine Scott Private Travel, a luxury, enquiry-led travel agency. It is a showcase, not a booking site.

## What is in the repo

| Path | What it is |
|---|---|
| `wp-content/themes/katherine-scott/` | Block theme (Full Site Editing). Colours, fonts and spacing live in `theme.json`; header and footer in `parts/`; page layouts in `templates/`; page content starters in `patterns/`. Fonts (Cormorant Garamond, Jost) are self-hosted, so no Google Fonts call. |
| `wp-content/plugins/ks-private-travel/` | Everything that should survive a redesign: Destinations and Experiences post types, Region taxonomy, the enquiry form, social links, structured data (schema.org) and the starter content importer. |
| `CREDITS.md` | Every draft photo, its photographer and Unsplash page. |

## Pages

Home, About Me, Experiences, Destinations, Personal Escapes and Contact.

- **Personal Escapes** is the blog (WordPress "Posts page"). New escapes are ordinary posts.
- **Destinations** and **Experiences** are pages with an editable introduction followed by a grid of every Destination / Experience entry. Individual entries live at `/destinations/<name>/` and `/experiences/<name>/` and each ends with an "Enquire about …" button that prefills the form.

## Installing on a WordPress site

Requires WordPress 6.5+ and PHP 7.4+.

1. Copy both folders into the site's `wp-content/` (or zip each and upload via Appearance → Themes and Plugins → Add New).
2. Activate the **KS Private Travel** plugin, then the **Katherine Scott Private Travel** theme.
3. Go to **Tools → KS Starter Content → Import starter content**. This creates the pages, 9 destinations, 6 experiences and 3 sample escapes, sets the home page and posts page, and downloads the draft photos into the Media Library.
4. Go to **Settings → Private Travel** and fill in phone, email, location, ABTA/ATOL numbers and the social profile URLs. Blank profiles are hidden; filled ones appear in the footer, on the Contact page and in the structured data (`sameAs`), which links the website to Katherine's existing accounts for Google and AI assistants.
5. Settings → Permalinks: confirm "Post name".
6. Upload a square site icon (Appearance → Editor → Site Identity, or Settings → General): it is also used as the logo in structured data.

## Enquiries

Submissions are saved under **Enquiries** in wp-admin and emailed to the address in Settings → Private Travel (or the admin email). Spam protection: nonce, honeypot, minimum fill time, 5 per hour per IP. Reliable email needs an SMTP plugin (for example WP Mail SMTP) on most hosts.

## SEO and AI search

- JSON-LD on every page: `TravelAgency`, `Person` (Katherine), `WebSite`; plus `BlogPosting`, `TouristDestination`, `TouristTrip`, `AboutPage`, `ContactPage`, `FAQPage` (from the Contact page FAQ) and `BreadcrumbList` where relevant.
- Meta description, Open Graph and Twitter tags are output only when no SEO plugin is active. If you install Yoast, Rank Math, SEOPress or AIOSEO, the plugin steps back from meta tags and keeps only the structured data.
- Page excerpts are used as the hero subtitle and the meta description, so write them for both.

## Draft-stage notes

- Photos are free-licence Unsplash images (see `CREDITS.md`). A few decorative ones in the theme patterns (home introduction, enquiry band, Personal Escapes header, About portrait) are hotlinked from Unsplash's CDN; swap them in the editor for Media Library images before launch.
- All copy is placeholder. Lines starting "Placeholder" need Katherine's own words.
