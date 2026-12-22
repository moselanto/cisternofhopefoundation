#!/usr/bin/env python3
"""Build the Elementor section widgets for the Cistern of Hope child theme.

Splits every page template in cohf-child/page-templates/ into its top-level
sections (one file per section in cohf-child/elementor/sections/<page>/),
extracts every visitor-facing string and photo key each section prints, and
writes cohf-child/inc/elementor/registry.php and widget-classes.php.

The page templates themselves are not changed: they remain the classic
layout, used whenever a page has not been switched to Elementor.

Run from the repository root:  python3 scripts/build-elementor-widgets.py
"""
import hashlib, json, os, re, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
THEME = os.path.join(ROOT, 'cohf-child')
TPL_DIR = os.path.join(THEME, 'page-templates')
OUT_DIR = os.path.join(THEME, 'elementor', 'sections')
PARTS = os.path.join(THEME, 'template-parts')

STR_RE = re.compile(r"(?:esc_html__|esc_html_e|esc_attr__|esc_attr_e|__|_e)\(\s*'((?:[^'\\]|\\.)*)'\s*,\s*'cohf-child'\s*\)")
PART_RE = re.compile(r"get_template_part\(\s*'template-parts/([a-z0-9-]+)'")
LIT_RE = re.compile(r"'([a-z0-9][a-z0-9-]{2,60})'")
SC_RE = re.compile(r"do_shortcode\(\s*'\[([a-z_]+)")

PAGE_TITLES = {
    'home': 'Home', 'about': 'About', 'accountability': 'Accountability', 'approach': 'Our Approach',
    'contact': 'Contact', 'delivery': 'Delivery', 'donation-policy': 'Donation Policy', 'gallery': 'Gallery',
    'get-involved': 'Get Involved', 'impact': 'Impact', 'leadership': 'Leadership', 'partners': 'Partners',
    'privacy': 'Privacy Policy', 'programmes': 'Programmes', 'resources': 'Resources', 'returns': 'Refunds & Returns',
    'strategy': 'Strategic Journey', 'support': 'Support Our Work', 'terms': 'Terms of Use',
}


BLOCKS = [
    ('site-header', 'Site header (logo, menu, Support button)', False),
    ('site-footer', 'Site footer', False),
    ('hero', 'Hero photo slider', False),
    ('cta', 'Call to action band', False),
    ('enquiry-form', 'Enquiry form', True),
    ('giving-form', 'Donation form (Paystack)', True),
    ('numbers', 'Impact figures', True),
    ('purpose', 'Vision, mission and motto', True),
    ('approach', 'Our approach: seven steps', True),
    ('theory-of-change', 'Theory of change', True),
    ('timeline', 'Strategic timeline', True),
    ('programme-glance', 'Programmes at a glance', True),
    ('partner-logos', 'Partner logos', True),
]


def php_unescape(s):
    return s.replace("\\'", "'").replace('\\\\', '\\')


def key_for(text):
    return hashlib.md5(('cohf-child|' + text).encode('utf-8')).hexdigest()[:16]


def strip_strings(code):
    code = re.sub(r"'(?:[^'\\]|\\.)*'", "''", code)
    code = re.sub(r'"(?:[^"\\]|\\.)*"', '""', code)
    code = re.sub(r'//[^\n]*|#[^\n]*', '', code)
    return code


def php_delta(code):
    c = strip_strings(code)
    d = 0
    for m in re.finditer(r"\b(elseif|if|foreach|while|for|switch)\s*\(", c):
        i, depth = m.end(), 1
        while i < len(c) and depth:
            if c[i] == '(':
                depth += 1
            elif c[i] == ')':
                depth -= 1
            i += 1
        rest = c[i:].lstrip()
        if rest.startswith(':') and m.group(1) != 'elseif':
            d += 1
    d -= len(re.findall(r"\bend(?:if|foreach|while|for|switch)\b", c))
    d += c.count('{') - c.count('}')
    return d


def tokens(body):
    pos = 0
    pat = re.compile(r"<\?php.*?\?>|<!--.*?-->|<(?:section|div|aside|nav|figure)\b|</(?:section|div|aside|nav|figure)>", re.S)
    for m in pat.finditer(body):
        if m.start() > pos:
            yield ('text', body[pos:m.start()])
        t = m.group(0)
        if t.startswith('<?php'):
            yield ('php', t)
        elif t.startswith('<!--'):
            yield ('comment', t)
        elif t.startswith('</'):
            yield ('close', t)
        else:
            yield ('open', t)
        pos = m.end()
    if pos < len(body):
        yield ('text', body[pos:])


def split_template(src):
    m = re.search(r"get_header\(\);(.*?)\?>\s*<main[^>]*>", src, re.S)
    pre = m.group(1).strip() if m else ''
    mm = re.search(r"<main[^>]*>(.*)</main>", src, re.S)
    body = mm.group(1)
    # Drop the "page body as blocks" wrapper: the Elementor layout replaces it.
    w = re.search(r"<\?php\s+if\s*\(\s*cohf_page_body_is_blocks\(\)\s*\)\s*:\s*cohf_the_page_body\(\);\s*else\s*:\s*\?>", body)
    if w:
        body = body[:w.start()] + body[w.end():]
        last = body.rfind('<?php endif; ?>')
        body = body[:last] + body[last + len('<?php endif; ?>'):]
    chunks, cur, depth, label = [], '', 0, None
    pending_label = None
    for kind, t in tokens(body):
        if depth == 0 and not cur.strip():
            if kind == 'text' and not t.strip():
                continue
            if kind == 'comment':
                pending_label = t[4:-3].strip()
                continue
        cur += t
        if kind == 'open':
            depth += 1
        elif kind == 'close':
            depth -= 1
        elif kind == 'php':
            depth += php_delta(t[5:-2])
        if depth == 0 and cur.strip() and kind in ('close', 'php'):
            chunks.append((pending_label, cur))
            cur, pending_label = '', None
    if cur.strip():
        chunks.append((pending_label, cur))
    merged, carry = [], ''
    for lab, c in chunks:
        stripped = c.strip()
        php_only = stripped.startswith('<?php') and stripped.endswith('?>') and stripped.count('<?php') == 1
        if php_only and re.search(r"\$\w+\s*=[^=]", c) and 'get_template_part' not in c and 'echo' not in c:
            carry += c + '\n'
            continue
        merged.append((lab, carry + c))
        carry = ''
    if carry:
        merged.append((None, carry))
    chunks = merged
    out = []
    for lab, c in chunks:
        if 'the_content()' in c and 'get_the_content' in c:
            continue  # the page's own content: Elementor itself replaces it
        out.append((lab, c))
    return pre, out


def collect(code, seen=None):
    seen = seen if seen is not None else set()
    strings = [php_unescape(s) for s in STR_RE.findall(code)]
    for part in PART_RE.findall(code):
        if part in seen:
            continue
        seen.add(part)
        f = os.path.join(PARTS, part + '.php')
        if os.path.exists(f):
            strings += collect(open(f, encoding='utf-8').read(), seen)
    return strings


def image_keys(code, library):
    keys = []
    for part in PART_RE.findall(code):
        f = os.path.join(PARTS, part + '.php')
        if os.path.exists(f):
            code += open(f, encoding='utf-8').read()
    for k in LIT_RE.findall(code):
        if k in library and k not in keys:
            keys.append(k)
    return keys


def slugify(s):
    s = re.sub(r'[^a-z0-9]+', '-', s.lower()).strip('-')
    return s[:40] or 'section'


def label_for(lab, code, idx):
    if lab:
        return lab
    part = PART_RE.search(code)
    if part and code.strip().startswith('<?php'):
        return {'page-hero': 'Page banner', 'hero': 'Hero slider', 'cta': 'Call to action band'}.get(part.group(1), part.group(1).replace('-', ' ').capitalize())
    h = re.search(r"<h2[^>]*>\s*<\?php\s+esc_html_e\(\s*'((?:[^'\\]|\\.)*)'", code)
    if h:
        t = php_unescape(h.group(1))
        return t if len(t) <= 48 else t[:45].rsplit(' ', 1)[0] + '...'
    k = re.search(r"esc_html_e\(\s*'((?:[^'\\]|\\.)*)'", code)
    if k:
        t = php_unescape(k.group(1))
        return t if len(t) <= 48 else t[:45].rsplit(' ', 1)[0] + '...'
    return 'Section %d' % idx


def php_str(s):
    return "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"


def main():
    media = open(os.path.join(THEME, 'inc', 'media.php'), encoding='utf-8').read()
    library = set(re.findall(r"^\s*'([a-z0-9-]+)'\s*=>\s*array\(", media, re.M))
    registry = []
    layouts = {}
    for fn in sorted(os.listdir(TPL_DIR)):
        if not fn.endswith('.php'):
            continue
        page = fn[len('page-'):-4]
        src = open(os.path.join(TPL_DIR, fn), encoding='utf-8').read()
        pre, chunks = split_template(src)
        pdir = os.path.join(OUT_DIR, page)
        os.makedirs(pdir, exist_ok=True)
        for old in os.listdir(pdir):
            os.remove(os.path.join(pdir, old))
        with open(os.path.join(pdir, '_vars.php'), 'w', encoding='utf-8') as f:
            f.write("<?php\n/**\n * Shared variables for the %s sections (copied from page-templates/%s).\n * Generated by scripts/build-elementor-widgets.py - do not edit by hand.\n *\n * @package COHF_Child\n */\ndefined( 'ABSPATH' ) || exit;\n%s\n" % (PAGE_TITLES.get(page, page), fn, pre))
        layouts['page-templates/' + fn] = []
        used = set()
        for i, (lab, code) in enumerate(chunks, 1):
            label = label_for(lab, code, i)
            slug = slugify(label)
            while slug in used:
                slug += '-%d' % i
            used.add(slug)
            sid = '%s-%s' % (page, slug)
            rel = '%s/%02d-%s.php' % (page, i, slug)
            with open(os.path.join(OUT_DIR, rel), 'w', encoding='utf-8') as f:
                f.write("<?php\n/**\n * %s: %s.\n * Generated from page-templates/%s by scripts/build-elementor-widgets.py.\n *\n * @package COHF_Child\n */\ndefined( 'ABSPATH' ) || exit;\n?>\n%s\n" % (PAGE_TITLES.get(page, page), label, fn, code.strip('\n')))
            seen, texts = set(), []
            for s in collect(code):
                k = key_for(s)
                if k not in seen and s.strip():
                    seen.add(k)
                    texts.append((k, s))
            registry.append({
                'id': sid, 'page': page, 'group': PAGE_TITLES.get(page, page), 'title': label,
                'file': rel, 'texts': texts, 'images': image_keys(code, library),
            })
            layouts['page-templates/' + fn].append(sid)
    # Building blocks: template parts that can be dropped onto any page.
    for part, title, wrap in BLOCKS:
        code = open(os.path.join(PARTS, part + '.php'), encoding='utf-8').read()
        seen, texts = set(), []
        for t in collect(code + "get_template_part( 'template-parts/" + part + "' )"):
            k = key_for(t)
            if k not in seen and t.strip():
                seen.add(k)
                texts.append((k, t))
        registry.append({
            'id': 'block-' + part, 'page': '', 'group': 'Building blocks', 'title': title,
            'file': '', 'part': part, 'wrap': wrap, 'texts': texts,
            'images': image_keys("get_template_part( 'template-parts/" + part + "' )", library),
        })
    # registry.php
    out = ["<?php", "/**", " * Elementor section widgets: generated by scripts/build-elementor-widgets.py.", " * Do not edit by hand; edit the page template and run the script again.", " *", " * @package COHF_Child", " */", "defined( 'ABSPATH' ) || exit;", "", "return array("]
    out.append("\t'sections' => array(")
    for w in registry:
        out.append("\t\t%s => array(" % php_str(w['id']))
        out.append("\t\t\t'page'   => %s," % php_str(w['page']))
        out.append("\t\t\t'group'  => %s," % php_str(w['group']))
        out.append("\t\t\t'title'  => %s," % php_str(w['title']))
        out.append("\t\t\t'file'   => %s," % php_str(w['file']))
        if w.get('part'):
            out.append("\t\t\t'part'   => %s," % php_str(w['part']))
            out.append("\t\t\t'wrap'   => %s," % ('true' if w['wrap'] else 'false'))
        out.append("\t\t\t'texts'  => array(")
        for k, s in w['texts']:
            out.append("\t\t\t\t%s => %s," % (php_str(k), php_str(s)))
        out.append("\t\t\t),")
        out.append("\t\t\t'images' => array( %s )," % ', '.join(php_str(x) for x in w['images']))
        out.append("\t\t),")
    out.append("\t),")
    out.append("\t'layouts' => array(")
    for tpl, ids in layouts.items():
        out.append("\t\t%s => array( %s )," % (php_str(tpl), ', '.join(php_str(x) for x in ids)))
    out.append("\t),")
    out.append(");")
    open(os.path.join(THEME, 'inc', 'elementor', 'registry.php'), 'w', encoding='utf-8').write('\n'.join(out) + '\n')
    # widget-classes.php
    cl = ["<?php", "/**", " * One small class per Elementor section widget (Elementor needs a class per", " * widget type). Generated by scripts/build-elementor-widgets.py.", " *", " * @package COHF_Child", " */", "defined( 'ABSPATH' ) || exit;", ""]
    for w in registry:
        cname = 'COHF_EW_' + re.sub(r'[^A-Za-z0-9]', '_', w['id'])
        cl.append("class %s extends COHF_Elementor_Section_Widget { const SECTION = %s; }" % (cname, php_str(w['id'])))
    open(os.path.join(THEME, 'inc', 'elementor', 'widget-classes.php'), 'w', encoding='utf-8').write('\n'.join(cl) + '\n')
    n = sum(len(w['texts']) for w in registry)
    print('%d section widgets, %d editable texts, %d photo slots, %d page layouts' % (len(registry), n, sum(len(w['images']) for w in registry), len(layouts)))


if __name__ == '__main__':
    main()
