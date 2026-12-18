#!/usr/bin/env python3
"""E2E test for named color profiles on the Colors tab.

Covers:
  1. The Colors tab renders the profile name field and save button.
  2. Saving stores the current palette under the given name.
  3. The saved profile appears in the profile select.
  4. A normal color save does not touch the saved profile.
  5. Applying a profile restores its palette and switches to Custom.
  6. Deleting a profile removes it from storage.
  7. An empty profile name creates nothing.
  8. Cleanup restores ffn_colors and ffn_profiles.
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
    previous_colors = option_get("ffn_colors")
    previous_profiles = option_get("ffn_profiles")
    wp("option", "delete", "ffn_profiles")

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

    def colors_tab():
        return opener.open(BASE + "/wp-admin/themes.php?page=fetchfolio-next&tab=colors").read().decode()

    def post(fields):
        page = colors_tab()
        nonce = re.search(r'name="_wpnonce" value="([^"]+)"', page).group(1)
        fields = dict(fields, action="ffn_save_settings", ffn_tab="colors", _wpnonce=nonce)
        opener.open(urllib.request.Request(
            BASE + "/wp-admin/admin-post.php",
            data=urllib.parse.urlencode(fields).encode(),
        )).read()

    def profiles():
        data = json.loads(option_get("ffn_profiles") or "{}")
        return data if isinstance(data, dict) else {}

    try:
        # 1. UI.
        page = colors_tab()
        check("profile name field renders", 'name="profile_name"' in page)
        check("save profile button renders", re.search(r'name="profile_action" value="save"', page) is not None)

        # 2. Save the current palette as a profile.
        post({
            "color_preset": "custom",
            "colors[bg]": "#112233",
            "colors[text]": "#ddeeff",
            "profile_action": "save",
            "profile_name": "Ocean",
        })
        saved = profiles()
        check("profile stored under its name", "Ocean" in saved, str(saved.keys()))
        check("profile keeps the saved palette",
              saved.get("Ocean", {}).get("bg") == "#112233" and saved.get("Ocean", {}).get("text") == "#ddeeff",
              str(saved.get("Ocean")))

        # 3. It appears in the select.
        page = colors_tab()
        check("saved profile listed", '<option value="Ocean"' in page)

        # 3b. Profiles travel with the settings export/import.
        io_page = opener.open(BASE + "/wp-admin/themes.php?page=fetchfolio-next&tab=io").read().decode()
        nonces = re.findall(r'name="_wpnonce" value="([^"]+)"', io_page)
        exported = opener.open(urllib.request.Request(
            BASE + "/wp-admin/admin-post.php",
            data=urllib.parse.urlencode({"action": "ffn_export_settings", "_wpnonce": nonces[0]}).encode(),
        )).read()
        check("export includes color profiles", json.loads(exported).get("profiles", {}).get("Ocean", {}).get("bg") == "#112233")

        wp("option", "delete", "ffn_profiles")
        body, ctype = multipart(
            {"action": "ffn_save_settings", "ffn_tab": "io", "_wpnonce": nonces[1]},
            {"ffn_import": ("settings.json", exported, "application/json")},
        )
        opener.open(urllib.request.Request(
            BASE + "/wp-admin/admin-post.php", data=body, headers={"Content-Type": ctype},
        )).read()
        check("import restores color profiles", profiles().get("Ocean", {}).get("bg") == "#112233", str(profiles().keys()))

        # 4. A normal save leaves the profile alone.
        post({"color_preset": "custom", "colors[bg]": "#445566"})
        colors = json.loads(option_get("ffn_colors") or "{}")
        check("normal save updates the palette", colors.get("dark", {}).get("bg") == "#445566", str(colors.get("dark", {}).get("bg")))
        check("normal save leaves the profile", profiles().get("Ocean", {}).get("bg") == "#112233")

        # 5. Apply restores the profile and switches to Custom.
        post({"color_preset": "terminal", "colors[bg]": "#ffffff", "profile_action": "apply", "profile_id": "Ocean"})
        colors = json.loads(option_get("ffn_colors") or "{}")
        check("apply restores the profile palette",
              colors.get("dark", {}).get("bg") == "#112233" and colors.get("dark", {}).get("text") == "#ddeeff",
              str(colors.get("dark", {}).get("bg")))
        check("apply switches to Custom", colors.get("preset") == "custom", str(colors.get("preset")))

        # 6. Delete removes it.
        post({"profile_action": "delete", "profile_id": "Ocean"})
        check("delete removes the profile", "Ocean" not in profiles(), str(profiles().keys()))
        page = colors_tab()
        check("deleted profile gone from the select", '<option value="Ocean"' not in page)

        # 7. Empty name is ignored.
        post({"color_preset": "custom", "profile_action": "save", "profile_name": ""})
        check("empty name creates nothing", profiles() == {}, str(profiles()))
    finally:
        # 8. Cleanup.
        for name, value in (("ffn_colors", previous_colors), ("ffn_profiles", previous_profiles)):
            if value is None:
                wp("option", "delete", name)
            else:
                option_set(name, value)
        print("cleanup: ffn_colors and ffn_profiles restored")

    print()
    if failures:
        print(f"{len(failures)} check(s) failed")
        sys.exit(1)
    print("all checks passed")


if __name__ == "__main__":
    main()
