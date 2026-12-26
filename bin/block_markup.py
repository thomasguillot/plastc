"""Block markup for build-patterns.py.

Every function returns one block, and they nest: a group takes a list of blocks.
The attributes in a block's comment and its saved HTML come from the same
options, so they cannot drift apart.
"""
import json


def translated(s):
    return "<?php esc_html_e( '%s', 'plastc' ); ?>" % s.replace("\\", "\\\\").replace("'", "\\'")


def translated_html(s):
    """A translatable string that holds inline HTML (strong, em)."""
    return "<?php echo wp_kses_post( __( '%s', 'plastc' ) ); ?>" % s.replace("\\", "\\\\").replace("'", "\\'")


def translated_attribute(s):
    """A translated string as the whole value of a block attribute, quotes included."""
    return "<?php echo serialize_block_attributes( __( '%s', 'plastc' ) ); ?>" % s.replace("\\", "\\\\").replace("'", "\\'")


def opening(name, attrs):
    return "<!-- wp:%s%s -->" % (name, " " + json.dumps(attrs, separators=(",", ":"), ensure_ascii=False) if attrs else "")


def self_closing(name, attrs):
    return "<!-- wp:%s %s /-->" % (name, json.dumps(attrs, separators=(",", ":"), ensure_ascii=False))


def class_names(*parts):
    return " ".join(x for x in parts if x)


def css_value(v):
    if v.startswith("var:preset|"):
        return "var(--wp--" + v[4:].replace("|", "--") + ")"
    return v


def spacing_style(attrs, pad=None, margin=None, gap=None):
    """pad / margin: dict of side -> value. Returns the inline style string."""
    sp, css = {}, []
    if margin:
        sp["margin"] = margin
        css += ["margin-%s:%s" % (k, css_value(v)) for k, v in margin.items()]
    if pad:
        sp["padding"] = pad
        css += ["padding-%s:%s" % (k, css_value(v)) for k, v in pad.items()]
    if gap is not None:
        sp["blockGap"] = gap
    if sp:
        attrs.setdefault("style", {})["spacing"] = sp
    return ";".join(css)


def style_attribute(css):
    return ' style="%s"' % css if css else ""


def paragraph(text, c="", color=None, size=None, center=False, raw=False, margin=None):
    a, k = {}, []
    if c:
        a["className"] = c
    css = spacing_style(a, margin=margin)
    if center:
        a.setdefault("style", {})["typography"] = {"textAlign": "center"}
        k.append("has-text-align-center")
    k.append(c)
    if color:
        a["textColor"] = color
        k += ["has-%s-color" % color, "has-text-color"]
    if size:
        a["fontSize"] = size
        k.append("has-%s-font-size" % size)
    k = class_names(*k)
    return "%s\n<p%s%s>%s</p>\n<!-- /wp:paragraph -->" % (opening("paragraph", a), ' class="%s"' % k if k else "", style_attribute(css), text if raw else translated(text))


def heading(level, text, c="", size=None, center=False, margin=None):
    a, k = {}, ["wp-block-heading"]
    if level != 2:
        a["level"] = level
    if c:
        a["className"] = c
    css = spacing_style(a, margin=margin)
    if center:
        a.setdefault("style", {})["typography"] = {"textAlign": "center"}
        k.append("has-text-align-center")
    k.append(c)
    if size:
        a["fontSize"] = size
        k.append("has-%s-font-size" % size)
    return "%s\n<h%d class=\"%s\"%s>%s</h%d>\n<!-- /wp:heading -->" % (opening("heading", a), level, class_names(*k), style_attribute(css), translated(text), level)


def group(inner, c="", layout=None, align=None, pad=None, margin=None, gap=None):
    a = {}
    if align:
        a["align"] = align
    if c:
        a["className"] = c
    css = spacing_style(a, pad=pad, margin=margin, gap=gap)
    a["layout"] = layout or {"type": "default"}
    k = class_names("wp-block-group", "align" + align if align else "", c)
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:group -->" % (opening("group", a), k, style_attribute(css), "\n\n".join(inner))


FLEX = {"type": "flex", "flexWrap": "wrap"}
BETWEEN = {"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}


def column(inner, c="", width=None, valign=None):
    a = {}
    if valign:
        a["verticalAlignment"] = valign
    if width:
        a["width"] = width
    if c:
        a["className"] = c
    k = class_names("wp-block-column", "is-vertically-aligned-" + valign if valign else "", c)
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:column -->" % (opening("column", a), k, style_attribute("flex-basis:" + width if width else ""), "\n\n".join(inner))


def columns(cols, c="", align=None, valign=None, gap=None, stack=True, margin=None):
    a = {}
    if valign:
        a["verticalAlignment"] = valign
    if not stack:
        a["isStackedOnMobile"] = False
    if align:
        a["align"] = align
    if c:
        a["className"] = c
    css = spacing_style(a, margin=margin, gap={"top": gap, "left": gap} if gap else None)
    k = class_names("wp-block-columns", "align" + align if align else "", "are-vertically-aligned-" + valign if valign else "", "" if stack else "is-not-stacked-on-mobile", c)
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:columns -->" % (opening("columns", a), k, style_attribute(css), "\n\n".join(cols))


def button(text, c="", full=False):
    a = {}
    if full:
        a["style"] = {"dimensions": {"width": "100%"}}
    if c:
        a["className"] = c
    k = class_names("wp-block-button", c)
    return "%s\n<div class=\"%s\"><a class=\"wp-block-button__link wp-element-button\" href=\"#\">%s</a></div>\n<!-- /wp:button -->" % (opening("button", a), k, translated(text))


def buttons(items, c="", center=False, margin=None):
    a = {}
    if c:
        a["className"] = c
    css = spacing_style(a, margin=margin)
    if center:
        a["layout"] = {"type": "flex", "justifyContent": "center"}
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:buttons -->" % (opening("buttons", a), class_names("wp-block-buttons", c), style_attribute(css), "\n\n".join(items))


def bullet_list(items, c="", raw=False):
    a = {"className": c} if c else {}
    lis = "\n\n".join("<!-- wp:list-item -->\n<li>%s</li>\n<!-- /wp:list-item -->" % (translated_html(i) if raw else translated(i)) for i in items)
    return "%s\n<ul class=\"%s\">%s</ul>\n<!-- /wp:list -->" % (opening("list", a), class_names("wp-block-list", c), lis)


def table(head, rows, c="", foot=None):
    a = {"className": c} if c else {}
    th = "<thead><tr>%s</tr></thead>" % "".join("<th>%s</th>" % (translated(x) if x else "") for x in head)
    tb = "<tbody>%s</tbody>" % "".join("<tr>%s</tr>" % "".join("<td>%s</td>" % translated(x) for x in r) for r in rows)
    tf = "<tfoot><tr>%s</tr></tfoot>" % "".join("<td>%s</td>" % (translated(x) if x else "") for x in foot) if foot else ""
    return "%s\n<figure class=\"%s\"><table class=\"has-fixed-layout\">%s%s%s</table></figure>\n<!-- /wp:table -->" % (opening("table", a), class_names("wp-block-table", c), th, tb, tf)


def quote(text, cite, c=""):
    a = {"className": c} if c else {}
    return "%s\n<blockquote class=\"%s\">%s<cite>%s</cite></blockquote>\n<!-- /wp:quote -->" % (opening("quote", a), class_names("wp-block-quote", c), paragraph(text), translated(cite))


def details(summary, text):
    return "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>%s</summary>%s</details>\n<!-- /wp:details -->" % (translated(summary), paragraph(text))


def separator():
    return "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->"


def code(text):
    return "<!-- wp:code -->\n<pre class=\"wp-block-code\"><code>%s</code></pre>\n<!-- /wp:code -->" % text


def search(label, placeholder, position=None, show=True):
    bits = ['"label":%s' % translated_attribute(label)]
    if not show:
        bits.append('"showLabel":false')
    bits += ['"placeholder":%s' % translated_attribute(placeholder), '"buttonText":%s' % translated_attribute("Search")]
    if position:
        bits.append('"buttonPosition":"%s"' % position)
    return "<!-- wp:search {%s} /-->" % ",".join(bits)


def lcd_cell(label, value, size=None):
    return [paragraph(label, "is-style-engraved"), paragraph(value, size=size)]


def section(inner, pad="var:preset|spacing|60", c="", gap=None):
    return group(inner, c=c, align="wide", pad={"top": pad, "bottom": pad}, gap=gap)
