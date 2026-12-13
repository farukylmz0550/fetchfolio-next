# FetchFolio Next

**FetchFolio Next** is a customizable WordPress theme inspired by terminal-based system information tools such as Fastfetch and Neofetch.

It preserves the design philosophy, user experience, and functionality of the original [FetchFolio](https://github.com/farukylmz0550/fetchfolio) while providing a technically improved, sustainable, and modern WordPress theme. FetchFolio Next is an independent project with its own architecture, development standards, and technical infrastructure.

- **Repository:** `fetchfolio-next`
- **Project type:** WordPress Theme
- **License:** MIT
- **Target version:** 1.0.0

## Design Principles

- Terminal-inspired aesthetics
- Text-oriented interface
- Information-dense profile presentation
- Simple and intuitive navigation
- ASCII Art support with ANSI color codes
- Extensive user customization through the WordPress admin GUI
- Lightweight, fast, and accessible interface

FetchFolio Next is a standalone WordPress theme. It does not depend on a companion plugin.

## Features

### Terminal Identity

- Terminal-like text layout with a `fetch@folio` section
- Profile information and text-based social links (`[gh]`, `[yt]`, `[mk]`, ...)
- ASCII Art that scales to any screen size without scrolling, preserving character proportions and ANSI colors

### Customization (GUI only)

All customization is available through the WordPress administration panel — no CSS, PHP, HTML, or JavaScript editing is required:

- Homepage content: `fetch@folio`, `about:` text, profile information, interests, technical details, ASCII Art, social links, field order and visibility
- Color palettes: predefined and custom palettes, light and dark appearance
- ANSI colors: all 16 standard colors managed independently from the site palette
- Typography: system, monospace, and proportional fonts for headings, body, and terminal sections
- Profile layout: add, remove, edit, reorder, hide/show, and align fields
- Import and export of all settings as JSON

### WordPress Compatibility

Pages, posts, post authors, categories, tags, archives, search results, 404 page, navigation, standard content editing, and RSS/Atom feeds.

### SEO and Structured Data

Semantic HTML, proper heading hierarchy, SEO titles, meta descriptions, canonical URLs, image alt text, and JSON-LD structured data (`Person`, `WebSite`, `ProfilePage`, `Article`, `SoftwareApplication`).

### URL Structure

| Content | URL |
|---|---|
| Homepage | `https://example.com/` |
| About | `https://example.com/about` |
| Projects | `https://example.com/projects` |
| Blog post | `https://example.com/blog/example-post` |
| Markdown output | `/homepage.md`, `/about.md`, `/blog/example-post.md` |

Technical files retain their extensions: `/robots.txt`, `/llms.txt`, `/ai.txt`, `/sitemap.xml`.

### Markdown Support

HTML-to-Markdown conversion is served through `.md` URLs for the homepage, pages, and posts, preserving headings, lists, tables, links, images with alt text, code blocks, and post metadata.

### AI and Bot Accessibility

- Server-side HTML generation; core content available without JavaScript
- Automatically generated `robots.txt`, `llms.txt`, and `ai.txt`
- `ai.txt` declares an AI usage policy: search and retrieval allowed, training prohibited, attribution required

### Sitemap

Automatic `/sitemap.xml` including the homepage, published pages, published posts, and public archives — drafts, private content, and admin pages excluded.

### Accessibility

Full keyboard navigation, screen reader compatibility, sufficient color contrast, visible focus indicators, reduced-motion support, and no reliance on color alone.

### Content Portability

Posts and pages use the standard WordPress content system. All theme settings, profile information, ASCII Art, and social links are exportable so switching themes never breaks content.

## Requirements

- WordPress (latest stable recommended)
- PHP version compatible with the current WordPress release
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

Third-party technologies, libraries, code, and resources requiring attribution will be credited in this README and on the theme's license page. The project's MIT license does not override the licensing requirements of third-party components.

## Relationship with the Original FetchFolio

The original FetchFolio repository (https://github.com/farukylmz0550/fetchfolio) is archived. Page structures, layouts, user experience, navigation logic, existing functionality, and terminal aesthetics are preserved, but source code is reviewed, adapted, and reorganized for the new architecture rather than copied blindly.

## License

This project is licensed under the [MIT License](LICENSE).
