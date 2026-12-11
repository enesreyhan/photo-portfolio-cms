# User guide

**English** | [Türkçe](guide.tr.md)

How to do the everyday work in the admin panel. For installation, see the [README](../README.md).

## Contents

- [Add a work](#add-a-work)
- [Build the story](#build-the-story)
- [Publishing status and protected works](#publishing-status-and-protected-works)
- [Old addresses and redirects](#old-addresses-and-redirects)
- [Homepage](#homepage)
- [Themes and the design editor](#themes-and-the-design-editor)
- [Languages and translation](#languages-and-translation)
- [Blog, About and Contact](#blog-about-and-contact)
- [Media library](#media-library)
- [Statistics](#statistics)
- [Privacy and cookies](#privacy-and-cookies)
- [Maintenance mode and announcements](#maintenance-mode-and-announcements)
- [Backup](#backup)
- [Shortcodes in text](#shortcodes-in-text)
- [Keyboard shortcuts](#keyboard-shortcuts)
- [Command-line tools](#command-line-tools)
- [Feeds and SEO](#feeds-and-seo)

---

## Add a work

1. Create a list page first if you have none: **Pages › New › New list page** (for example "Projects" or "Series"). Each list page is a category with its own address.
2. Open the category under **Portfolio** and add a new work.
3. Fill in the title, short description, place and year for each language, and the introduction text.
4. In the side panel choose the **cover image**. Click the cover to set its **focal point**: the part of the photo that stays in view when the image is cropped. **Reset to center** removes it.
5. Check the **page address** for each language (`/en/your-work/`). Left empty, it is made from the title when you save.
6. Save with the button or **Ctrl/Cmd + S**.

**Order** decides the position in lists: lower numbers come first. **Publish date** is shown on the site and orders the RSS and Atom feeds.

## Build the story

The **story canvas** below the editor is the body of a project page. Add blocks and drag them into order:

| Block | Use |
| --- | --- |
| Photo | One image with a caption. Layouts: full width, diptych (two photos side by side), left, right |
| Chapter | A title and a short lead that open a new part of the story |
| Text | A paragraph between photos; a left or right text pairs with the block next to it |
| Quote | A highlighted sentence |
| Video | A YouTube video |

Each photo has its own caption and focal point, and can be made the cover. The grid view shows all photos as thumbnails, which is the quickest way to reorder a long project.

## Publishing status and protected works

| Status | Who sees it |
| --- | --- |
| Published | Everyone; shown in lists, on the homepage and in the sitemap |
| Unlisted | Anyone with the link; left out of lists, the homepage, the sitemap and previous/next links |
| Draft | Only you, while logged in |

**Access password** locks a work behind a password screen (not indexed by search engines). A visitor who enters it stays unlocked for the session. Passwords are stored hashed, so they cannot be shown again: if you forget one, set a new one. Wrong passwords share the admin login limit: 5 failed tries from one address lock it for 15 minutes.

## Old addresses and redirects

When you rename a work, add its previous address under **Old addresses (redirect here)**, for example `/en/old-name/`. Visitors and search engines that open the old address are sent to the new one with a permanent (301) redirect, so links and rankings are kept.

Page and category names, and their addresses in every language, are edited under **Site settings › URL Management**.

## Homepage

**Themes › Customize › Home page › Homepage shows** decides what the homepage shows:

- **Homepage selection:** only the photos you pick under **Homepage selection** in the sidebar. Each slide has a photo, a title and description per language, a place, a year, an optional link and an order. **Import from portfolio** adds a work's cover in one step. Slides that point to an unpublished work are hidden.
- **All work:** every published work that has a cover, newest first.

## Themes and the design editor

**Themes** shows 26 layouts, each previewed with your own photos. Click one to see what it offers, then **Customize** to open the design editor.

- The editor has a **Basic** tab for the main choices (background, text and accent colour, fonts) and an **Advanced** tab with every setting, section by section.
- Nothing changes for visitors until you press **Publish**. Until then your edits are a draft that only you see in the preview; **Discard changes** throws the draft away.
- **Which page:** list pages and project pages share one set of settings. Pick a single page and press **Give this page its own settings** to style it separately; **Use shared settings** returns it to the common look.
- After publishing, the last three looks are kept. The bar at the top of **Themes** offers **Revert to previous look**.

## Languages and translation

- **Site settings › Languages** adds languages (18 ready-made ones, including Arabic and Urdu, which are written right to left), publishes or hides them, and sets the **opening language** of the site root, the **panel language** and the style of the language switcher.
- Every language has its own addresses: `/en/…`, `/de/…`. The site root sends a visitor to the language they used last, then to their browser language (if that option is on), then to the opening language.
- Each language has a **fallback language**: when a text is missing, the fallback text is shown instead of an empty space.
- When a hidden or removed language is opened, the site can redirect to the default language or answer "not found".
- **Translation table** (next to Languages) lists the content of all languages side by side. Empty fields can be filled by automatic translation and saved in bulk.

Automatic translation uses Google Translate's free service, with MyMemory as a fallback. No API key is needed. To get a higher daily quota, the site's contact email is sent to MyMemory with each request.

## Blog, About and Contact

- **Blog:** turn it on under **Site settings › Pages & Features**. Posts have a title, address, excerpt, topic or place, body, cover with focal point, status (published, unlisted, draft), date and order. The look of the blog is set in the design editor.
- **About:** biography, portrait and a timeline of exhibitions, magazines, books, press, TV and awards, with year, link and venue for each entry.
- **Contact:** the form saves every message to **Messages** and emails it to the contact address from **Site settings › General**. Mail is sent with PHP `mail()`, so your server must be able to send mail; on a local machine nothing is sent. Spam is filtered without a CAPTCHA: hidden trap fields, a time check, a link limit and a per-address limit (5 messages in 10 minutes, 15 a day). A map can be shown on the contact page with a Google Maps API key (**Integrations**).

## Media library

- Drag files into the library to upload many at once. Every upload is converted to AVIF and WebP, and its EXIF data (camera, lens, aperture, shutter, ISO, date) is read.
- Folders, search and filters (country, city, year, camera…) help with large archives. Press `/` to jump to the search box.
- Before you delete a photo, the library shows where it is used.
- **Site settings › Pages & Features** sets how photos are viewed on the site: full-screen viewer, its buttons (counter, slideshow, zoom, camera and EXIF info) and right-click/drag protection.

## Statistics

There are two separate steps:

1. **Tracking:** enter your Google Analytics 4 **Measurement ID** (`G-XXXXXXXXXX`) under **Site settings › Integrations**. Analytics loads only after a visitor accepts cookies.
2. **Statistics page:** to see the numbers inside the panel, open **Statistics** and enter the GA4 **Property ID** (digits only) and a Google Cloud **service account JSON key**. Enable the Analytics Data API, create the service account, download its key and add the account's email as a Viewer in Google Analytics. **Test connection** checks the setup. Until it works, the page shows sample data.

## Privacy and cookies

**Site settings › Privacy**:

- **Legal pages** adds a privacy notice; its text is edited per language.
- **Cookie consent** shows a banner (a box in the corner or a full-width bar) with texts per language and a policy link. Accept and Reject have equal weight, analytics stays off until the visitor accepts, and the choice is kept for 180 days. Visitors can change it from the "Cookie Preferences" link in the footer. **Ask everyone again** resets all choices, for example after you change the policy.

## Maintenance mode and announcements

Both are under **Site settings › General**:

- **Maintenance mode** shows visitors a page with your title and message (per language) and tells search engines to come back later (HTTP 503). While logged in you still see the site, with a "maintenance mode active" mark.
- **Announcement bar** puts a short message, with an optional link and end date, at the top of every page.

## Backup

**Site settings › Account & Backup › Database Backup & Download** downloads the whole database (`site.db`). Photos are not in it: back up the `uploads/` folder separately (`processed_images/` can be rebuilt from the originals). To restore, put the downloaded file back in place of `site.db` on the server.

The same tab changes the admin password (at least 10 characters). If you cannot log in, see [Forgot your password?](../README.md#forgot-your-password) in the README.

## Shortcodes in text

Text fields accept Markdown and these shortcodes:

```text
{{ image(path="/uploads/photo.jpg", alt="Description", caption="Caption under the photo") }}
{{ youtube(id="VIDEO_ID") }}
```

`path` is required for `image`; `alt` and `caption` are optional. Single or double quotes both work, and an apostrophe inside double quotes is kept (`caption="A vendor's stall"`). YouTube videos are embedded from the privacy-enhanced `youtube-nocookie.com` domain.

HTML is cleaned before it is shown: scripts, event handlers and `javascript:` links are removed, and only YouTube and Vimeo embeds are kept.

## Keyboard shortcuts

| Keys | Action |
| --- | --- |
| Ctrl/Cmd + K | Quick search: pages, works, settings |
| Ctrl/Cmd + S | Save the current form |
| Ctrl/Cmd + Shift + D | Dark / light panel |
| Ctrl/Cmd + [ | Collapse the sidebar |
| Ctrl/Cmd + ] | Show or hide the side panel of the work editor |
| / | Search in the media library |
| Esc | Close a dialog |

## Command-line tools

Run them from the site folder with `php scripts/<name>.php`.

| Script | What it does |
| --- | --- |
| `reset-password.php <username>` | Sets a new admin password (read from the keyboard, at least 10 characters) |
| `convert_all_images.php` | Creates missing AVIF/WebP versions of every original; can run from cron |
| `sync_media.php` | Adds photos that were copied into `uploads/` by hand to the media library |
| `export_to_sql.php` | Writes the content to `database.sql` in MySQL format, for moving to MySQL |
| `i18n_check.php [code]` | For developers: lists interface texts missing from the language files |

## Feeds and SEO

| Address | Content |
| --- | --- |
| `/sitemap.xml` | Every published page in every language, with language alternates |
| `/rss.xml`, `/atom.xml` | Feeds of the latest works |
| `/robots.txt` | Allows everything except `/admin/` and points to the sitemap |

Pages carry Open Graph and Schema.org data. The image shown when a page is shared is set under **Site settings › Logo › Social Share Preview Image**; a work uses its own cover.
