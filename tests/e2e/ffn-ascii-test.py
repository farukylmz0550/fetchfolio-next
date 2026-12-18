#!/usr/bin/env python3
"""E2E test for per-character colors in ASCII Art.

Covers:
  A. The ASCII tab: 16-color palette toolbar, reset button, description.
  B. Storage: markers stored verbatim; the reset checkbox empties the art.
  C. Rendering: adjacent characters, reset, nesting, newlines, all 16
     markers, unknown/uppercase markers, HTML escaping.
  D. ANSI compatibility: foreground, background, bright foreground,
     bright background and mixed marker + raw ANSI.
  E. Grid measurement: markers and escapes take no cells, rows count.
  F. Settings transfer: export keeps the markers, import restores them.
  G. Cleanup restores the previous ffn_ascii option.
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
    result = wp("option", "get", name)
    return result.stdout.rstrip("\n") if result.returncode == 0 else None


def option_set(name, value):
    wp("option", "update", name, value)


def ansi_palette():
    result = wp("eval", "echo wp_json_encode( ffn_ansi_palette() );")
    return json.loads(result.stdout)


def multipart(fields, files):
    boundary = "----ffnboundary7d1"
    body = b""
    for key, value in fields.items():
        body += (
            f'--{boundary}\r\nContent-Disposition: form-data; name="{key}"\r\n\r\n{value}\r\n'
        ).encode()
    for key, (filename, content, ctype) in files.items():
        body += (
            f'--{boundary}\r\nContent-Disposition: form-data; name="{key}"; filename="{filename}"\r\n'
            f"Content-Type: {ctype}\r\n\r\n"
        ).encode() + content + b"\r\n"
    body += f"--{boundary}--\r\n".encode()
    return body, f"multipart/form-data; boundary={boundary}"


def main():
    previous = option_get("ffn_ascii")
    palette = ansi_palette()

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

    def admin(tab):
        return opener.open(BASE + f"/wp-admin/themes.php?page=fetchfolio-next&tab={tab}").read().decode()

    def home():
        return urllib.request.urlopen(BASE + "/home").read().decode()

    def grid():
        html = home()
        match = re.search(r"--ff-ascii-cols:(\d+);--ff-ascii-rows:(\d+)", html)
        return (int(match.group(1)), int(match.group(2))) if match else None

    def post(fields):
        page = admin("ascii")
        nonce = re.search(r'name="_wpnonce" value="([^"]+)"', page).group(1)
        fields = dict(fields, action="ffn_save_settings", ffn_tab="ascii", _wpnonce=nonce)
        return opener.open(urllib.request.Request(
            BASE + "/wp-admin/admin-post.php",
            data=urllib.parse.urlencode(fields).encode(),
        )).read()

    def save_ascii(text, reset=False):
        fields = {"ascii": text}
        if reset:
            fields["ascii_reset"] = "1"
        post(fields)

    def save_ansi(fields):
        page = admin("ascii")
        nonce = re.search(r'name="_wpnonce" value="([^"]+)"', page).group(1)
        fields = dict(fields, action="ffn_save_settings", ffn_tab="ansi", _wpnonce=nonce)
        opener.open(urllib.request.Request(
            BASE + "/wp-admin/admin-post.php",
            data=urllib.parse.urlencode(fields).encode(),
        )).read()

    def render(text):
        save_ascii(text)
        return home()

    try:
        # A. Settings GUI.
        page = admin("ascii")
        swatches = re.findall(r'class="ffn-ascii-color[^"]*"[^>]*data-color="([^"]*)"', page)
        check("ASCII tab has exactly 16 colors + reset",
              sorted(swatches) == sorted(list(palette.keys()) + [""]),
              f"found {len(swatches)}")
        check("toolbar is in the ASCII form", 'id="ffn-ascii-colors"' in page and page.find('id="ffn-ascii-colors"') < page.find('name="ascii"'))
        check("description mentions the marker syntax", "{red}" in page)
        check("reset swatch is labelled", re.search(r'data-color=""[^>]*title="[^"]+"', page) is not None)
        check("ANSI palette editor lives on the ASCII tab", 'name="ansi[red]"' in page)
        check("ANSI Colors is no longer a separate tab", "tab=ansi" not in page)

        # B. Storage.
        marker_text = "{red}A{/}\n\\o/ {bright-blue}B"
        save_ascii(marker_text)
        check("markers stored verbatim", option_get("ffn_ascii") == marker_text, repr(option_get("ffn_ascii")))

        save_ascii("temporary", reset=True)
        check("reset checkbox empties the art", option_get("ffn_ascii") == "")

        # C. Rendering.
        html = render("{red}A{/}{bright-blue}B")
        check("adjacent characters get different colors",
              '<span style="color:#ef4444">A</span><span style="color:#60a5fa">B</span>' in html)
        check("markers never leak into the HTML", "{red}" not in html and "{/}" not in html)

        html = render("{red}A{/}B")
        check("reset marker clears the color", '<span style="color:#ef4444">A</span>B' in html)

        html = render("{red}A{green}B{/}")
        check("a later marker overrides the color",
              '<span style="color:#ef4444">A</span><span style="color:#22c55e">B</span>' in html)

        html = render("{red}A\nB{/}")
        check("a marker spans newlines", '<span style="color:#ef4444">A\nB</span>' in html)

        missing = []
        for key, hex_color in palette.items():
            html = render("{" + key + "}X")
            if f'<span style="color:{hex_color}">X</span>' not in html:
                missing.append(key)
        check("all 16 markers map to their palette color", not missing, ", ".join(missing))

        html = render("{notacolor}X")
        check("unknown marker stays literal", "{notacolor}X" in html)

        html = render("{RED}X")
        check("marker names are case-sensitive", "{RED}X" in html)

        html = render("<script>alert(1)</script>")
        check("plain art is HTML-escaped",
              "<script>alert(1)</script>" not in html and "&lt;script&gt;alert(1)&lt;/script&gt;" in html)

        html = render("{red}<b>X</b>{/}")
        check("art inside a marker is HTML-escaped",
              '<span style="color:#ef4444">&lt;b&gt;X&lt;/b&gt;</span>' in html and "<b>X</b>" not in html)

        # D. ANSI compatibility.
        html = render("\x1b[31mX\x1b[0m")
        check("raw ANSI foreground", '<span style="color:#ef4444">X</span>' in html)

        html = render("\x1b[41mX\x1b[0m")
        check("raw ANSI background",
              '<span style="background-color:#ef4444">X</span>' in html and '<span style="color:#ef4444">X' not in html)

        html = render("\x1b[91mX\x1b[0m")
        check("bright foreground stays foreground",
              '<span style="color:#f87171">X</span>' in html and '<span style="background-color:#f87171">X' not in html)

        html = render("\x1b[101mX\x1b[0m")
        check("bright background stays background",
              '<span style="background-color:#f87171">X</span>' in html and '<span style="color:#f87171">X' not in html)

        html = render("{green}Y\x1b[31mX\x1b[0m")
        check("markers and raw ANSI mix",
              '<span style="color:#22c55e">Y</span>' in html and '<span style="color:#ef4444">X</span>' in html)

        # E. Grid measurement.
        render("{red}AB{/}")
        check("markers take no grid cells", grid() == (2, 1), str(grid()))

        render("{red}A{/}\n{bright-blue}B{/}")
        check("rows count with markers", grid() == (1, 2), str(grid()))

        render("{nope}")
        check("unknown markers are visible text", grid() == (6, 1), str(grid()))

        render("\x1b[31mAB\x1b[0m")
        check("escapes take no grid cells", grid() == (2, 1), str(grid()))

        # F. Settings transfer.
        save_ascii(marker_text)
        io_page = admin("io")
        nonces = re.findall(r'name="_wpnonce" value="([^"]+)"', io_page)
        exported = opener.open(urllib.request.Request(
            BASE + "/wp-admin/admin-post.php",
            data=urllib.parse.urlencode({"action": "ffn_export_settings", "_wpnonce": nonces[0]}).encode(),
        )).read()
        data = json.loads(exported)
        check("export keeps the ASCII markers", data.get("ascii") == marker_text, repr(data.get("ascii")))

        save_ascii("CHANGED")
        body, ctype = multipart(
            {"action": "ffn_save_settings", "ffn_tab": "io", "_wpnonce": nonces[1]},
            {"ffn_import": ("settings.json", exported, "application/json")},
        )
        opener.open(urllib.request.Request(
            BASE + "/wp-admin/admin-post.php", data=body, headers={"Content-Type": ctype},
        )).read()
        check("import restores the ASCII markers", option_get("ffn_ascii") == marker_text, repr(option_get("ffn_ascii")))

        # H. The merged ANSI palette form saves from the same tab.
        save_ansi({"ansi[red]": "#123456"})
        stored_ansi = json.loads(wp("option", "get", "ffn_ansi", "--format=json").stdout or "{}")
        check("ANSI palette saves from the ASCII tab", stored_ansi.get("red") == "#123456", str(stored_ansi.get("red")))
    finally:
        # G. Cleanup.
        wp("option", "delete", "ffn_ansi")
        if previous is None:
            wp("option", "delete", "ffn_ascii")
        else:
            option_set("ffn_ascii", previous)
        print("cleanup: ffn_ascii restored")

    print()
    if failures:
        print(f"{len(failures)} check(s) failed")
        sys.exit(1)
    print("all checks passed")


if __name__ == "__main__":
    main()
