#!/usr/bin/env python3
"""
Export a WordPress demo site, seen signed out, as plain files for a static host.

Usage:
    demo/export-static.py SOURCE_URL TARGET_URL [OUTPUT_DIR] [--style light] [--shop] [--search WORD]

    SOURCE_URL  Origin of the running demo, such as https://example.test
    TARGET_URL  Origin the copy will be served from, such as https://demo.example.com
    OUTPUT_DIR  Defaults to .export next to this script. It is emptied first,
                except for a .spacefast/ folder, which is kept.
    --style     "light" exports the theme's Light style, whatever style the
                site has saved. Without it, the saved style is exported.
    --shop      Include the shop. It is left out by default.
    --search    Query for the one sample search results page, posts only.
                Defaults to "site". Only the first page of results is kept.

Needs Python 3 only. Nothing is published. Leaving out the shop, or choosing a
style, needs static-export-switch.php in the site's mu-plugins folder; seed.php
puts it there.
"""

import argparse
import html
import json
import re
import shutil
import ssl
import sys
import urllib.error
import urllib.request
from pathlib import Path
from urllib.parse import quote, unquote, urljoin, urlsplit

MARKER = '# static-export'
ASSET_DIRS = ('/wp-content/', '/wp-includes/')
SKIP = re.compile(r'^/(wp-json|wp-admin|wp-login\.php|wp-signup\.php|wp-register\.php|xmlrpc\.php|wp-comments-post\.php|wp-trackback\.php)(/|$)|/(feed|embed|trackback)(/|$)')
TEXT_TYPES = ('.css', '.js', '.mjs', '.json', '.svg')
KEEP = '.spacefast'
SHOP = r'plugins/woocommerce|class=["\'][^"\']*\bwc-block-|href=["\'][^"\']*/(?:shop|cart|checkout|my-account|product|product-category|product-tag)/'


def origin_of(url):
    parts = urlsplit(url)
    if parts.scheme not in ('http', 'https') or not parts.netloc or parts.path not in ('', '/'):
        sys.exit(f'Not an origin (scheme and host only): {url}')
    return f'{parts.scheme}://{parts.netloc}'


class Export:
    def __init__(self, source, target, out, search, style=None, shop=False):
        self.source = origin_of(source)
        self.target = origin_of(target)
        self.host = urlsplit(self.source).netloc
        self.out = out
        self.search = search
        self.shop = shop
        self.switch = '.'.join(([style] if style else []) + ([] if shop else ['noshop']))
        self.context = ssl.create_default_context()
        hostname = urlsplit(self.source).hostname
        if hostname in ('localhost', '127.0.0.1') or hostname.endswith(('.test', '.localhost')):
            self.context.check_hostname = False
            self.context.verify_mode = ssl.CERT_NONE
        self.queue = []
        self.seen = set()
        self.authors = set()
        self.private_names = set()
        self.avatars = {}
        self.errors = []
        self.notes = []
        self.pages = 0
        self.assets = 0

    def fetch(self, url):
        request = urllib.request.Request(url, headers={'User-Agent': 'static-export'})
        if self.switch and urlsplit(url).netloc == self.host:
            request.add_header('Cookie', f'wp_static_export={self.switch}')
        try:
            with urllib.request.urlopen(request, context=self.context, timeout=60) as response:
                return response.status, response.geturl(), response.headers, response.read()
        except urllib.error.HTTPError as error:
            return error.code, url, error.headers, error.read()
        except (urllib.error.URLError, OSError) as error:
            return 0, url, {}, str(error).encode()

    def api(self, route):
        items, page, pages = [], 1, 1
        while page <= pages:
            joiner = '&' if '?' in route else '?'
            status, _, headers, body = self.fetch(f'{self.source}/wp-json/wp/v2/{route}{joiner}per_page=100&page={page}')
            if status != 200:
                self.notes.append(f'REST {route} returned {status}; relying on links for it')
                break
            items += json.loads(body)
            pages = int(headers.get('X-WP-TotalPages') or 1)
            page += 1
        return items

    def add(self, url, base=None):
        url = html.unescape(url.strip())
        if not url or url.startswith(('#', 'data:', 'mailto:', 'tel:', 'javascript:')):
            return
        parts = urlsplit(urljoin(base or self.source + '/', url))
        if parts.scheme not in ('http', 'https') or parts.netloc != self.host:
            return
        path = quote(unquote(parts.path or '/'), safe='/-._~!$&\'()*+,;=:@')
        if SKIP.search(path):
            return
        is_asset = path.startswith(ASSET_DIRS)
        if is_asset and (path.endswith(('/', '.php')) or '.' not in path.rsplit('/', 1)[-1]):
            return
        if not is_asset:
            if parts.query:
                return
            if re.match(r'^/author/', path) and path.split('/')[2] not in self.authors:
                return
            if '.' not in path.rsplit('/', 1)[-1] and not path.endswith('/'):
                path += '/'
        if path not in self.seen:
            self.seen.add(path)
            self.queue.append((path, parts.query if is_asset else ''))

    def seed(self):
        posts = self.api('posts?_fields=link,author')
        pages = self.api('pages?_fields=link')
        terms = self.api('categories?_fields=link,count') + self.api('tags?_fields=link,count')
        users = self.api('users?_fields=id,slug,name')
        author_ids = {post['author'] for post in posts}
        for user in users:
            if user['id'] in author_ids:
                self.authors.add(user['slug'])
            else:
                self.private_names.update((user['slug'], user['name']))
        self.add('/')
        for item in posts + pages:
            self.add(item['link'])
        for term in terms:
            if term.get('count'):
                self.add(term['link'])
        for slug in sorted(self.authors):
            self.add(f'/author/{slug}/')
        self.sitemap(self.source + '/wp-sitemap.xml')

    def sitemap(self, url):
        status, _, _, body = self.fetch(url)
        if status != 200 or b'<loc>' not in body:
            self.notes.append(f'No sitemap at {urlsplit(url).path} (status {status})')
            return
        for loc in re.findall(r'<loc>([^<]+)</loc>', body.decode()):
            loc = html.unescape(loc)
            if 'wp-sitemap-users' in loc:
                continue
            if loc.endswith('.xml'):
                self.sitemap(loc)
            else:
                self.add(loc)

    def rewrite(self, text):
        host = re.escape(self.host)
        target_host = self.target.split('://', 1)[1]
        for slash in ('/', '\\/'):
            text = re.sub(rf'(?:https?:)?{re.escape(slash * 2)}{host}(?![\w.-])', lambda _, slash=slash: self.target.replace('/', slash), text)
        text = re.sub(rf'https?%3A%2F%2F{host}(?![\w.-])', lambda _: quote(self.target, safe=''), text, flags=re.I)
        return text.replace(f'"{self.host}"', f'"{target_host}"')

    def discover(self, text, base):
        plain = re.sub(r'sourceURL=\S+', '', text.replace('\\/', '/'))
        for url in re.findall(rf'(?:https?:)?//{re.escape(self.host)}(?![\w.-])[^\s"\'<>()\\,]*', plain):
            self.add(url, base)
        for url in re.findall(r'url\(\s*["\']?([^"\')]+)', plain):
            self.add(url, base)
        for url in re.findall(r'@import\s+["\']([^"\']+)', plain):
            self.add(url, base)

    def discover_html(self, text, base):
        self.discover(text, base)
        for tag in re.findall(r'<[a-zA-Z][^>]*>', text):
            for url in re.findall(r'\s(?:href|src|poster|data-src)\s*=\s*["\']([^"\']*)', tag):
                self.add(url, base)
            for value in re.findall(r'\s(?:srcset|imagesrcset)\s*=\s*["\']([^"\']*)', tag):
                for candidate in value.split(','):
                    if candidate.split():
                        self.add(candidate.split()[0], base)

    def avatar(self, match):
        url = match.group(0)
        if url not in self.avatars:
            status, _, headers, body = self.fetch(html.unescape(url))
            if status != 200:
                self.errors.append((status, url))
                self.avatars[url] = url
            else:
                extension = 'jpg' if 'jpeg' in headers.get('Content-Type', '') else 'png'
                size = re.search(r'[?;&]s=(\d+)', url)
                name = f'avatar-{len(set(self.avatars.values())) + 1}-{size.group(1) if size else "0"}.{extension}'
                path = f'/wp-content/uploads/avatars/{name}'
                self.save(path, body)
                self.assets += 1
                self.avatars[url] = self.target + path
        return self.avatars[url]

    def clean(self, text):
        def link(match):
            tag = match.group(0)
            rel = re.search(r'\srel=["\']([^"\']*)', tag)
            rel = rel.group(1).lower() if rel else ''
            drop = rel in ('https://api.w.org/', 'edituri', 'wlwmanifest', 'pingback', 'shortlink') or (
                rel == 'alternate' and re.search(r'(rss|atom)\+xml|oembed|application/json', tag))
            return '' if drop else tag

        text = re.sub(r'<link\b[^>]*>\n?', link, text)
        text = re.sub(r'<meta\s+name=["\'](?:generator|robots)["\'][^>]*>\n?', '', text)
        text = re.sub(r'(<meta charset=[^>]*>)', r'\1\n<meta name="robots" content="noindex, nofollow" />', text, count=1)
        text = re.sub(r'<script type="speculationrules">.*?</script>\n?', '', text, flags=re.S)
        text = re.sub(r'<script\b[^>]*>(?:(?!</script>).)*?(?:ajaxurl|wpApiSettings|createNonceMiddleware|"nonce")(?:(?!</script>).)*</script>\n?', '', text, flags=re.S)
        text = re.sub(r'<a\b[^>]*href=["\'][^"\']*/(?:wp-login\.php|wp-signup\.php|wp-admin/)[^"\']*["\'][^>]*>.*?</a>', '', text, flags=re.S)
        text = re.sub(r'href=(["\'])[^"\']*\?replytocom=\d+#respond\1', 'href="#respond"', text)
        text = re.sub(r'https?://(?:[\w-]+\.)?gravatar\.com/avatar/[^\s"\'<>]+', self.avatar, text)

        def search_form(match):
            tag = match.group(0)
            if not re.search(r'role=["\']search["\']', tag):
                return tag
            tag = re.sub(r'\saction=(["\'])[^"\']*\1', f' action="{self.source}/search/"', tag)
            return tag[:-1].rstrip() + ' title="Static demo: search shows one sample results page">'

        text = re.sub(r'<form\b[^>]*>', search_form, text)
        # The search dialog needs WordPress. Without it, the icon leads to the sample page.
        text = re.sub(r'\sdata-plastc-search="[^"]*"', '', text)
        text = re.sub(r'<dialog class="plastc-search".*?</dialog>\n?', '', text, flags=re.S)
        text = re.sub(r'<script\b[^>]*\bid="(?:plastc-search-js-module|wp-script-module-data-plastc-search)"[^>]*>.*?</script>\n?', '', text, flags=re.S)

        def comment_form(match):
            form = re.sub(r'\saction=(["\'])[^"\']*\1', '', match.group(0), count=1)
            form = re.sub(r'<(input|button)\b(?=[^>]*type=["\']submit["\'])', r'<\1 disabled aria-describedby="static-comments-note"', form)
            note = '<p class="screen-reader-text" id="static-comments-note">Comments cannot be sent from this static demo.</p>'
            return form.replace('</form>', note + '</form>')

        return re.sub(r'<form\b[^>]*id=["\']commentform["\'].*?</form>', comment_form, text, flags=re.S)

    def save(self, path, body):
        relative = unquote(path).lstrip('/')
        if not relative or relative.endswith('/'):
            relative += 'index.html'
        file = (self.out / relative).resolve()
        if not file.is_relative_to(self.out):
            sys.exit(f'Refusing to write outside the output folder: {path}')
        file.parent.mkdir(parents=True, exist_ok=True)
        file.write_bytes(body)

    def page(self, text, path, base):
        text = self.clean(text)
        self.discover_html(text, base)
        self.save(path, self.rewrite(text).encode())
        self.pages += 1

    def crawl(self):
        while self.queue:
            path, query = self.queue.pop(0)
            url = self.source + path + (f'?{query}' if query else '')
            status, final, headers, body = self.fetch(url)
            if status != 200:
                self.errors.append((status, url))
                continue
            if urlsplit(final).netloc != self.host:
                self.errors.append(('redirects off site', url))
                continue
            if urlsplit(final).path != urlsplit(url).path:
                self.notes.append(f'{path} redirects to {urlsplit(final).path}')
                self.add(final)
            if 'text/html' in headers.get('Content-Type', ''):
                self.page(body.decode(), path, final)
                continue
            if path.endswith(TEXT_TYPES):
                text = body.decode()
                self.discover(text, url)
                if path.endswith(('.js', '.mjs')):
                    for module in re.findall(r'(?:\bfrom|\bimport)\s*\(?\s*["\'](\.{1,2}/[^"\']+)["\']', text):
                        self.add(module, url)
                body = self.rewrite(text).encode()
            self.save(path, body)
            self.assets += 1

    def special(self, url, path, expected):
        status, final, _, body = self.fetch(url)
        if status != expected:
            self.errors.append((status, url))
            return
        text = body.decode()
        if path == '/search/':
            text = re.sub(r'<nav\b[^>]*wp-block-query-pagination.*?</nav>', '', text, flags=re.S)
        self.page(text, path, final)

    def prepare(self):
        if self.out.exists() and any(entry.name != KEEP for entry in self.out.iterdir()):
            robots = self.out / 'robots.txt'
            if not robots.is_file() or not robots.read_text().startswith(MARKER):
                sys.exit(f'{self.out} is not empty and is not an earlier export. Nothing was changed.')
            for entry in self.out.iterdir():
                if entry.name == KEEP:
                    continue
                if entry.is_dir() and not entry.is_symlink():
                    shutil.rmtree(entry)
                else:
                    entry.unlink()
        self.out.mkdir(parents=True, exist_ok=True)
        (self.out / 'robots.txt').write_text(f'{MARKER}\nUser-agent: *\nDisallow: /\n')

    def run(self):
        status, _, headers, _ = self.fetch(self.source + '/')
        if status != 200:
            sys.exit(f'{self.source}/ returned {status}. Nothing was changed.')
        if self.switch and headers.get('X-Static-Export') != self.switch:
            sys.exit(f'{self.source} did not answer the export switch. Copy demo/static-export-switch.php '
                     'into its wp-content/mu-plugins/ folder, or run demo/seed.php. Nothing was changed.')
        self.prepare()
        self.seed()
        self.seen.add('/search/')
        self.special(f'{self.source}/?s={quote(self.search)}&post_type=post', '/search/', 200)
        self.special(f'{self.source}/static-export-missing-page/', '/404.html', 404)
        self.crawl()
        return self.report()

    def report(self):
        files = [file for file in self.out.rglob('*') if file.is_file() and file.relative_to(self.out).parts[0] != KEEP]
        size = sum(file.stat().st_size for file in files)
        checks = {
            'Source host': re.escape(self.host),
            'REST, XML-RPC, login or admin': r'wp-json|xmlrpc\.php|wp-login\.php|wp-admin/',
            'Local paths': r'/Users/|/home/\w+/|/var/www',
            'Email addresses': r'[\w.+-]+@[\w-]+(?:\.[\w-]+)*\.[a-z]{2,}\b',
            'PHP debug output': r'(?:Warning|Notice|Deprecated|Fatal error)(?:</b>)?:.{0,300}? on line ',
        }
        if self.private_names:
            checks['Accounts that are not post authors'] = '|'.join(rf'\b{re.escape(name)}\b' for name in self.private_names if name)
        if not self.shop:
            checks['Shop left in the copy'] = SHOP
        found = {}
        for file in files:
            text = file.read_bytes().decode('utf-8', 'ignore')
            for label, pattern in checks.items():
                if label in ('Email addresses', 'PHP debug output') and file.suffix not in ('.html', '.json', '.txt'):
                    continue
                matches = re.findall(pattern, text, flags=re.I)
                if matches:
                    found.setdefault(label, []).append((str(file.relative_to(self.out)), sorted(set(matches))[:3]))

        print(f'Exported {self.source} for {self.target} into {self.out}')
        print(f'HTML pages: {self.pages}')
        print(f'Assets: {self.assets}')
        print(f'Total size: {size / 1024 / 1024:.1f} MB in {len(files)} files')
        print(f'URLs with errors: {len(self.errors)}')
        for status, url in self.errors:
            print(f'  {status} {url}')
        print(f'References to the source host: {len(found.get("Source host", []))} files')
        for label, matches in found.items():
            print(f'Check: {label}')
            for name, values in matches[:10]:
                print(f'  {name}: {", ".join(values)}')
            if len(matches) > 10:
                print(f'  and {len(matches) - 10} more files')
        for note in self.notes:
            print(f'Note: {note}')
        return 1 if self.errors or 'Source host' in found or 'Shop left in the copy' in found else 0


def main():
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument('source_url')
    parser.add_argument('target_url')
    parser.add_argument('output_dir', nargs='?', default=Path(__file__).resolve().parent / '.export')
    parser.add_argument('--search', default='site')
    parser.add_argument('--style', choices=['light'])
    parser.add_argument('--shop', action='store_true')
    args = parser.parse_args()
    export = Export(args.source_url, args.target_url, Path(args.output_dir).resolve(), args.search, args.style, args.shop)
    sys.exit(export.run())


if __name__ == '__main__':
    main()
