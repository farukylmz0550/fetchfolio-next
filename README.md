# FetchFolio Next

**FetchFolio Next** is a customizable WordPress theme inspired by terminal-based system information tools such as Fastfetch and Neofetch.

It preserves the design philosophy, user experience, and functionality of the original [FetchFolio](https://github.com/farukylmz0550/fetchfolio) while providing a technically improved, sustainable, and modern WordPress theme. FetchFolio Next is an independent project with its own architecture, development standards, and technical infrastructure.

- **Repository:** `fetchfolio-next`
- **Project type:** WordPress Theme
- **License:** GPL-3.0
- **Target version:** 1.6.0

## Design Principles

- Terminal-inspired aesthetics
- Text-oriented interface
- Simple and intuitive navigation
- ASCII Art support with ANSI color codes and per-character `{color}` markers
- Extensive user customization through the WordPress admin GUI
- Lightweight, fast, and accessible interface

FetchFolio Next is a standalone WordPress theme. It does not depend on a companion plugin.

## Features

### Terminal Identity

- Terminal-like text layout with a `fetch@folio` section
- Text-based social links (`[gh]`, `[yt]`, `[mk]`, ...)
- ASCII Art that scales to any screen size without scrolling, preserving character proportions, ANSI colors, and per-character `{color}` markers

### Customization (GUI only)

All customization is available through the WordPress administration panel — no CSS, PHP, HTML, or JavaScript editing is required:

- Homepage content: `fetch@folio`, section rows (order, target pages, labels, texts), ASCII Art (with its left/right position), social links
- Color palettes: predefined and custom palettes, plus named color profiles you can save, apply and delete
- ANSI colors: all 16 standard colors managed independently from the site palette (edited on the ASCII Art tab)
- Typography: system, monospace, and proportional fonts for headings, body, and terminal sections
- Blog list layout: cards, table rows, or compact lines
- Live preview of colors, ANSI colors, and typography while editing
- Per-tab and global restore-defaults buttons
- Import and export of all settings as JSON

### WordPress Compatibility

Pages, posts, post authors, categories, tags, archives, 404 page, navigation, standard content editing, blog list layout variants (cards, table rows, compact lines), and RSS/Atom feeds. Comments are removed while the theme is active (no comment UI, feeds, or REST routes).

### License and Privacy

- `/licenses` — theme-owned license page (GPL-3.0 full text and third-party attributions), not editable in the dashboard and not linked from the homepage
- `/privacy-policy` — user-editable privacy policy page created on first activation
- Consent banner — keeps the visitor's choice in the browser; when the WP Consent API plugin is active the choice is also recorded for consent-aware plugins (such as WP Statistics) under an opt-in model

### SEO and Structured Data

Semantic HTML, proper heading hierarchy, SEO titles, meta descriptions, canonical URLs, image alt text (filename-based defaults for new uploads), and JSON-LD structured data (`WebSite` on the homepage, `BlogPosting` on posts, `WebPage` on pages).

### URL Structure

| Content | URL |
|---|---|
| Homepage | `https://example.com/home` |
| About | `https://example.com/about` |
| Projects | `https://example.com/projects` |
| Blog post | `https://example.com/blog/example-post` |
| License page | `https://example.com/licenses` |
| Markdown output | `/home.md`, `/about.md`, `/blog/example-post.md`, `/licenses.md` |

Technical files retain their extensions: `/robots.txt`, `/llms.txt`, `/ai.txt`, `/sitemap.xml`, `/security.txt` (also at `/.well-known/security.txt`), `/.well-known/ai-catalog.json`, `/.well-known/api-catalog`, `/.well-known/openapi.json`, `/.well-known/agent-skills/index.json`. The theme also reserves `/health`, so a page with that slug is not reachable.

### Markdown Support

HTML-to-Markdown conversion is served through `.md` URLs for the homepage, pages, and posts, preserving headings, lists, tables, links, images with alt text, code blocks, and post metadata. The regular page URLs return the same Markdown to clients that send `Accept: text/markdown`.

### AI and Bot Accessibility

- Server-side HTML generation; core content available without JavaScript
- Automatically generated `robots.txt`, `llms.txt`, and `ai.txt`
- `ai.txt` declares an AI usage policy: search and retrieval allowed, training prohibited, attribution required
- `robots.txt` states the same policy as a machine-readable `Content-Signal` line
- `/.well-known/ai-catalog.json` lists these files, the sitemap, and the Markdown entry points for AI agents, plus the site's MCP Server Card when `/mcp/server-card` really serves one
- `/.well-known/api-catalog` (RFC 9727) points to an OpenAPI 3.1 description of the public WordPress REST endpoints and to the `/health` status
- `/.well-known/agent-skills/index.json` publishes a skill that explains how to read the site

### Sitemap

Automatic `/sitemap.xml` including the homepage, published pages, published posts, and public archives — drafts, private content, and admin pages excluded.

### Accessibility

Full keyboard navigation, screen reader compatibility, sufficient color contrast, visible focus indicators, reduced-motion support, and no reliance on color alone.

### Content Portability

Posts and pages use the standard WordPress content system. All theme settings, ASCII Art, and social links are exportable so switching themes never breaks content.

## Requirements

- WordPress 6.4 or later
- PHP 8.0 or later
- No required third-party plugins

## Installation

1. Download or clone this repository.
2. Place the theme folder into `wp-content/themes/`.
3. Activate **FetchFolio Next** in **Appearance → Themes**.
4. Configure the theme through the administration panel.

## Development

See [AGENTS.md](AGENTS.md) for architectural decisions, coding standards, file responsibilities, testing requirements, and development rules.

Key rules:

- One file, one responsibility
- Minimal external dependencies
- WordPress security standards (validation, escaping, capability checks, nonces)
- All documentation in English
- No GitHub Actions workflows
- No releases, tags, or GitHub Releases without explicit user authorization

## Third-Party Attributions

Third-party technologies, libraries, code, and resources requiring attribution are credited here and on the theme's license page at `/licenses`. The project's GPL-3.0 license does not override the licensing requirements of third-party components.

### Technologies used

- **WordPress** — this theme runs on WordPress and uses its PHP theme APIs. WordPress is installed separately and is not bundled with the theme. WordPress is licensed under the GNU General Public License v2.0 or later (https://wordpress.org/about/license/).
- **PHP** — the theme is written in PHP. PHP is installed separately and is not bundled with the theme. PHP is licensed under the PHP License 3.01 (https://www.php.net/license/).
- **HTML, CSS and JavaScript** — the interface is built on web platform standards with plain CSS and JavaScript: no CSS framework or JavaScript library is bundled, and no fonts, icons or images are shipped apart from the default ASCII Art.
- **ANSI escape sequences** — the color codes interpreted in ASCII Art follow the ANSI SGR sequences standardized in ECMA-48 (https://ecma-international.org/publications-and-standards/standards/ecma-48/).

### Optional integrations

These plugins are not bundled; the theme only integrates with them when they are active.

- **WP Consent API** — the consent banner records the visitor's choice through it. Licensed under the GNU General Public License v2.0 or later.
- **WP Statistics** — a consent-aware analytics plugin that honors the banner choice. Licensed under the GNU General Public License v2.0 or later.

### Adapted code

- **FetchFolio (original theme)** — https://github.com/farukylmz0550/fetchfolio. Page structures, layout, user experience, navigation logic, and terminal aesthetics are preserved from the original FetchFolio theme; portions of its code (including the HTML-to-Markdown conversion and the bundled default ASCII Art) were reviewed and adapted for this theme. The original theme is licensed under the GNU General Public License v3.0.

## Relationship with the Original FetchFolio

The original FetchFolio repository (https://github.com/farukylmz0550/fetchfolio) is archived. Page structures, layouts, user experience, navigation logic, existing functionality, and terminal aesthetics are preserved, but source code is reviewed, adapted, and reorganized for the new architecture rather than copied blindly.

## License

This project is licensed under the [GNU General Public License v3.0](LICENSE).
