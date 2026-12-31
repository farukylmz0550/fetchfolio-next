#!/usr/bin/env python3
"""E2E test for the AI discovery features.

Covers:
  1. Page URLs answer Markdown to "Accept: text/markdown", HTML otherwise.
  2. Both representations send "Vary: Accept".
  3. Quality values and wildcards are honored.
  4. robots.txt carries the Content-Signal line inside the User-agent group.
  5. /.well-known/ai-catalog.json is valid and every listed URL answers with
     the declared media type.

Read-only: HTTP requests only, no option is changed. Pass another base URL
as the first argument to test a different site.
"""

import json
import sys
import urllib.error
import urllib.request

BASE = (sys.argv[1] if len(sys.argv) > 1 else "http://localhost:5555").rstrip("/")
BROWSER = "text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8"

failures = []


def check(name, condition, detail=""):
    status = "PASS" if condition else "FAIL"
    print(f"{status}  {name}" + (f"  ({detail})" if detail else ""))
    if not condition:
        failures.append(name)


def fetch(url, accept=None):
    request = urllib.request.Request(url if "://" in url else BASE + url)
    if accept is not None:
        request.add_header("Accept", accept)
    try:
        with urllib.request.urlopen(request, timeout=20) as response:
            return response.status, response.headers, response.read().decode()
    except urllib.error.HTTPError as error:
        return error.code, error.headers, error.read().decode()


def varies(headers):
    values = ",".join(headers.get_all("Vary") or []).lower()
    return "accept" in [value.strip() for value in values.split(",")]


def main():
    for path in ("/home/", "/about/", "/blog/", "/licenses/"):
        status, headers, body = fetch(path, "text/markdown")
        check(f"{path} answers Markdown", status == 200
              and headers.get_content_type() == "text/markdown" and body.startswith("# "),
              f"{status} {headers.get_content_type()}")
        check(f"{path} Markdown varies on Accept", varies(headers))
        check(f"{path} Markdown is not noindex", "noindex" not in (headers.get("X-Robots-Tag") or ""))

        status, headers, body = fetch(path, BROWSER)
        check(f"{path} answers HTML to browsers", status == 200
              and headers.get_content_type() == "text/html" and "<html" in body,
              f"{status} {headers.get_content_type()}")
        check(f"{path} HTML varies on Accept", varies(headers))

    for accept, expected in (
        ("text/markdown, text/html, */*", "text/markdown"),
        ("text/markdown;q=0.9, */*;q=0.1", "text/markdown"),
        ("text/html, text/markdown;q=0.5", "text/html"),
        ("text/markdown;q=0", "text/html"),
        ("*/*", "text/html"),
        ("text/*", "text/html"),
        ("", "text/html"),
    ):
        _, headers, _ = fetch("/about/", accept)
        check(f"Accept '{accept}' -> {expected}", headers.get_content_type() == expected,
              headers.get_content_type())

    status, headers, _ = fetch("/", "text/markdown")
    check("Root redirect ends in Markdown", headers.get_content_type() == "text/markdown")
    status, headers, _ = fetch("/no-such-page-xyz/", "text/markdown")
    check("Missing page stays 404", status == 404, str(status))
    _, headers, _ = fetch("/about.md")
    check(".md URL stays noindex", "noindex" in (headers.get("X-Robots-Tag") or ""))

    _, _, robots = fetch("/robots.txt")
    lines = robots.splitlines()
    signal = "Content-Signal: search=yes, ai-input=yes, ai-train=no"
    check("robots.txt has Content-Signal below User-agent",
          signal in lines and lines[lines.index(signal) - 1] == "User-agent: *")

    status, headers, body = fetch("/.well-known/ai-catalog.json")
    check("AI Catalog answers 200", status == 200, str(status))
    check("AI Catalog media type", headers.get_content_type() == "application/ai-catalog+json",
          headers.get_content_type())
    try:
        catalog = json.loads(body)
    except ValueError:
        catalog = {}
    check("AI Catalog specVersion", catalog.get("specVersion") == "0.9")
    entries = catalog.get("entries", [])
    check("AI Catalog has entries", len(entries) >= 3, str(len(entries)))
    identifiers = [entry["identifier"] for entry in entries]
    check("AI Catalog identifiers are unique", len(identifiers) == len(set(identifiers)))
    for entry in entries:
        status, headers, _ = fetch(entry["url"])
        check(f"Catalog entry {entry['displayName']} is served as {entry['type']}",
              status == 200 and headers.get_content_type() == entry["type"],
              f"{status} {headers.get_content_type()}")

    print(f"\n{len(failures)} failure(s)")
    return 1 if failures else 0


if __name__ == "__main__":
    sys.exit(main())
