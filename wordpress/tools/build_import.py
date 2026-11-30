#!/usr/bin/env python3
"""Demo catalogue (data/*.json + the English texts of js/i18n.js) -> theme/import/instruments.json.

One record per instrument with Greek and English fields, already in the shape of the WordPress fields.
Photographs and PDFs are referenced by their path in the demo; the importer downloads them from the demo site.
Fails on any Greek text without an English version (so nothing Greek reaches an English page).
"""
import json
import os
import re
import sys

DEMO, THEME, ENMAP = sys.argv[1], sys.argv[2], sys.argv[3]
EN = json.load(open(ENMAP, encoding='utf8'))
GREEK = re.compile('[Ͱ-Ͽἀ-῿]')

COLLECTIONS = {
    'new-pianos': ('new', {'card': '', 'page': 'contain', 'gallery': 'cover'}),
    'used-pianos': ('used', {'card': 'cover', 'page': 'photo', 'gallery': 'cover'}),
    'electric-pianos': ('electric', {'card': '', 'page': 'contain', 'gallery': 'contain'}),
    'guitars': ('guitar', {'card': 'contain', 'page': 'contain', 'gallery': 'contain'}),
}
problems = []


def en(s, where):
    if s in EN:
        return EN[s]
    if not GREEK.search(s):
        return s
    problems.append(f'{where}: {s[:60]}')
    return ''


def photo(im, where, name):
    alt = im.get('alt') or name
    return {'path': im['src'], 'alt': alt, 'alt_en': en(alt, where + ' alt')}


out = []
for file, (key, defaults) in COLLECTIONS.items():
    data = json.load(open(os.path.join(DEMO, 'data', file + '.json'), encoding='utf8'))
    for it in sorted(data, key=lambda r: r['order']):
        w = it['id']
        name = it.get('name') or f"{it['manufacturer']} {it.get('model') or ''}".strip()
        summary = it.get('summary') or it.get('description') or []
        lead = it.get('lead') or []
        body = it.get('body') or []
        first = it['images'][0]
        rec = {
            'legacy_id': w,
            'collection': key,
            'slug': it['slug'],
            'name': name,
            'manufacturer': it['manufacturer'],
            'manufacturer_slug': it['manufacturerSlug'],
            'model': it.get('model') or '',
            'type': it.get('type') or '',
            'availability': it.get('availability') or '',
            'ref': it.get('ref') or '',
            'order': it['order'],
            'summary': '\n'.join(summary),
            'summary_en': '\n'.join(en(p, w + ' summary') for p in summary),
            'lead': '\n'.join(lead),
            'lead_en': '\n'.join(en(p, w + ' lead') for p in lead),
            'body': '\n'.join(body),
            'body_en': '\n'.join(en(p, w + ' body') for p in body),
            'photo': photo(first, w, name),
            'photo_large': photo(first['large'], w + ' large', name) if first.get('large') else None,
            'details': [photo(im, w + ' detail', name) for im in it['images'][1:] if im.get('role') == 'detail'],
            'gallery': [photo(im, w + ' gallery', name) for im in (it.get('gallery') or [])]
                       + [photo(im, w + ' gallery', name) for im in it['images'][1:] if im.get('role') == 'gallery'],
            'card_fit': '',
            'page_fit': '',
            'gallery_fit': '',
            'position': first.get('position') if first.get('position') not in (None, '50% 50%') else '',
            'backdrop': first.get('backdrop') or '',
            'specs': [],
            'pdf': None,
        }
        # photograph treatment: only what differs from the collection default
        card = first.get('fit') or ''
        if card == 'contain' and defaults['card'] != 'contain':
            rec['card_fit'] = 'contain'
        elif card and card != defaults['card'] and not (card == 'cover' and defaults['card'] == ''):
            rec['card_fit'] = card
        page = (first.get('large') or {}).get('fit') or first.get('pageFit') or first.get('fit') or 'contain'
        if page != defaults['page']:
            rec['page_fit'] = page
        gfits = {g.get('fit') or 'cover' for g in (it.get('gallery') or [])}
        if gfits and gfits != {defaults['gallery']}:
            if len(gfits) > 1:
                problems.append(f'{w}: mixed gallery fits {gfits}')
            rec['gallery_fit'] = gfits.pop()
        for im in it['images'][1:]:
            if im.get('backdrop') and im['backdrop'] != rec['backdrop']:
                problems.append(f'{w}: second backdrop {im["backdrop"]}')
        for s in it.get('specs') or []:
            label, value = s['label'], s['value']
            ven = en(value, w + ' spec value')
            rec['specs'].append({
                'label': label,
                'value': value,
                'value_en': ven if ven != value else '',
                'show': bool(s.get('show')),
            })
            if label not in EN:
                problems.append(f'{w}: label {label}')
        if it.get('pdf'):
            p = it['pdf']
            rec['pdf'] = {
                'path': p['src'],
                'label': p['label'],
                'label_en': en(p['label'], w + ' pdf'),
                'language': p['language'],
                'language_en': en(p['language'], w + ' pdf lang'),
            }
        out.append(rec)

if problems:
    print('\n'.join(problems))
    raise SystemExit(f'{len(problems)} problems')

os.makedirs(os.path.join(THEME, 'import'), exist_ok=True)
with open(os.path.join(THEME, 'import', 'instruments.json'), 'w', encoding='utf8') as f:
    json.dump({'base': 'https://nikotian.netlify.app/', 'instruments': out}, f, ensure_ascii=False, indent=1)
files = sum(1 + bool(r['photo_large']) + len(r['details']) + len(r['gallery']) + bool(r['pdf']) for r in out)
print(len(out), 'instruments,', files, 'files')
