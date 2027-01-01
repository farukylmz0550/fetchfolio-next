---
name: fetchfolio-next-site
description: Find and read the public pages and blog posts of this website as Markdown, and follow its AI usage policy. Use when a task needs content from this site, a list of its pages or posts, or its rules for AI use.
---

# Reading this site

All paths below are relative to the origin that served this file. Everything is public and read-only; no authentication is needed.

## Find content

- `/llms.txt` lists the public pages and blog posts with links to their Markdown versions. Start here.
- `/sitemap.xml` lists every public URL, including archives.

## Read content as Markdown

Use either form; both return the same text:

- Add `.md` to a page URL, without a trailing slash: `/<page>.md`, `/blog/<slug>.md`. Page names differ between sites; take them from `/llms.txt`.
- Request the regular URL with the header `Accept: text/markdown`.

Archive pages (category, tag, author, date) are available as HTML only. A missing page answers 404.

## Follow the AI usage policy

`/ai.txt` holds the full policy, and `/robots.txt` repeats it as a `Content-Signal` line.

- Allowed: search, retrieval, and using content to answer a user's request, including summaries and citations.
- Prohibited: model training and collecting training datasets.
- Required: attribute the source, and keep the original URL and author.

## Use the MCP server, if there is one

Some sites also run an MCP server at `/mcp`. It is available only when `/.well-known/ai-catalog.json` has an entry of type `application/mcp-server-card+json`. Without that entry, use the URLs above.

The server offers these read-only tools; `tools/list` returns the current set:

- `get_site_directory` returns `/llms.txt`.
- `get_ai_policy` returns `/ai.txt`.
- `get_page_markdown` returns a page or post as Markdown. It takes `path`, a relative path such as `/blog/<slug>`.
- `list_recent_posts` returns recent posts with title, date, and link. It takes an optional `limit` from 1 to 20.
