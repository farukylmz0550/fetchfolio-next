# FetchFolio Next
## Project and Technical Requirements Specification

**Project Name:** FetchFolio Next  
**Repository:** `fetchfolio-next`  
**Project Type:** WordPress Theme  
**License:** GPL-3.0  
**Target Version:** 1.6.0

---

## 1. Project Purpose

FetchFolio Next is a customizable WordPress theme inspired by terminal-based system information tools such as Fastfetch and Neofetch. It becomes agent-native when installed with the AI agent prompt in `README.md`.

The primary goal is to preserve the design philosophy, user experience, and functionality of the original FetchFolio while creating a technically improved, sustainable, and modern WordPress theme.

FetchFolio Next must be treated as an independent project, not merely as a numbered continuation of the original theme. It will have its own architecture, development standards, and technical infrastructure.

Core design principles:

- Terminal-inspired aesthetics.
- Text-oriented interface.
- Information-dense terminal presentation.
- Simple and intuitive navigation.
- ASCII Art support.
- Extensive user customization.
- Lightweight, fast, and accessible interface.

FetchFolio Next will be a standalone WordPress theme. It must not depend on a companion plugin.

## 2. Relationship with the Original FetchFolio

The original FetchFolio project is considered a valuable foundation.

During development, the following aspects must be preserved:

- Page structures.
- Page layouts.
- User experience.
- Navigation logic.
- Existing functionality.
- Terminal-inspired aesthetics.

Page structures should remain as close to the original as possible. Changes should primarily focus on technical improvements and additional customization capabilities.

Existing source code must not be copied blindly. Relevant code should be reviewed, adapted, and reorganized to fit the new architecture.

Original repository:  
https://github.com/farukylmz0550/fetchfolio

The original FetchFolio 3.x.x repository has already been archived. FetchFolio Next will be developed in an independent repository.

## 3. Design and Interface

### 3.1. Terminal Aesthetics

The theme must preserve the visual approach inspired by Fastfetch and Neofetch.

- Terminal-like text layout.
- ASCII Art support.
- `fetch@folio` section.
- Section navigation rows.
- Text-based social links.
- Information-dense presentation.
- Avoid unnecessary icon usage.

The goal is not to create a modern SaaS interface. FetchFolio's distinctive terminal identity must remain intact.

### 3.2. ASCII Art

ASCII Art must not be limited to displaying a monogram. Users must be able to insert any ASCII Art content they want.

Requirements:

- ANSI color codes must be supported.
- Per-character color markers (`{red}...{/}`) must be supported as shorthand for ANSI codes.
- Multiple colors must be usable within the same ASCII Art.
- The existing monogram may be used, but it is not mandatory.
- Users must be able to edit ASCII Art content.
- The `fetch@folio` section must be customizable.
- ASCII Art must adapt to different screen sizes.

**ASCII Art must never require horizontal or vertical scrolling on any screen size.**

Content must fit the available screen space through appropriate scaling or layout adjustments. Character proportions, alignment, and ANSI colors must be preserved. Characters must never be horizontally or vertically distorted.

### 3.3. Social Links

Social links must be displayed as clickable text labels instead of platform logos.

Examples:

- `[gh]`
- `[yt]`
- `[mk]`
- `[dc]`
- `[in]`

These are only examples. Users must be able to:

- Add new links.
- Edit existing links.
- Remove links.
- Change labels.
- Modify URLs.

Links must be presented as clickable text.

## 4. Customization System

One of the most important features of FetchFolio Next is its extensive customization system.

**All customization must be available through the GUI in the WordPress administration panel.**

Users must not need to edit CSS, PHP, HTML, or JavaScript files to customize the theme.

### 4.1. Homepage Content

All homepage content must be customizable.

This includes:

- The `fetch@folio` section.
- The `about:` label and its following text.
- ASCII Art.
- Social links.
- Social link labels.
- Section navigation rows: their order, target pages, labels (section
  keys), and value texts, including the Blog row's label and description.
- Section rows can be added, removed, reordered, and retargeted.

Users must be able to add, edit, remove, and reorder homepage section rows.

### 4.2. Color Palettes

The theme must provide predefined color palettes.

Users must also be able to create their own color palettes.

Customizable colors include:

- Background.
- Primary text.
- Secondary text.
- Links.
- Accent colors.
- Borders and separators.
- Other interface colors.

A single dark appearance is used: the theme has no light mode and the Colors tab edits that one palette.

Color palette changes must be configurable through the GUI.

### 4.3. ANSI Colors

ANSI colors must be managed independently from the general website color palette.

- All 16 standard ANSI colors must be individually customizable.
- ANSI color codes must be interpreted correctly.
- Colors within ASCII Art must be preserved.
- Users must be able to create their own ANSI color schemes.

Terminal colors must not be forcibly linked to the general interface color palette.

### 4.4. Typography

Font settings must be configurable through the administration panel.

Customization options:

- System fonts.
- Monospace fonts.
- Proportional fonts.
- Heading font.
- Body font.
- Terminal section font.
- Font size.
- Line height.

Headings, body text, and terminal sections must support independent font selection.

Unnecessary dependencies on external font services must be avoided.

### 4.5. Homepage Layout

Users must be able to customize the arrangement of the homepage.

- Add section rows.
- Remove section rows.
- Reorder section rows.
- Retarget a row to another page.
- Edit row labels and value texts.
- Place the ASCII Art to the left or right of the information on desktop.
- Responsive layout adjustments for mobile screens (the ASCII Art stacks above the information).

All these operations must be available through the GUI.

### 4.6. Importing and Exporting Settings

Theme settings must be exportable and importable in JSON format.

The following settings must be included:

- Color palettes.
- ANSI colors.
- Typography.
- Homepage section rows and their texts.
- ASCII Art.
- Social links.
- Other theme customizations.

Users must be able to back up their settings and transfer them to another FetchFolio Next installation.

During import, invalid or incompatible data must be validated to prevent accidental corruption of existing settings.

## 5. WordPress Compatibility and Features

FetchFolio Next must support standard WordPress functionality.

Required features:

- Pages.
- Posts.
- Displaying post authors.
- Categories.
- Tags.
- Archive pages.
- 404 page.
- Navigation.
- Standard content editing.
- RSS and Atom feeds.

Author information must be displayed on blog posts.

The theme should use WordPress's standard content system wherever possible. Switching themes must not damage existing posts or pages.

## 6. SEO and Semantic HTML

The theme must be properly structured for SEO.

Requirements:

- Semantic HTML.
- Proper H1 and H2 heading hierarchy.
- SEO titles.
- Meta descriptions.
- Canonical URLs.
- Image alt text.
- Structured data.
- Search-engine-readable HTML.

Heading hierarchy must reflect the actual content structure, not merely visual font sizes.

### 6.1. Canonical URLs

The homepage must be served at `/home`.

The root URL `/` must redirect (HTTP 301) to `/home`.

The canonical URL of the homepage must be `/home`.

Search is not part of the theme: search queries must resolve to the 404 page.

### 6.2. Structured Data

JSON-LD support must be included.

The following types may be used where appropriate:

- `WebSite`
- `BlogPosting`
- `WebPage`

Structured data must accurately reflect the actual content. Nonexistent information must never be fabricated.

### 6.3. Image Alt Text

Images must support alt text.

- User-defined alt text must be preserved.
- If alt text is empty, a meaningful default may be generated from the filename.
- If the filename is not meaningful, a generic fallback should be used.
- Decorative images must support empty `alt=""`.

Automatic alt text generation must not be presented as actual image understanding.

## 7. URL Structure

The theme must support clean and readable URLs.

Examples:

| Content | URL |
|---|---|
| Homepage | `https://example.com/home` |
| About | `https://example.com/about` |
| Projects | `https://example.com/projects` |
| Blog post | `https://example.com/blog/example-post` |

Markdown outputs must be available through URLs ending in `.md`.

| Content | Markdown URL |
|---|---|
| Homepage | `/home.md` |
| About | `/about.md` |
| Projects | `/projects.md` |
| Blog post | `/blog/example-post.md` |

Technical files must retain their extensions:

- `/robots.txt`
- `/llms.txt`
- `/ai.txt`
- `/sitemap.xml`
- `/security.txt` (also at `/.well-known/security.txt`)
- `/.well-known/ai-catalog.json`
- `/.well-known/api-catalog`
- `/.well-known/openapi.json`
- `/.well-known/agent-skills/index.json`

No other file extensions should appear in regular page URLs.

All examples must use `example.com`. The actual domain must be retrieved dynamically from WordPress site settings.

## 8. Markdown Support

The HTML-to-Markdown conversion functionality from the original FetchFolio must be preserved.

Relevant code must be reviewed in the original repository and adapted to the new architecture.

Required functionality:

- Convert HTML content into Markdown.
- Serve pages through `.md` URLs.
- Serve Markdown at the regular page URLs when the client sends `Accept: text/markdown`, with `Vary: Accept` on both representations.
- Provide Markdown output for posts.
- Provide Markdown output for the homepage.
- Include relevant content metadata.

Markdown output should preserve the following structures whenever possible:

- Headings.
- Lists.
- Tables.
- Links.
- Images and their alt text.
- Code blocks.
- Author and publication date information.

Markdown output should also make website content easier for AI systems to process.

## 9. AI and Bot Accessibility

FetchFolio Next must make publicly available content easy for AI systems to read.

Core principles:

- Server-side HTML generation.
- Core content directly available in the HTML source.
- Access to essential content without JavaScript.
- Semantic HTML.
- Markdown outputs.
- Simple and understandable DOM structure.
- Avoid unnecessary JavaScript.

### 9.1. robots.txt

`robots.txt` must be generated automatically.

Example content:

```text
User-agent: *
Content-Signal: search=yes, ai-input=yes, ai-train=no
Allow: /
Disallow: /wp-admin/
Allow: /wp-admin/admin-ajax.php

Sitemap: https://example.com/sitemap.xml
```

The file must be generated dynamically and use the current website URL.

**Important:** `robots.txt` is a crawling directive, not an access-control or security mechanism.

### 9.2. llms.txt

`llms.txt` must be generated automatically.

It should contain:

- Website introduction.
- Website owner's information.
- Website description.
- Important public pages.
- Markdown links.

Drafts and private content must not be included.

`llms.txt` is not yet a universally adopted standard supported by every AI system.

### 9.3. ai.txt

`ai.txt` must be generated automatically.

It must communicate the website's AI usage policy.

Policy:

- Access to publicly available content for search and retrieval is permitted.
- Access, summarization, and citation of content for user-requested queries are permitted.
- Using website content for model training is prohibited.
- Collecting content for training datasets is prohibited.
- Unauthorized reproduction of content is prohibited.
- Sources must be attributed.
- Original URLs and author information must be preserved.
- Fabricated quotations must not be generated.
- Markdown outputs should be preferred where appropriate.

This policy applies only to publicly available content.

**Important:** `ai.txt` is a policy declaration. It cannot technically enforce compliance by every AI system or bot.

### 9.4. ai-catalog.json

`/.well-known/ai-catalog.json` must be generated automatically, following the AI Catalog specification. It must list only resources the theme really serves: `llms.txt`, `ai.txt`, the sitemap, and the Markdown outputs. An MCP Server Card at `/mcp/server-card` must be listed only when it is really available.

### 9.5. API Catalog

- `/.well-known/api-catalog` must be an RFC 9727 linkset for the public WordPress REST API, with `service-desc`, `service-doc` (`/llms.txt`), and `status` links.
- `/.well-known/openapi.json` must describe only real public endpoints with their real query parameters. Comment routes must not be listed.
- `/health` must answer `{"status":"ok"}` as `application/health+json`.

### 9.6. Agent Skills

- `/.well-known/agent-skills/index.json` must list the bundled `SKILL.md` with a SHA-256 digest computed from the file.
- The skill must describe only real site capabilities.

## 10. Sitemap

The theme must automatically generate a sitemap at `/sitemap.xml`.

The sitemap must include:

- Homepage.
- Published pages.
- Published posts.
- Public archives.

Drafts, private content, and administration pages must be excluded.

The implementation must avoid conflicts with WordPress's built-in sitemap functionality.

## 11. RSS and Atom

RSS and Atom feeds must be supported.

The theme must remain compatible with WordPress's standard feed mechanisms.

Feeds should include:

- Title.
- Description.
- Author.
- Publication date.
- Content URL.

## 12. Language and Translation

The theme must not provide automatic translation functionality.

Users will write their content in their preferred language or languages.

The theme must remain compatible with built-in browser translation features.

Requirements:

- Correct HTML `lang` attribute.
- Standard and semantic HTML.
- Avoid unnecessary `translate="no"` attributes.
- Do not embed text into images or canvas elements.
- Avoid unnecessarily hardcoding text into JavaScript.

The theme will not provide its own translation service or translation engine.

Interface strings must be customizable, and the theme must not depend on an external translation plugin.

## 13. License and Privacy Pages

### 13.1. License Page

A license page must be included in the theme.

- It must display the GNU General Public License v3.0.
- It must not be editable by the website user.
- It must not be linked from the homepage.
- It must be accessible through its own URL.
- It must include required third-party attributions.

### 13.2. Privacy Policy Page

A privacy policy page must be included in the theme.

- It must be editable by the website user.
- It must not be linked from the homepage.
- It must be accessible through its own URL.

### 13.3. Third-Party Attributions

Third-party technologies, libraries, code, and resources requiring attribution must be properly credited.

Required attributions must appear in both:

- The repository's `README.md`.
- The website's license page.

The project's GPL-3.0 license does not override the licensing requirements of third-party components.

## 14. Responsive Design

Mobile, tablet, and desktop support must be included from the beginning of development.

Target screen widths:

| Device | Target width |
|---|---:|
| Mobile | 360–390 px |
| Tablet | 768 px |
| Desktop | 1366 px and above |

All pages must be responsive. Supporting mobile layouts only on the homepage is insufficient.

Technical layout adjustments are allowed to accommodate different screen sizes while preserving page structures and user experience.

ASCII Art must never require scrolling on any device.

## 15. Accessibility

The theme must meet accessibility requirements while preserving its terminal aesthetics.

- Full keyboard navigation.
- Screen reader compatibility.
- Proper HTML semantics.
- Sufficient color contrast.
- Appropriate image alt text.
- Visible focus indicators.
- Respect for reduced-motion preferences.
- Color must not be the sole means of conveying information.

Text readability must be preserved when using ANSI colors.

## 16. Performance

The theme must be lightweight and fast.

Technical goals:

- Minimal JavaScript.
- Avoid unnecessary CSS loading.
- Image optimization.
- Avoid unnecessary dependencies on external font and icon libraries.
- Server-side content generation.
- Appropriate caching.
- Consideration of Core Web Vitals.

Core content must remain accessible without JavaScript.

## 17. Content Portability

Users must be able to switch away from FetchFolio Next without losing their content whenever possible.

- Posts and pages must use the standard WordPress content system.
- Theme settings must be exportable.
- Homepage content settings (section rows, labels, texts) must be backed up.
- ASCII Art and social links must be included in exports.
- Changing themes must not break existing posts or pages.

Theme functionality and WordPress's core content data must not become unnecessarily dependent on each other.

## 18. Technical Architecture and Coding Standards

### 18.1. One File, One Responsibility

Each file must have one primary responsibility.

- PHP, CSS, and JavaScript responsibilities must be separated.
- Code must be modular.
- Unnecessary code duplication must be avoided.
- Large files with multiple unrelated responsibilities must not be created.
- File and directory names must be clear and understandable.

### 18.2. Dependencies

The theme must operate with as few external dependencies as possible.

Core functionality must work without requiring third-party plugins.

### 18.3. Security

WordPress development security standards must be followed.

- Validate user input.
- Properly escape output.
- Implement capability checks.
- Use nonce mechanisms.
- Secure file uploads and imports.
- Never include sensitive information in source code.

## 19. Repository and Development Standards

### 19.1. Repository

New repository name:

`fetchfolio-next`

License:

`GPL-3.0`

### 19.2. AGENTS.md

An `AGENTS.md` file must be created in the repository root before development begins.

It must document:

- Project purpose.
- Architectural decisions.
- Coding standards.
- File and directory responsibilities.
- Technologies used.
- Testing requirements.
- Development rules.
- Important project decisions.

`AGENTS.md` must be updated whenever a meaningful change is made. It must be committed together with the relevant code changes.

### 19.3. Git and Commit Policy

- Meaningful changes must be recorded in separate commits.
- Commit messages must be clear and descriptive.
- Incomplete features must never be presented as completed.
- Architectural decisions must be documented.

### 19.4. .gitignore

The `.gitignore` file must be prepared carefully.

The following must not be included in the repository:

- Temporary files.
- IDE and editor configurations.
- Operating system files.
- Caches.
- Build outputs.
- Test and debugging outputs.
- Local configurations.
- Secrets and tokens.
- Developer-specific files.

Required source code and distribution files must not be accidentally ignored.

### 19.5. GitHub Actions

The project must not use `.github/workflows/`.

No GitHub Actions workflow files must be created.

### 19.6. Documentation Language

**All project documentation must be written in English.**

This requirement applies to all documentation, including but not limited to:

- `README.md`.
- `AGENTS.md`.
- Installation guides.
- Configuration guides.
- Development documentation.
- Architecture documentation.
- Changelogs.
- Code contribution guidelines.
- Technical explanations.
- Repository documentation.

Documentation must use clear, consistent, and understandable English.

This requirement does not force website owners to write their actual website content in English. Website content must remain available in the language chosen by the user.

## 20. Testing and Quality Assurance

The theme must undergo technical and visual testing before being considered complete.

Testing scope:

- WordPress compatibility.
- PHP version compatibility.
- Mobile, tablet, and desktop layouts.
- Cross-browser rendering.
- WordPress Theme Check.
- Accessibility.
- SEO.
- JSON-LD validation.
- Markdown outputs.
- ANSI colors.
- ASCII Art scaling.
- Settings import and export.
- RSS and Atom.
- Sitemap.
- Dynamic text files.
- Security checks.

Testing must cover all page types, not just the homepage.

## 21. Development Decision-Making

Whenever a requirement is unclear or can be interpreted in multiple ways, the user must be consulted.

- Requirements must not be silently changed based on assumptions.
- Project scope must not be expanded without user approval.
- Existing design decisions must be preserved.
- Incomplete features must not be reported as completed.
- Meaningful architectural changes must be documented.

## 22. Versioning and Release Policy

No release of FetchFolio Next may be published unless the user explicitly authorizes it.

- No GitHub Releases may be created.
- No Git tags may be created.
- No automated release processes may be performed.
- Completing features does not imply permission to release.
- Version numbering and release preparation require user approval.

This policy applies throughout the entire development process.

## 23. General Project Principles

The following principles must guide the development of FetchFolio Next:

1. Preserve the distinctive character of the original FetchFolio.
2. Terminal aesthetics are the core design philosophy.
3. All customization must be available through the GUI.
4. The theme must operate independently.
5. Standard WordPress features must be supported.
6. Performance and accessibility must be priorities.
7. Content must be readable and accessible to AI systems.
8. Content portability must be preserved.
9. Code must be modular and maintainable.
10. Ambiguous requirements must not be resolved through assumptions without user approval.
11. All project documentation must be written in English.
12. No release may be published without explicit user authorization.

---

## Project Vision

FetchFolio Next aims to become an independent WordPress theme that preserves the terminal-inspired identity and user experience of the original FetchFolio while providing a significantly improved technical foundation, extensive customization capabilities, accessibility, and long-term maintainability.