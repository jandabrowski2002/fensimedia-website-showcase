# Fensi Media – website for a content marketing studio

**A custom WordPress block theme and plugin for [fensimedia.pl](https://fensimedia.pl), a Polish social media and content production studio.**

[![Live site](https://img.shields.io/badge/live-fensimedia.pl-3E2723)](https://fensimedia.pl)
![Lighthouse desktop 100](https://img.shields.io/badge/Lighthouse_desktop-100-2e7d32)
![Lighthouse mobile 94](https://img.shields.io/badge/Lighthouse_mobile-94-2e7d32)

Client project, 2026: design implementation, development, migration and launch. The new site replaced a page made in a website builder (Hostinger AI Builder) and went live in November 2026. The client edits all content, prices and portfolio items in the WordPress editor without touching code.

> This repository is a showcase. The theme and plugin source code is private (client project). The [code samples](code-samples/) are excerpts from the real codebase.

<p>
  <img src="screenshots/desktop.jpg" width="820" alt="Home page, desktop">
</p>
<p>
  <img src="screenshots/uslugi.jpg" width="405" alt="Services">
  <img src="screenshots/portfolio.jpg" width="405" alt="Portfolio">
</p>
<p>
  <img src="screenshots/mobile.jpg" width="200" alt="Home page, mobile">
  <img src="screenshots/mobile-content-day.jpg" width="200" alt="Service landing page, mobile">
</p>

## What I built

- **Block theme from scratch** (Full Site Editing): design tokens in `theme.json` (colour palette, fluid type scale, spacing scale), 14 templates, 15 block patterns (hero, offer, process, FAQ, testimonials, contact form, portfolio collage), self-hosted fonts with `latin-ext` subsets for Polish characters.
- **Site plugin `fensimedia-core`** with all business logic, so nothing depends on the theme or on clicking settings in third-party plugins:
  - **Portfolio**: custom post type and taxonomy, case studies, category filter that works without JavaScript (plain links, good for SEO) and filters in place with JavaScript.
  - **Prices from one place**: the client changes a price once in Settings and it updates on every page, tile and FAQ answer through a shortcode ([sample](code-samples/packages.php)).
  - **Promo bar** with an end date: disappears by itself, and the page cache expires at midnight after that date.
  - **Mobile contact bar** (call / write), hidden on the contact and thank-you pages.
  - **Blog hidden until the first post** is published: no empty "Blog" link in the menu.
  - **Related service CTA** at the end of each blog post, chosen in the editor.
- **Performance**: photos uploaded straight from a camera are downscaled and converted to WebP on upload ([sample](code-samples/images.php)), font preloading, LiteSpeed Cache purged automatically when settings change.
- **Security hardening** ([sample](code-samples/security.php)): XML-RPC off, usernames hidden from the REST API and author archives, login lockout after 5 failed attempts, comments closed, security headers, file editor disabled.
- **SEO**: LocalBusiness structured data, Open Graph fallback image, `noindex` for duplicate archives, automatic image `alt` text, 301 redirects from every URL of the old site so no search traffic was lost on launch day.
- **Privacy and analytics**: GDPR cookie banner (Complianz) with custom Polish texts; Google Tag Manager tags (GA4, Meta Pixel, lead event) fire only after consent.

## Tech stack

| Area | Technology |
|---|---|
| CMS | WordPress (block theme, Full Site Editing, `theme.json` v3) |
| Code | PHP 8.1+, WordPress hooks / Settings API / Shortcode API, vanilla JavaScript, CSS |
| SEO | Rank Math, custom JSON-LD (LocalBusiness), 301 redirect map |
| Consent and analytics | Complianz, Google Tag Manager, GA4, Meta Pixel |
| Hosting | Managed hosting with LiteSpeed web server and LiteSpeed Cache |
| Workflow | Git, local development, staging site for client review, build script that packs the theme and plugin for deployment |

## Results

- Lighthouse (lab, after the final design): **desktop 100**, **mobile 94**.
- Launch without downtime and with every old URL redirected.
- The client manages content, prices, promotions and portfolio on their own.

## Code samples

| File | What it shows |
|---|---|
| [`packages.php`](code-samples/packages.php) | One source of truth for prices: Settings API with sanitisation, shortcode with Polish number formatting |
| [`security.php`](code-samples/security.php) | Login lockout with transients, XML-RPC off, hidden usernames, security headers |
| [`images.php`](code-samples/images.php) | Downscaling and WebP conversion of uploaded photos with core filters |
| [`theme.excerpt.json`](code-samples/theme.excerpt.json) | Design tokens: palette, fluid font sizes, spacing scale |

## About me

Jan Dąbrowski – .NET, web and Flutter developer.
[jandabrowski.dev](https://jandabrowski.dev) · [jandabrowski77@gmail.com](mailto:jandabrowski77@gmail.com) · [GitHub](https://github.com/jandabrowski2002)
