#!/usr/bin/env python3
"""E2E test for mailto: support in social links.

Covers:
  1. The Social Links tab mentions mailto in its description.
  2. A mailto: URL is stored unchanged (no https:// prefix).
  3. A bare domain still gets https://.
  4. The homepage renders the mailto link without target/rel.
  5. Normal links keep target=_blank.
  6. An empty label on a mailto link falls back to the address.
  7. Cleanup restores the previous ffn_social option.
"""

import http.cookiejar
import json
import re
import subprocess
import sys
import urllib.parse
import urllib.request

BASE = "http://localhost:5555"
WP = ["docker", "exec", "wp-app", "wp", "--allow-root", "--path=/var/www/html"]

failures = []


def check(name, condition, detail=""):
    status = "PASS" if condition else "FAIL"
    print(f"{status}  {name}" + (f"  ({detail})" if detail else ""))
    if not condition:
        failures.append(name)


def wp(*args):
    return subprocess.run(WP + list(args), capture_output=True, text=True)


def option_get(name):
    result = wp("option", "get", name, "--format=json")
    return result.stdout.rstrip("\n") if result.returncode == 0 else None


def option_set(name, value):
    wp("option", "update", name, value, "--format=json")


def main():
    previous = option_get("ffn_social")

    jar = http.cookiejar.CookieJar()
    opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
    opener.open(BASE + "/wp-login.php").read()
    opener.open(urllib.request.Request(
        BASE + "/wp-login.php",
        data=urllib.parse.urlencode({
            "log": "test", "pwd": "test", "wp-submit": "Log In",
            "redirect_to": BASE + "/wp-admin/", "testcookie": "1",
        }).encode(),
    ))

    def social_page():
        return opener.open(BASE + "/wp-admin/themes.php?page=fetchfolio-next&tab=social").read().decode()

    def home():
        return urllib.request.urlopen(BASE + "/home").read().decode()

    def save(fields):
        page = social_page()
        nonce = re.search(r'name="_wpnonce" value="([^"]+)"', page).group(1)
        fields = dict(fields, action="ffn_save_settings", ffn_tab="social", _wpnonce=nonce)
        opener.open(urllib.request.Request(
            BASE + "/wp-admin/admin-post.php",
            data=urllib.parse.urlencode(fields).encode(),
        )).read()

    try:
        save({
            "social_label[0]": "mail",
            "social_url[0]": "mailto:hello@example.com",
            "social_visible[0]": "1",
            "social_label[1]": "gh",
            "social_url[1]": "github.com/farukylmz0550",
            "social_visible[1]": "1",
        })
        stored = json.loads(option_get("ffn_social") or "[]")
        urls = [row["url"] for row in stored]
        check("mailto URL stored unchanged", urls[0] == "mailto:hello@example.com", urls[0])
        check("bare domain still gets https://", urls[1] == "https://github.com/farukylmz0550", urls[1])

        page = social_page()
        section = page[page.find("Social links"):page.find("ffn-social-rows")]
        check("description mentions mailto", "mailto:" in section)

        html = home()
        mail_anchor = re.search(r'<a class="social-link" href="mailto:hello@example\.com"[^>]*>', html)
        check("mailto link rendered", mail_anchor is not None)
        check("mailto link has no target", mail_anchor is not None and "target=" not in mail_anchor.group(0),
              mail_anchor.group(0) if mail_anchor else "missing")

        gh_anchor = re.search(r'<a class="social-link" href="https://github\.com/farukylmz0550"[^>]*>', html)
        check("normal link keeps target=_blank",
              gh_anchor is not None and 'target="_blank"' in gh_anchor.group(0),
              gh_anchor.group(0) if gh_anchor else "missing")

        save({
            "social_label[0]": "",
            "social_url[0]": "mailto:hello@example.com",
            "social_visible[0]": "1",
        })
        stored = json.loads(option_get("ffn_social") or "[]")
        check("empty label falls back to the mail address", stored and stored[0]["label"] == "hello@example.com",
              stored[0]["label"] if stored else "no rows")
    finally:
        if previous is None:
            wp("option", "delete", "ffn_social")
        else:
            option_set("ffn_social", previous)
        print("cleanup: ffn_social restored")

    print()
    if failures:
        print(f"{len(failures)} check(s) failed")
        sys.exit(1)
    print("all checks passed")


if __name__ == "__main__":
    main()
