"""Fetch reference text and a freely licensed lead photo for each mountain pass from Wikipedia.

Usage: python3 tools/fetch_pass_reference.py
Output: .tmp/pass_reference.json  ({pass title: {article, extract, image, image_page, license, artist}})

The article names below map each theme pass to its Wikipedia article. Writing the
pass descriptions/history is done by hand from these extracts; this tool only gathers
facts and photo URLs + license/credit so nothing is invented.
"""
from pathlib import Path
import json
import re
import ssl
import time
import urllib.error
import urllib.parse
import urllib.request

ROOT = Path(__file__).resolve().parent.parent
OUT = ROOT / ".tmp" / "pass_reference.json"
API = "https://en.wikipedia.org/w/api.php"
UA = "HorizonMotoThemeBuilder/1.0 (theme content tool)"


def ssl_context():
    # python.org builds on macOS ship without CA certs; fall back to certifi or the system bundle.
    try:
        import certifi
        return ssl.create_default_context(cafile=certifi.where())
    except ImportError:
        pass
    for path in ("/etc/ssl/cert.pem", "/usr/local/etc/openssl/cert.pem"):
        if Path(path).exists():
            return ssl.create_default_context(cafile=path)
    return ssl.create_default_context()


CTX = ssl_context()

ARTICLES = {
    "Trail Ridge Road High Point": "Trail Ridge Road",
    "Cottonwood Pass": "Cottonwood Pass",
    "Independence Pass": "Independence Pass (Colorado)",
    "Loveland Pass": "Loveland Pass",
    "Iceberg Pass": "Trail Ridge Road",
    "Fall River Pass": "Fall River Pass",
    "Guanella Pass": "Guanella Pass",
    "Hoosier Pass": "Hoosier Pass",
    "Slumgullion Summit": "Slumgullion Pass",
    "Fremont Pass": "Fremont Pass (Colorado)",
    "Berthoud Pass": "Berthoud Pass",
    "Monarch Pass": "Monarch Pass",
    "Juniper Pass": "Colorado State Highway 103",
    "Red Mountain Pass": "Red Mountain Pass",
    "Molas Pass": "Molas Pass",
    "Spring Creek Pass": "Spring Creek Pass",
    "Wolf Creek Pass": "Wolf Creek Pass",
    "Grand Mesa Summit": "Grand Mesa",
    "Milner Pass": "Milner Pass",
    "Vail Pass": "Vail Pass",
    "Coal Bank Pass": "Coal Bank Pass",
    "Tennessee Pass": "Tennessee Pass",
    "Cameron Pass": "Cameron Pass",
    "La Manga Pass": "La Manga Pass",
    "Lizard Head Pass": "Lizard Head Pass",
    "Tenderfoot Pass": "Tenderfoot Pass",
    "North Pass": "North Pass",
    "Red Hill Pass": "Red Hill Pass (Colorado)",
    "Cumbres Pass": "Cumbres Pass",
}

# Where the article's lead image isn't a photo of the pass (a map or highway shield),
# use this Wikimedia Commons file instead.
IMAGE_OVERRIDES = {
    "Trail Ridge Road High Point": "RMNP Trail Ridge Road Tundra.jpg",
    "Iceberg Pass": "Trail Ridge Road 2010 09.JPG",
    "Juniper Pass": "Squaw Pass Rd P6040206.jpg",
}


def get(params):
    params = {**params, "format": "json", "formatversion": "2", "redirects": "1"}
    req = urllib.request.Request(API + "?" + urllib.parse.urlencode(params), headers={"User-Agent": UA})
    # Wikipedia rate-limits bursts (HTTP 429); back off and retry, honouring Retry-After.
    for attempt in range(6):
        try:
            with urllib.request.urlopen(req, timeout=30, context=CTX) as r:
                return json.load(r)
        except urllib.error.HTTPError as e:
            if e.code != 429 or attempt == 5:
                raise
            wait = int(e.headers.get("Retry-After") or 0) or 5 * 2 ** attempt
            print(f"Rate limited; retrying in {wait}s")
            time.sleep(wait)


def strip_html(s):
    return re.sub(r"<[^>]+>", "", s or "").strip()


def main():
    titles = sorted(set(ARTICLES.values()))
    pages = {}
    for i in range(0, len(titles), 20):
        batch = titles[i : i + 20]
        d = get({
            "action": "query", "titles": "|".join(batch),
            "prop": "pageimages", "piprop": "name|original", "pilicense": "free",
        })
        norm = {n["from"]: n["to"] for n in d["query"].get("normalized", [])}
        redir = {n["from"]: n["to"] for n in d["query"].get("redirects", [])}
        by_title = {p["title"]: p for p in d["query"]["pages"]}
        for t in batch:
            final = redir.get(norm.get(t, t), norm.get(t, t))
            pages[t] = by_title.get(final, {"missing": True})

    # Full plain-text extracts are only returned one page per request.
    for t in titles:
        d = get({"action": "query", "titles": t, "prop": "extracts", "explaintext": "1"})
        page = d["query"]["pages"][0]
        if t in pages and not page.get("missing"):
            pages[t]["extract"] = page.get("extract", "")
        time.sleep(0.5)

    files = sorted({p.get("pageimage") for p in pages.values() if p.get("pageimage")} | {f.replace(" ", "_") for f in IMAGE_OVERRIDES.values()})
    licenses = {}
    for i in range(0, len(files), 20):
        d = get({
            "action": "query", "titles": "|".join("File:" + f for f in files[i : i + 20]),
            "prop": "imageinfo", "iiprop": "url|extmetadata", "iiurlwidth": "1600",
        })
        for p in d["query"]["pages"]:
            info = (p.get("imageinfo") or [{}])[0]
            meta = info.get("extmetadata", {})
            licenses[p["title"].split(":", 1)[1].replace(" ", "_")] = {
                "image": info.get("thumburl") or info.get("url"),
                "image_page": info.get("descriptionurl"),
                "license": strip_html(meta.get("LicenseShortName", {}).get("value")),
                "artist": strip_html(meta.get("Artist", {}).get("value")),
            }

    out = {}
    for name, article in ARTICLES.items():
        p = pages.get(article, {})
        file = IMAGE_OVERRIDES.get(name) or p.get("pageimage") or ""
        img = licenses.get(file.replace(" ", "_"), {})
        out[name] = {
            "article": article,
            "missing": bool(p.get("missing")),
            "extract": (p.get("extract") or "")[:6000],
            **img,
        }
    OUT.parent.mkdir(exist_ok=True)
    OUT.write_text(json.dumps(out, indent=1, ensure_ascii=False))
    missing = [k for k, v in out.items() if v["missing"]]
    no_img = [k for k, v in out.items() if not v.get("image")]
    print(f"Wrote {OUT}: {len(out)} passes; missing articles: {missing}; no free image: {no_img}")


if __name__ == "__main__":
    main()
