#!/usr/bin/env python3
"""E2E test for the API Catalog, Agent Skills, and the MCP catalog entry.

Covers:
  1. /.well-known/api-catalog: media type, HEAD Link header, linkset links.
  2. /.well-known/openapi.json: OpenAPI 3.1 structure, and every listed path
     and parameter name exists in the live REST API; no comment routes.
  3. /health answers {"status": "ok"}.
  4. Agent Skills index fields, and the digest matches the served SKILL.md.
  5. The MCP entry appears in the AI Catalog only while /mcp/server-card
     really answers with a Server Card.

Part 5 puts a temporary static card into the wp-app container. WordPress must
reach its own public address there, so Apache has to listen on port 5555
inside the container too (once per container):

    docker exec wp-app sh -c 'echo "Listen 5555" > /etc/apache2/conf-enabled/port-5555.conf'
    docker restart wp-app
"""

import hashlib
import json
import re
import subprocess
import sys
import urllib.error
import urllib.request

BASE = "http://localhost:5555"
DOCKER = ["docker", "exec", "wp-app"]
WP = DOCKER + ["wp", "--allow-root", "--path=/var/www/html"]
CARD_TYPE = "application/mcp-server-card+json"
ROOT = "/var/www/html"

failures = []


def check(name, condition, detail=""):
    status = "PASS" if condition else "FAIL"
    print(f"{status}  {name}" + (f"  ({detail})" if detail else ""))
    if not condition:
        failures.append(name)


def fetch(url, method="GET"):
    request = urllib.request.Request(url if "://" in url else BASE + url, method=method)
    try:
        with urllib.request.urlopen(request, timeout=20) as response:
            return response.status, response.headers, response.read()
    except urllib.error.HTTPError as error:
        return error.code, error.headers, error.read()


def fetch_json(path, media_type):
    status, headers, body = fetch(path)
    check(f"{path} answers 200 {media_type}",
          status == 200 and headers.get_content_type() == media_type,
          f"{status} {headers.get_content_type()}")
    check(f"{path} is noindex and not cached",
          "noindex" in (headers.get("X-Robots-Tag") or "")
          and "no-cache" in (headers.get("Cache-Control") or ""))
    try:
        return json.loads(body)
    except ValueError:
        check(f"{path} is valid JSON", False)
        return {}


def schema_errors(schema, path=""):
    """Leftovers of WordPress argument definitions that JSON Schema forbids."""
    errors = []
    if isinstance(schema, dict):
        for key, value in schema.items():
            if key == "required" and not isinstance(value, list):
                errors.append(f"{path}/required")
            if key in ("sanitize_callback", "validate_callback", "arg_options"):
                errors.append(f"{path}/{key}")
            if key in ("enum", "oneOf", "anyOf") and not isinstance(value, list):
                errors.append(f"{path}/{key}")
            if key == "properties" and not isinstance(value, dict):
                errors.append(f"{path}/{key}")
            errors += schema_errors(value, f"{path}/{key}")
    elif isinstance(schema, list):
        for index, value in enumerate(schema):
            errors += schema_errors(value, f"{path}/{index}")
    return errors


def test_api_catalog():
    linkset = fetch_json("/.well-known/api-catalog", "application/linkset+json").get("linkset", [])
    check("Linkset has one API entry", len(linkset) == 1)
    entry = linkset[0] if linkset else {}
    check("Linkset anchor", entry.get("anchor") == BASE + "/wp-json/wp/v2/", entry.get("anchor", ""))
    for relation in ("service-desc", "service-doc", "status"):
        target = (entry.get(relation) or [{}])[0]
        status, headers, _ = fetch(target.get("href", "/missing"))
        check(f"{relation} target is served as declared",
              status == 200 and headers.get_content_type() == target.get("type"),
              f"{status} {headers.get_content_type()}")

    status, headers, _ = fetch("/.well-known/api-catalog", "HEAD")
    check("HEAD sends the api-catalog Link header",
          status == 200 and 'rel="api-catalog"' in (headers.get("Link") or ""))

    health = fetch_json("/health", "application/health+json")
    check("Health status is ok", health == {"status": "ok"}, str(health))


def test_openapi():
    document = fetch_json("/.well-known/openapi.json", "application/vnd.oai.openapi+json")
    check("OpenAPI version 3.1", str(document.get("openapi", "")).startswith("3.1."))
    check("OpenAPI info has title and version",
          bool(document.get("info", {}).get("title")) and bool(document.get("info", {}).get("version")))
    paths = document.get("paths", {})
    check("OpenAPI lists exactly the public endpoints",
          sorted(paths) == ["/wp-json/", "/wp-json/wp/v2/pages", "/wp-json/wp/v2/posts"], str(sorted(paths)))
    check("No comment routes", "comments" not in " ".join(paths))

    routes = json.loads(fetch("/wp-json/")[2])["routes"]
    for path, item in paths.items():
        status, headers, _ = fetch(path)
        check(f"{path} is public", status == 200 and headers.get_content_type() == "application/json", str(status))
        operation = item.get("get", {})
        check(f"{path} describes only GET", list(item) == ["get"])
        check(f"{path} has operationId and a 200 response",
              bool(operation.get("operationId")) and "description" in operation.get("responses", {}).get("200", {}))
        live = next((endpoint["args"] for endpoint in routes[path[len("/wp-json"):]]["endpoints"]
                     if "GET" in endpoint["methods"]), {})
        names = [parameter["name"] for parameter in operation.get("parameters", [])]
        check(f"{path} parameters match the live API", sorted(names) == sorted(live), f"{len(names)}")
        check(f"{path} parameters are well formed",
              all(p["in"] == "query" and isinstance(p["required"], bool) and isinstance(p["schema"], dict)
                  for p in operation.get("parameters", [])))
        errors = [error for p in operation.get("parameters", []) for error in schema_errors(p["schema"], p["name"])]
        check(f"{path} schemas are plain JSON Schema", not errors, ", ".join(errors[:5]))


def test_agent_skills():
    index = fetch_json("/.well-known/agent-skills/index.json", "application/json")
    check("Skills $schema",
          index.get("$schema") == "https://schemas.agentskills.io/discovery/0.2.0/schema.json")
    skills = index.get("skills", [])
    check("Skills index has an entry", len(skills) >= 1)
    for skill in skills:
        check("Skill has every required field",
              all(skill.get(key) for key in ("name", "type", "description", "url", "digest")))
        check("Skill name and type are valid",
              re.fullmatch(r"[a-z0-9]+(-[a-z0-9]+)*", skill["name"]) and skill["type"] == "skill-md")
        check("Skill description length", len(skill["description"]) <= 1024)
        status, headers, body = fetch(skill["url"])
        check("SKILL.md is Markdown in UTF-8", status == 200 and headers.get_content_type() == "text/markdown"
              and (headers.get_content_charset() or "") == "utf-8", f"{status} {headers.get('Content-Type')}")
        check("SKILL.md is noindex", "noindex" in (headers.get("X-Robots-Tag") or ""))
        check("Digest matches the served bytes",
              skill["digest"] == "sha256:" + hashlib.sha256(body).hexdigest())
        text = body.decode()
        check("Front matter matches the index",
              f"\nname: {skill['name']}\n" in text and f"\ndescription: {skill['description']}\n" in text)


def mcp_entries():
    subprocess.run(WP + ["transient", "delete", "ffn_mcp_server_card"], capture_output=True)
    catalog = json.loads(fetch("/.well-known/ai-catalog.json")[2])
    return [entry for entry in catalog["entries"] if entry["type"] == CARD_TYPE], catalog


def place_card(media_type, body):
    script = (f"mkdir -p {ROOT}/mcp && printf '%s' \"$1\" > {ROOT}/mcp/server-card"
              f" && printf 'ForceType %s\\n' \"$2\" > {ROOT}/mcp/.htaccess")
    subprocess.run(DOCKER + ["sh", "-c", script, "sh", body, media_type], check=True)


def remove_card():
    subprocess.run(DOCKER + ["sh", "-c", f"rm -f {ROOT}/mcp/server-card {ROOT}/mcp/.htaccess; rmdir {ROOT}/mcp"],
                   capture_output=True)
    subprocess.run(WP + ["transient", "delete", "ffn_mcp_server_card"], capture_output=True)


def test_mcp_entry():
    loopback = subprocess.run(DOCKER + ["curl", "-s", "-o", "/dev/null", BASE + "/health"]).returncode == 0
    check("WordPress can reach its own address", loopback, "see the setup note in this file")
    if subprocess.run(DOCKER + ["test", "-e", f"{ROOT}/mcp"]).returncode == 0:
        check("No /mcp directory exists before the test", False)
        return

    entries, before = mcp_entries()
    check("No MCP entry without a Server Card", entries == [])
    try:
        place_card("text/html", '{"name":"test.example/site"}')
        check("No MCP entry for a wrong media type", mcp_entries()[0] == [])
        place_card(CARD_TYPE, "not json")
        check("No MCP entry for an invalid card", mcp_entries()[0] == [])

        place_card(CARD_TYPE, '{"name":"test.example/site"}')
        entries, after = mcp_entries()
        check("MCP entry appears with a real card", len(entries) == 1)
        entry = entries[0] if entries else {}
        check("MCP entry fields", entry.get("identifier") == "urn:air:localhost:mcp-server"
              and entry.get("url") == BASE + "/mcp/server-card"
              and bool(entry.get("displayName")) and bool(entry.get("description")))
        check("Other catalog content is unchanged",
              {**after, "entries": [e for e in after["entries"] if e["type"] != CARD_TYPE]} == before)
    finally:
        remove_card()
    check("MCP entry disappears with the card", mcp_entries()[0] == [])


if __name__ == "__main__":
    test_api_catalog()
    test_openapi()
    test_agent_skills()
    test_mcp_entry()
    print(f"\n{len(failures)} failure(s)")
    sys.exit(1 if failures else 0)
