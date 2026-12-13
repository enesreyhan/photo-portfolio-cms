# Photo Portfolio CMS

**English** | [Türkçe](README.tr.md)

A multilingual portfolio website and admin panel for photographers, written in plain PHP with SQLite (MySQL optional). No build step, no framework: copy one folder to your server and open `/admin/`.

![Homepage with a full-screen slideshow](docs/screenshots/en/site-home.webp)

> All screenshots come from a real site built with this CMS: [enesreyhan.com](https://www.enesreyhan.com). The photographs in them are © Enes Reyhan and are **not** covered by the MIT license.

---

## Contents

- [The website](#the-website)
- [The admin panel](#the-admin-panel)
- [Features at a glance](#features-at-a-glance)
- [Performance](#performance)
- [Requirements](#requirements)
- [Installation](#installation)
- [First settings](#first-settings)
- [Folder structure](#folder-structure)
- [Security notes](#security-notes)
- [License](#license)

How to use each feature, step by step: **[User guide](docs/guide.md)**.

---

## The website

### Homepage

The homepage is a full-screen slideshow, either of photos you pick or of all your works, with the title, place and years of each. The top menu also holds the light/dark theme switch and the language menu.

### Portfolio lists

Each category (Projects, Single images, or anything you create) gets its own list page in the layout you choose. Here each work fills a column with its cover, title, place and years.

![Projects list page](docs/screenshots/en/site-projects.webp)

### Project page

A project opens with its place and years, the title and an introduction text, followed by the photos. Visitors can switch between the **exhibition** view and a **contact sheet**; the counter on the right shows where they are.

![Project page opening](docs/screenshots/en/site-project.webp)

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/site-project-story.webp" alt="Exhibition view: a chapter with its photo and text"></td>
    <td width="50%"><img src="docs/screenshots/en/site-contact-sheet.webp" alt="Contact sheet: every photo of the project as a numbered grid"></td>
  </tr>
  <tr>
    <td><b>Exhibition:</b> photos one after another, with chapters, texts, quotes and diptychs.</td>
    <td><b>Contact sheet:</b> the whole project as a numbered grid.</td>
  </tr>
</table>

### About and contact

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/site-about.webp" alt="About page with biography and portrait"></td>
    <td width="50%"><img src="docs/screenshots/en/site-contact.webp" alt="Contact form"></td>
  </tr>
  <tr>
    <td><b>About:</b> biography, portrait and a timeline of exhibitions, publications and awards.</td>
    <td><b>Contact:</b> a form whose messages land in the admin inbox and your email.</td>
  </tr>
</table>

### Languages

Every language has its own addresses (`/en/…`, `/de/…`) and its own page names. The language switcher can be a dropdown with native names; with more than five languages it gets a search box. Arabic and Urdu pages are laid out right to left: the menu, the drawer and the text are mirrored, and Arabic pages show Arabic-Indic digits.

<table>
  <tr>
    <td width="40%"><img src="docs/screenshots/en/site-language-menu.webp" alt="Language menu with a search box"></td>
    <td width="60%"><img src="docs/screenshots/ar/site-home.webp" alt="The Arabic homepage, laid out right to left"></td>
  </tr>
  <tr>
    <td><b>Language menu:</b> native names and a search box.</td>
    <td><b>Right to left:</b> the Arabic homepage.</td>
  </tr>
</table>

### On the phone

<table>
  <tr>
    <td align="center"><img src="docs/screenshots/en/site-mobile.webp" alt="Homepage on a phone" width="240"></td>
    <td align="center"><img src="docs/screenshots/en/site-mobile-menu.webp" alt="Open menu on a phone" width="240"></td>
    <td align="center"><img src="docs/screenshots/en/site-mobile-project.webp" alt="Project page on a phone" width="240"></td>
  </tr>
</table>

Every page is responsive. On small screens the menu opens with the pages, the theme switch and the languages.

---

## The admin panel

### Setup wizard

The first time you open `/admin/`, the wizard asks for the **setup language** (18 languages), then for the first administrator account. The admin panel and its login screen open in the language you chose.

<table>
  <tr>
    <td align="center"><img src="docs/screenshots/en/setup-language.webp" alt="Choose the setup language" width="360"></td>
    <td align="center"><img src="docs/screenshots/en/setup-account.webp" alt="Create the administrator account" width="360"></td>
  </tr>
  <tr>
    <td align="center">1. Choose the language</td>
    <td align="center">2. Create your account</td>
  </tr>
</table>

### Overview

The first screen shows visitors over the last 30 days (when Google Analytics is connected), published works, media and unread messages, then your recently edited works and the status of maintenance mode, the homepage selection, blog, contact page, legal pages and cookie consent.

![Admin overview](docs/screenshots/en/admin-dashboard.webp)

### Pages

Every page of the site in one list: fixed pages, list pages and each work, with its address, status and place in the menu. The **Menu and preview** tab lets you reorder the menu by dragging.

![Pages](docs/screenshots/en/admin-pages.webp)

### Work editor

Title, short description, place and year for each language, and an introduction text with a rich-text editor. The side panel holds the content type, the page address for each language, the cover with its focal point, the publish date, order, status, an access password and old addresses. The bar at the top switches the content language, and **Translate** fills one language from another.

![Work editor](docs/screenshots/en/admin-editor.webp)

Below it is the **story canvas**: drag photos into order, add chapters, text, quotes and videos, mark the cover, place a photo full width, left or right, pair two photos as a diptych and write a caption for each image. Hide the side panel (Ctrl/Cmd + ]) to give the canvas the whole width.

![Story canvas](docs/screenshots/en/admin-story-canvas.webp)

### Media library

Bulk upload by drag and drop, folders, search and filters (country, city, category, project, year and EXIF data such as camera, aperture, shutter and ISO). Every upload is converted to AVIF and WebP and its EXIF data is read. The world map groups your photos by city. Before you delete a photo, the library tells you where it is used.

![Media library](docs/screenshots/en/admin-media.webp)

### Themes and design editor

26 layouts in four groups (grid, single photo, horizontal, story and list), each previewed with your own photos. **Customise** opens the design editor: colours, fonts, buttons and forms, site title and logo, menu, footer and every page type, with a desktop and phone preview. Changes stay a draft that only you see until you publish them, and the last three published looks can be brought back.

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/admin-themes.webp" alt="Theme gallery"></td>
    <td width="50%"><img src="docs/screenshots/en/admin-customize.webp" alt="Design editor"></td>
  </tr>
  <tr>
    <td><b>Themes:</b> the layout in use and the gallery.</td>
    <td><b>Design editor:</b> sections on the left, live preview on the right.</td>
  </tr>
</table>

### Languages

Add any of 18 ready-made languages with one click, publish or hide it, and choose the default language, the panel language and a fallback language for missing texts. The **Translation table** shows the content of two languages side by side; empty fields can be translated automatically and saved together.

**Available languages:** Turkish, English, Portuguese, Korean, Hindi, Urdu, Malay, French, German, Spanish, Italian, Russian, Chinese, Japanese, Arabic, Greek, Armenian and Western Armenian.

<table>
  <tr>
    <td width="50%"><img src="docs/screenshots/en/admin-languages.webp" alt="Site languages"></td>
    <td width="50%"><img src="docs/screenshots/en/admin-translations.webp" alt="Translation table"></td>
  </tr>
  <tr>
    <td><b>Languages:</b> status, default language and panel language.</td>
    <td><b>Translation table:</b> source and target language side by side.</td>
  </tr>
</table>

### Site settings

**General** (site title and description per language, site owner, contact email, social media, maintenance mode, announcement bar), **Logo**, **Pages & features**, **URL management**, **Languages**, **Privacy** (privacy notice and cookie consent), **Integrations** (Google Analytics, Google Maps) and **Account & backup**.

![Site settings](docs/screenshots/en/admin-settings.webp)

---

## Features at a glance

| Area | What you get |
| --- | --- |
| **Portfolio** | Your own categories, story canvas (photos, chapters, text, quotes, video), cover and focal point, contact sheet, published / unlisted / draft, password-protected works, redirects from old addresses |
| **Homepage** | Slideshow from a curated selection or all works, 26 themes, design editor with draft, publish and undo |
| **Media** | Bulk upload, folders, EXIF, automatic AVIF/WebP, filters, world map, "in use" warning |
| **Languages** | 18 languages for site and panel, addresses per language, right-to-left layout, searchable language menu, fallback language, translation table, automatic translation |
| **Pages** | About, Contact (form + inbox, spam filtering without CAPTCHA), Blog, privacy notice |
| **SEO** | Sitemap with language alternates, RSS/Atom, Schema.org, Open Graph, clean URLs |
| **Admin panel** | Light and dark theme, quick search (Ctrl/Cmd + K), keyboard shortcuts, works on a phone |
| **Other** | Cookie consent (analytics only after consent), Google Analytics 4 statistics in the panel, maintenance mode, announcement bar, database backup download, login rate limiting |

---

## Performance

[PageSpeed Insights](https://pagespeed.web.dev/analysis/https-www-enesreyhan-com/bb3tm1ul696frarrvs5dl8) results for [enesreyhan.com](https://www.enesreyhan.com) (December 2026):

| | Performance | Accessibility | Best Practices | SEO |
| --- | :---: | :---: | :---: | :---: |
| **Mobile** | 100 | 100 | 100 | 100 |
| **Desktop** | 100 | 100 | 100 | 100 |

---

## Requirements

- PHP **8.1+** (8.2+ recommended)
- PHP extensions: `pdo_sqlite`, `gd` (with AVIF support for AVIF output), `mbstring`, `json`
- Optional: `curl` and `openssl` (Google Analytics, automatic translation), `exif`
- Apache/LiteSpeed (via `.htaccess`) or PHP's built-in server (for development)

## Installation

### Try it locally

```bash
git clone https://github.com/enesreyhan/photo-portfolio-cms.git portfolio
cd portfolio
./start.sh            # or: php -S localhost:8000 router.php
```

Open `http://localhost:8000/admin/` in your browser.

### Install on a server (cPanel / shared hosting)

1. Download the latest release from the [Releases page](https://github.com/enesreyhan/photo-portfolio-cms/releases/latest) (**Source code (zip)**) and unzip it.
2. Upload the **contents** of the unzipped folder to your domain's root folder (`public_html`).
3. Make sure PHP can write to that folder (`site.db`, `uploads/` and `processed_images/` are created there).
4. Open `https://yourdomain.com/admin/`.

### First run

1. **Choose the setup language.** The admin panel opens in this language.
2. **Create the administrator account:** username, your name (shown in copyright and legal notices), email, password.
3. The panel opens. The site already has About and Contact pages and a menu. Create your portfolio categories (e.g. Projects, Series) under **Pages › New › New list page**, then add your works.

The database (`site.db`) is created automatically on the first request; no separate install step is needed.

### Forgot your password?

```bash
php scripts/reset-password.php <username>
```

### Using MySQL (optional)

SQLite is the default. For MySQL, set these server environment variables: `DB_DRIVER=mysql`, `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` (see `config.php`).

## First settings

- **Site settings › General:** site title, description, site owner, email, phone, social media.
- **Site settings › Logo:** upload your symbol, full logo and favicon.
- **Themes:** pick a layout and adjust it with **Customise**.
- **Site settings › Languages:** add or hide site languages; change page names and addresses under **URL management**.
- **Site settings › Privacy:** privacy notice and cookie consent, before you add Google Analytics.

## Folder structure

| Folder | Contents |
| --- | --- |
| `admin/` | Admin panel |
| `includes/` | Shared PHP code, views (`views/`), language files |
| `api/` | Contact form endpoint |
| `assets/brand/` | Default symbol, favicon and portrait placeholder |
| `scripts/` | Command-line tools (image conversion, media sync, password reset) |
| `docs/` | User guide and the screenshots in these READMEs |
| `uploads/`, `processed_images/` | Uploaded and converted images (created automatically, not in the repository) |

The `includes/private/` folder is not part of the repository; you can use it for site-specific modules (such as old URL redirects). When it is missing, those features are simply off.

## Security notes

- `site.db`, `.env*` and backup files are blocked from web access via `.htaccess`; still, keep the database outside the web root if you can.
- The admin panel limits login attempts and uses CSRF protection. Password-protected works share the same attempt limit.
- Passwords for protected works are stored hashed, so the admin cannot show them again. If you forget one, set a new password.
- HTML in page and work content is cleaned before it is shown: scripts, event handlers (`onclick` and the like) and `javascript:` links are removed, and only YouTube and Vimeo embeds are kept. Embed codes from other services (Instagram, Spotify, Google Maps…) are dropped.
- Set the domains your site answers to, so a forged `Host` header cannot leak into links, the sitemap or emails. Use the `ALLOWED_HOSTS` environment variable (`ALLOWED_HOSTS=example.com,www.example.com`) or an `includes/private/hosts.php` file that returns an array (`<?php return ['www.example.com', 'example.com'];`). The first name is used when an unknown host arrives. If neither is set, every host is accepted.

## License

The code is MIT licensed, see [LICENSE](LICENSE). The fonts (JetBrains Mono, Space Grotesk, Zed) are distributed under their own open licenses (SIL OFL). The photographs in `docs/screenshots/` are © Enes Reyhan, all rights reserved.
