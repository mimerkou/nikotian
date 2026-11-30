#!/usr/bin/env python3
"""Demo pages (el + en/) -> theme/sections/<page>.json: one entry per <section>, for the Elementor widgets.

Each section keeps the demo's markup as a template. What Robert may change becomes a field:
  - every run of visible text (with *italic*, **bold** and line breaks) — Greek and English, or one shared
    value when both languages use the same text (years, phone numbers, names);
  - every photograph (the image itself and its alternative text in both languages).
Everything else stays fixed: structure, classes, links, accessibility texts (translated as in the demo).

Template tokens: {{f:key}} text field · {{img:key}} photograph · {{x:n}} fixed text (Greek/English) ·
{{u:page}} link to a page of the site · {{A}} theme assets/ URL · {{form:...}} contact form hooks.
"""
import html
import json
import os
import re
import sys

DEMO, OUT = sys.argv[1], sys.argv[2]

PAGES = {
    'home': ('index', ['Εισαγωγή', 'Ο Οίκος και χρονολόγιο', 'Τεχνογνωσία', 'Το πιάνο που σας ταιριάζει',
                       'Οι συλλογές', 'Κλασικές κιθάρες', 'Επισκεφθείτε την έκθεση']),
    'about': ('about', ['Εισαγωγή', 'Η αρχή', 'Η διαδρομή μας', 'Η επόμενη γενιά', 'Σήμερα']),
    'services': ('services', ['Εισαγωγή', 'Οι υπηρεσίες', 'Η τεχνογνωσία στην πράξη', 'Επικοινωνία']),
    'contact': ('contact', ['Εισαγωγή', 'Στοιχεία επικοινωνίας και φόρμα']),
    'privacy': ('privacy', ['Πολιτική απορρήτου']),
}
PAGE_TITLES = {'home': 'Αρχική', 'about': 'Ο Οίκος', 'services': 'Υπηρεσίες', 'contact': 'Επικοινωνία',
               'privacy': 'Πολιτική απορρήτου'}

INLINE = {'em', 'strong', 'br'}
VOID = {'img', 'br', 'source', 'input', 'meta', 'link', 'hr', 'col', 'wbr'}
TRANSLATABLE_ATTRS = {'alt', 'aria-label', 'title', 'placeholder', 'content', 'aria-roledescription', 'data-pending',
                      'datetime', 'value'}
LETTER = re.compile(r'[A-Za-zͰ-Ͽἀ-῿0-9]')
TOKEN = re.compile(r'(<[^>]+>)|([^<]+)')
ATTR = re.compile(r'([a-zA-Z_:][-a-zA-Z0-9_:.]*)(?:\s*=\s*"([^"]*)")?')


def tokens(fragment):
    out = []
    for m in TOKEN.finditer(fragment):
        if m.group(1):
            raw = m.group(1)
            mm = re.match(r'<(/?)([a-zA-Z0-9]+)', raw)
            name = mm.group(2).lower()
            close = mm.group(1) == '/'
            attrs = [] if close else ATTR.findall(raw[len(mm.group(0)):].rstrip('/>').rstrip())
            void = name in VOID or raw.endswith('/>')
            out.append({'t': 'tag', 'raw': raw, 'name': name, 'close': close, 'attrs': attrs, 'void': void})
        else:
            out.append({'t': 'text', 'raw': m.group(2)})
    return out


def is_run_material(tok):
    return tok['t'] == 'text' or (tok['name'] in INLINE)


def take_run(toks, i):
    run = []
    while i < len(toks) and is_run_material(toks[i]):
        run.append(toks[i])
        i += 1
    return i, run


def run_text(run):
    """Run -> field value: plain text with *italic*, **bold** and \\n for <br>."""
    s = ''
    for t in run:
        if t['t'] == 'text':
            s += t['raw']
        elif t['name'] == 'em':
            s += '*'
        elif t['name'] == 'strong':
            s += '**'
        elif t['name'] == 'br':
            s += '\n'
    s = html.unescape(s)
    s = re.sub(r'[ \t]*\n[ \t]*(?=\S)', lambda m: '\n' if m.group(0).strip(' \t') == '\n' else ' ', s)
    return s


def split_ws(s):
    m = re.match(r'^(\s*)(.*?)(\s*)$', s, re.S)
    return m.group(1), m.group(2), m.group(3)


def norm_href(v):
    if v.startswith('../'):
        v = v[3:]
    return v


def href_token(v):
    if re.match(r'^(https?:|mailto:|tel:|#)', v):
        return v
    v = norm_href(v)
    pm = re.match(r'^([a-z0-9-]+)\.html(\?[^#]*)?(#.*)?$', v)
    if not pm:
        raise SystemExit('unknown link ' + v)
    page = '' if pm.group(1) == 'index' else pm.group(1)
    return '{{u:' + page + '}}' + (pm.group(2) or '') + (pm.group(3) or '')


def asset_value(v):
    return re.sub(r'(\.\./)?assets/', '{{A}}', v)


def role(stack, tag=None):
    classes = ' '.join(c for e in stack[-3:] for c in e['class'].split())
    names = [e['name'] for e in stack]
    last = stack[-1] if stack else {'name': '', 'class': ''}
    c = last['class']
    n = last['name']
    if 'eyebrow' in c:
        return 'Μικρή επικεφαλίδα'
    if n == 'h1':
        return 'Τίτλος σελίδας'
    if n == 'h2':
        return 'Τίτλος'
    if n in ('h3', 'h4'):
        return 'Υπότιτλος'
    if n == 'figcaption' or 'caption' in c:
        return 'Λεζάντα'
    if n == 'button' or 'btn' in c:
        return 'Κουμπί'
    if n == 'a':
        return 'Σύνδεσμος'
    if n == 'label':
        return 'Πεδίο φόρμας'
    if n == 'dt':
        return 'Ετικέτα'
    if n == 'dd' or 'value' in c:
        return 'Στοιχείο'
    if n == 'time' or 'year' in c:
        return 'Χρονιά'
    if 'title' in c:
        return 'Τίτλος'
    if n == 'li' or 'li' in names[-2:]:
        return 'Στοιχείο λίστας'
    return 'Κείμενο'


def fixed_context(stack):
    for e in stack:
        if 'visually-hidden' in e['class'] or e.get('aria_hidden') or 'crumbs' in e['class'] or e['name'] in ('title', 'option'):
            return True
    return False


def build_section(page, idx, title, el_html, en_html):
    E, N = tokens(el_html), tokens(en_html)
    out = []
    fields = []
    fixed = []
    stack = []
    counters = {}
    i = j = 0

    def new_key(prefix):
        counters[prefix] = counters.get(prefix, 0) + 1
        return f'{prefix}{counters[prefix]}'

    def fixed_tok(a, b):
        if a == b:
            return a
        fixed.append([a, b])
        return '{{x:%d}}' % (len(fixed) - 1)

    while i < len(E) or j < len(N):
        a = E[i] if i < len(E) else None
        b = N[j] if j < len(N) else None
        if a is None or b is None:
            raise SystemExit(f'{page}#{idx}: streams end differently')
        if is_run_material(a) or is_run_material(b):
            i, ra = take_run(E, i)
            j, rb = take_run(N, j)
            ta, tb = run_text(ra), run_text(rb)
            lead, core_a, trail = split_ws(ta)
            _, core_b, _ = split_ws(tb)
            if not core_a and not core_b:
                out.append(''.join(t['raw'] for t in ra))
                continue
            if not LETTER.search(core_a) or fixed_context(stack):
                raw_a = ''.join(t['raw'] for t in ra)
                raw_b = ''.join(t['raw'] for t in rb)
                la, ca, ta_ = split_ws(raw_a)
                _, cb, _ = split_ws(raw_b)
                out.append(la + fixed_tok(ca, cb) + ta_)
                continue
            # keep leading/trailing whitespace of the source outside the field (incl. <br> at the edges)
            key = new_key('t')
            label = role(stack)
            snippet = re.sub(r'\*+', '', core_a).replace('\n', ' ')
            snippet = snippet if len(snippet) <= 42 else snippet[:40].rstrip() + '…'
            f = {'k': key, 'label': f'{label} · {snippet}', 'type': 'textarea' if (len(core_a) > 70 or '\n' in core_a) else 'text'}
            if core_a == core_b:
                f['shared'] = True
                f['value'] = core_a
            else:
                f['el'], f['en'] = core_a, core_b
            fields.append(f)
            raw_lead = re.match(r'^\s*', ''.join(t['raw'] for t in ra)).group(0)
            raw_trail = re.search(r'\s*$', ''.join(t['raw'] for t in ra)).group(0)
            out.append(raw_lead + '{{f:' + key + '}}' + raw_trail)
            continue

        # both tags
        if a['name'] != b['name'] or a['close'] != b['close']:
            raise SystemExit(f'{page}#{idx}: tag mismatch {a["raw"]} / {b["raw"]}')

        # photographs: <picture>…</picture> or a lone <img>
        if not a['close'] and (a['name'] == 'picture' or a['name'] == 'img'):
            def grab(T, k):
                if T[k]['name'] == 'img':
                    return k + 1, [T[k]]
                s = k
                while not (T[k]['t'] == 'tag' and T[k]['name'] == 'picture' and T[k]['close']):
                    k += 1
                return k + 1, T[s:k + 1]
            i, pa = grab(E, i)
            j, pb = grab(N, j)
            img_a = next(t for t in pa if t['t'] == 'tag' and t['name'] == 'img')
            img_b = next(t for t in pb if t['t'] == 'tag' and t['name'] == 'img')
            attrs_a, attrs_b = dict(img_a['attrs']), dict(img_b['attrs'])
            key = new_key('i')
            src = norm_href(attrs_a['src'])
            source = next((t for t in pa if t['t'] == 'tag' and t['name'] == 'source'), None)
            sizes = dict(source['attrs']).get('sizes', '') if source else ''
            markup = ''.join(t['raw'] for t in pa)
            markup = re.sub(r'(src|srcset|data-full)="([^"]*)"', lambda m: f'{m.group(1)}="{asset_value(m.group(2))}"', markup)
            markup = markup.replace(f'alt="{attrs_a.get("alt", "")}"', 'alt="{{alt}}"', 1)
            img_tag = re.sub(r'(src|srcset|data-full)="([^"]*)"', lambda m: f'{m.group(1)}="{asset_value(m.group(2))}"', img_a['raw'])
            img_tag = img_tag.replace(f'alt="{attrs_a.get("alt", "")}"', 'alt="{{alt}}"', 1)
            alt_el = html.unescape(attrs_a.get('alt', ''))
            alt_en = html.unescape(attrs_b.get('alt', ''))
            fields.append({
                'k': key, 'type': 'image', 'label': 'Φωτογραφία · ' + os.path.basename(src),
                'src': src.replace('assets/', '', 1), 'alt_el': alt_el, 'alt_en': alt_en,
                'markup': markup, 'img': img_tag, 'sizes': sizes,
                'width': int(attrs_a.get('width', 0) or 0), 'height': int(attrs_a.get('height', 0) or 0),
            })
            out.append('{{img:' + key + '}}')
            continue

        # any other tag: rebuild from the Greek one, translating the attributes that differ
        raw = a['raw']
        if not a['close']:
            da, db = dict(a['attrs']), dict(b['attrs'])
            for name, va in a['attrs']:
                vb = db.get(name, '')
                if name == 'href':
                    ta_, tb_ = href_token(va), href_token(vb)
                    if ta_ != tb_:
                        raise SystemExit(f'{page}#{idx}: href {va} / {vb}')
                    raw = raw.replace(f'href="{va}"', f'href="{ta_}"', 1)
                elif name in ('src', 'srcset', 'data-full', 'imagesrcset'):
                    raw = raw.replace(f'{name}="{va}"', f'{name}="{asset_value(va)}"', 1)
                elif va != vb:
                    if name not in TRANSLATABLE_ATTRS and not name.startswith('aria-') and not name.startswith('data-'):
                        raise SystemExit(f'{page}#{idx}: attribute {name}: {va} / {vb}')
                    raw = raw.replace(f'{name}="{va}"', f'{name}="{fixed_tok(va, vb)}"', 1)
            if a['name'] == 'form' and da.get('id') == 'contact-form':
                raw = raw[:-1] + ' action="{{form:action}}">{{form:hidden}}'
        out.append(raw)
        if a['name'] == 'div' and not a['close'] and 'cf__fields' in dict(a['attrs']).get('class', '').split():
            out.append('{{form:status}}')  # first item of the fields column (the form is a two-row subgrid)
        if not a['void']:
            if a['close']:
                while stack and stack[-1]['name'] != a['name']:
                    stack.pop()
                if stack:
                    stack.pop()
            else:
                d = dict(a['attrs'])
                stack.append({'name': a['name'], 'class': d.get('class', ''), 'aria_hidden': d.get('aria-hidden') == 'true'})
        i += 1
        j += 1

    template = ''.join(out)
    template = '\n'.join(line.rstrip() for line in template.strip('\n').split('\n'))
    sid = f'{page}-{idx + 1}'
    return {
        'id': sid,
        'title': f'{PAGE_TITLES[page]} · {idx + 1:02d} {title}',
        'template': template,
        'fields': fields,
        'fixed': fixed,
    }


def sections_of(html_text):
    main = re.search(r'<main id="main">(.*?)</main>', html_text, re.S).group(1)
    main = re.sub(r'<!--.*?-->', '', main, flags=re.S)
    # top-level <section> elements (the privacy page nests sections inside its one section)
    out, depth, start = [], 0, None
    for m in re.finditer(r'<(/?)section\b[^>]*>', main):
        if not m.group(1):
            if depth == 0:
                start = m.start()
            depth += 1
        else:
            depth -= 1
            if depth == 0:
                out.append(main[start:m.end()])
    return out


def preload(html_text):
    m = re.search(r'<link rel="preload" as="image"[^>]*>', html_text)
    if not m:
        return None
    link = m.group(0)
    for_path = re.search(r'data-for="([^"]*)"', link)
    link = re.sub(r'\s*data-for="[^"]*"', '', link)
    link = re.sub(r'imagesrcset="([^"]*)"', lambda mm: f'imagesrcset="{asset_value(mm.group(1))}"', link)
    return link, (for_path.group(1) if for_path else None)


os.makedirs(OUT, exist_ok=True)
summary = []
for page, (file, titles) in PAGES.items():
    el = open(os.path.join(DEMO, file + '.html'), encoding='utf8').read()
    en = open(os.path.join(DEMO, 'en', file + '.html'), encoding='utf8').read()
    se, sn = sections_of(el), sections_of(en)
    if len(se) != len(sn) or len(se) != len(titles):
        raise SystemExit(f'{page}: {len(se)} / {len(sn)} sections, {len(titles)} titles')
    secs = [build_section(page, k, titles[k], se[k], sn[k]) for k in range(len(se))]
    pre = preload(el)
    data = {'page': page, 'sections': secs}
    if pre:
        link, for_path = pre
        target = None
        for s in secs:
            for f in s['fields']:
                if f['type'] == 'image' and for_path and 'assets/' + f['src'] == for_path:
                    target = (s['id'], f['k'])
        data['preload'] = {'html': link, 'section': target[0] if target else None, 'field': target[1] if target else None}
    json.dump(data, open(os.path.join(OUT, page + '.json'), 'w', encoding='utf8'), ensure_ascii=False, indent=1)
    summary.append(f'{page}: ' + ', '.join(f"{s['id']}({len([f for f in s['fields'] if f['type'] != 'image'])}t/{len([f for f in s['fields'] if f['type'] == 'image'])}i/{len(s['fixed'])}x)" for s in secs))
print('\n'.join(summary))

# Photographs used by the sections (and their WebP variants) → theme assets/
THEME_ASSETS = os.path.join(os.path.dirname(os.path.abspath(OUT)), 'assets')
paths = set()
for page in PAGES:
    raw = open(os.path.join(OUT, page + '.json'), encoding='utf8').read()
    paths |= set(re.findall(r'\{\{A\}\}([^\s",\\]+)', raw))
copied = 0
import shutil
# Photographs edited for the WordPress site only (the demo keeps its own file): never overwritten.
THEME_ONLY = {'photos/about/founder-portrait-oil.jpg'}
for p in sorted(paths):
    if p in THEME_ONLY:
        continue
    src = os.path.join(DEMO, 'assets', p)
    if not os.path.exists(src):
        raise SystemExit('missing asset ' + src)
    files = [src]
    base, ext = os.path.splitext(src)
    if ext.lower() in ('.jpg', '.jpeg', '.png'):
        d = os.path.dirname(src)
        files += [os.path.join(d, f) for f in os.listdir(d) if re.match(re.escape(os.path.basename(base)) + r'-\d+\.webp$', f)]
    for f in files:
        dst = os.path.join(THEME_ASSETS, os.path.relpath(f, os.path.join(DEMO, 'assets')))
        os.makedirs(os.path.dirname(dst), exist_ok=True)
        shutil.copy2(f, dst)
        copied += 1
print('section assets', len(paths), 'files', copied)
