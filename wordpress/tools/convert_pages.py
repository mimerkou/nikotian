#!/usr/bin/env python3
"""Demo collection pages (el + en/) -> PHP templates of the WordPress theme.

The <main> markup is kept as it is (comments removed). Links to demo pages become nk_url() calls,
asset paths point to the theme's assets/ folder. Every referenced asset (and its WebP variants) is copied.
"""
import os
import re
import shutil
import sys

DEMO = sys.argv[1]
THEME = sys.argv[2]

PAGES = {
    'new-pianos': {'key': 'new', 'css': ['new-pianos'], 'js': True},
    'used-pianos': {'key': 'used', 'css': ['new-pianos', 'used-pianos'], 'js': True},
    'electric-pianos': {'key': 'electric', 'css': ['new-pianos', 'electric-pianos'], 'js': True},
    'guitars': {'key': 'guitar', 'css': ['new-pianos', 'guitars'], 'js': True},
}

assets = set()


def main_block(html):
    m = re.search(r'<main id="main">(.*?)</main>', html, re.S)
    return m.group(1)


def preload(html):
    m = re.search(r'<link rel="preload" as="image"[^>]*>', html)
    return m.group(0) if m else ''


def fix_asset_paths(value):
    def rep(m):
        path = m.group(2)
        assets.add(path)
        return '<?php echo $nk_a; ?>' + path[len('assets/'):]
    return re.sub(r'(\.\./)?(assets/[^\s",]+)', rep, value)


def fix_href(m):
    attr, val = m.group(1), m.group(2)
    if attr != 'href':
        return f'{attr}="{fix_asset_paths(val)}"'
    if re.match(r'^(https?:|mailto:|tel:|#)', val):
        return m.group(0)
    v = val[3:] if val.startswith('../') else val
    if v.startswith('assets/'):
        return f'href="{fix_asset_paths(v)}"'
    pm = re.match(r'^([a-z0-9-]+)\.html(\?[^#]*)?(#.*)?$', v)
    if not pm:
        raise SystemExit(f'unknown link: {val}')
    page = '' if pm.group(1) == 'index' else pm.group(1)
    tail = (pm.group(2) or '') + (pm.group(3) or '')
    return f'href="<?php echo esc_url( nk_url( \'{page}\' ) ); ?>{tail}"'


def convert(fragment):
    fragment = re.sub(r'\s*<!--.*?-->', '', fragment, flags=re.S)
    fragment = re.sub(r'\b(href|src|srcset|imagesrcset)="([^"]*)"', fix_href, fragment)
    if '<?' in fragment.replace('<?php', ''):
        raise SystemExit('unexpected <?')
    # drop the trailing whitespace of each line, keep the demo's indentation
    return '\n'.join(line.rstrip() for line in fragment.strip('\n').split('\n'))


def strip_data_for(link):
    return re.sub(r'\s*data-for="[^"]*"', '', link)


for page, cfg in PAGES.items():
    el = open(os.path.join(DEMO, page + '.html'), encoding='utf8').read()
    en = open(os.path.join(DEMO, 'en', page + '.html'), encoding='utf8').read()
    el_main, en_main = convert(main_block(el)), convert(main_block(en))
    pre = convert(strip_data_for(preload(el)))
    pre_en = convert(strip_data_for(preload(en)))
    if pre != pre_en:
        raise SystemExit(f'{page}: preload differs between el and en')
    css_calls = '\n'.join(
        f"nk_page_assets( '{c}', {'true' if (c == 'new-pianos' and cfg['js']) else 'false'} );" for c in cfg['css'])
    php = f"""<?php
/**
 * {page} — the collection page of the demo ({page}.html / en/{page}.html), markup as approved in Phase 05.
 * The cards are rendered by js/new-pianos.js (as in the demo) from the instruments of the «{cfg['key']}» collection,
 * printed inline by nk_collection_script(). Generated from the demo by tools/convert_pages.py.
 *
 * @package Nikotian
 */

defined( 'ABSPATH' ) || exit;

{css_calls}
nk_collection_script( '{cfg['key']}' );
nk_preload( static function ( string $nk_a ): void {{
	?>
{pre}
	<?php
}} );

get_header();
$nk_a = esc_url( NK_URI . '/assets/' );

if ( nk_is_en() ) :
	?>
<main id="main">
{en_main}
</main>
	<?php
else :
	?>
<main id="main">
{el_main}
</main>
	<?php
endif;

get_footer();
"""
    open(os.path.join(THEME, f'page-{page}.php'), 'w', encoding='utf8').write(php)
    print('template', page, len(php))

# assets referenced by the templates, with their WebP variants (name-<w>.webp)
copied = 0
for a in sorted(assets):
    src = os.path.join(DEMO, a)
    variants = [src]
    base, ext = os.path.splitext(src)
    if ext.lower() in ('.jpg', '.jpeg', '.png'):
        d = os.path.dirname(src)
        stem = os.path.basename(base)
        variants += [os.path.join(d, f) for f in os.listdir(d) if re.match(re.escape(stem) + r'-\d+\.webp$', f)]
    for v in variants:
        if not os.path.exists(v):
            raise SystemExit('missing asset ' + v)
        dst = os.path.join(THEME, os.path.relpath(v, DEMO))
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        shutil.copy2(v, dst)
        copied += 1
print('assets', len(assets), 'files', copied)
