# Contributing to FetchFolio Next

Thanks for your interest in FetchFolio Next, a standalone terminal-inspired
WordPress theme. This guide covers how to propose changes, the coding
standards used in the project, and how to test your work.

## Ways to contribute

- **Bug reports** — open an issue describing what happened, what you expected,
  and the steps to reproduce it. Include the WordPress version, PHP version,
  and browser when the problem is visual.
- **Feature requests** — open an issue first so the design can be discussed
  before any code is written.
- **Pull requests** — small, focused changes are easiest to review. Link the
  issue they solve.

All project documentation (README, AGENTS.md, this file, changelogs) is
written in English. Website content itself can be in any language.

## Development setup

The repository root **is** the theme directory, so it copies directly into a
WordPress installation:

```bash
git clone https://github.com/farukylmz0550/fetchfolio-next.git
cp -r fetchfolio-next /path/to/wordpress/wp-content/themes/fetchfolio-next
```

Activate the theme under **Appearance → Themes**, then open
**Appearance → FetchFolio Next** for every customization option.

Requirements: PHP 8.0+ and WordPress 6.4+. There is no build step; CSS and
JavaScript are shipped as plain files.

## Coding standards

- **One file, one responsibility.** Keep PHP, CSS, and JavaScript concerns
  separate; avoid large files with unrelated responsibilities.
- **Server-side rendering first.** Core content must be in the HTML source and
  work without JavaScript. New scripts require a feature that cannot be done
  server-side.
- **Security:** validate input, escape output, use capability checks and
  nonces, and never commit secrets.
- **Accessibility:** semantic HTML, keyboard navigation, focus indicators,
  sufficient color contrast, reduced-motion support. Color must never be the
  only information channel.
- **Performance:** minimal JavaScript, no external font or icon libraries.
- **GUI-first customization:** every customization option must be exposed in
  the WordPress admin settings screen; users should never have to edit CSS,
  PHP, HTML, or JavaScript.

Follow the WordPress coding standards for PHP, CSS, and JavaScript naming and
formatting.

## Testing

Before opening a pull request, please check:

- Every page type (homepage, blog index, single post, page, archive, 404,
  `/licenses`) at mobile (360–390 px), tablet (768 px), and desktop (1366 px+).
- [WordPress Theme Check](https://wordpress.org/plugins/theme-check/) passes.
- Accessibility and SEO basics: heading hierarchy, alt text, meta
  descriptions, canonical URLs.
- The `.md` companion URLs, the dynamic text files (`robots.txt`,
  `llms.txt`, `ai.txt`), and `/sitemap.xml`.
- Settings export and import round-trips correctly.
- ANSI colors and ASCII Art scaling: no scrolling at any screen size and no
  distorted characters.

The project has no CI workflows; testing is performed manually or with local
tooling. End-to-end scripts live in `tests/e2e/` and run against a local
Docker WordPress instance, for example:

```bash
python3 tests/e2e/ffn-ascii-test.py
```

## Releases

Do not prepare releases, tags, or version bumps unless a maintainer
explicitly asks for them.

## License

FetchFolio Next is released under the GNU General Public License v3.0. By
contributing you agree that your contributions are licensed under the same
terms. The theme is inspired by the original FetchFolio theme; see
`README.md` and the `/licenses` page for attributions.
