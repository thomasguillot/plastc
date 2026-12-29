"""Block markup for build-patterns.py.

Every function returns one block, and they nest: a group takes a list of blocks.
The attributes in a block's comment and its saved HTML come from the same
options, so they cannot drift apart.
"""
import json


def php_string(text):
    return "'%s'" % text.replace("\\", "\\\\").replace("'", "\\'")


def translated(text):
    return "<?php esc_html_e( %s, 'plastc' ); ?>" % php_string(text)


def translated_html(text):
    """A translatable string that holds inline HTML (strong, em)."""
    return "<?php echo wp_kses_post( __( %s, 'plastc' ) ); ?>" % php_string(text)


def translated_attribute(text):
    """A translated string as the whole value of a block attribute, quotes included."""
    return "<?php echo serialize_block_attributes( __( %s, 'plastc' ) ); ?>" % php_string(text)


def opening(name, attributes):
    return "<!-- wp:%s%s -->" % (name, " " + json.dumps(attributes, separators=(",", ":"), ensure_ascii=False) if attributes else "")


def self_closing(name, attributes):
    return "<!-- wp:%s %s /-->" % (name, json.dumps(attributes, separators=(",", ":"), ensure_ascii=False))


def class_names(*names):
    return " ".join(name for name in names if name)


def css_value(value):
    """The value for a style attribute: a preset is written differently there."""
    return "var(--wp--" + value[4:].replace("|", "--") + ")" if value.startswith("var:preset|") else value


def spacing_style(attributes, padding=None, margin=None, gap=None):
    """Adds the spaces to the attributes, and returns the inline style. Padding and margin have a value for each side."""
    spaces, css = {}, []
    if margin:
        spaces["margin"] = margin
        css += ["margin-%s:%s" % (side, css_value(value)) for side, value in margin.items()]
    if padding:
        spaces["padding"] = padding
        css += ["padding-%s:%s" % (side, css_value(value)) for side, value in padding.items()]
    if gap is not None:
        spaces["blockGap"] = gap
    if spaces:
        attributes.setdefault("style", {})["spacing"] = spaces
    return ";".join(css)


def style_attribute(css):
    return ' style="%s"' % css if css else ""


def paragraph(text, class_name="", color=None, size=None, center=False, raw=False):
    attributes, classes = {}, []
    if class_name:
        attributes["className"] = class_name
    if center:
        attributes["style"] = {"typography": {"textAlign": "center"}}
        classes.append("has-text-align-center")
    classes.append(class_name)
    if color:
        attributes["textColor"] = color
        classes += ["has-%s-color" % color, "has-text-color"]
    if size:
        attributes["fontSize"] = size
        classes.append("has-%s-font-size" % size)
    classes = class_names(*classes)
    return "%s\n<p%s>%s</p>\n<!-- /wp:paragraph -->" % (opening("paragraph", attributes), ' class="%s"' % classes if classes else "", text if raw else translated(text))


def heading(level, text, class_name="", size=None, margin=None):
    attributes, classes = {}, ["wp-block-heading", class_name]
    if level != 2:
        attributes["level"] = level
    if class_name:
        attributes["className"] = class_name
    css = spacing_style(attributes, margin=margin)
    if size:
        attributes["fontSize"] = size
        classes.append("has-%s-font-size" % size)
    return "%s\n<h%d class=\"%s\"%s>%s</h%d>\n<!-- /wp:heading -->" % (opening("heading", attributes), level, class_names(*classes), style_attribute(css), translated(text), level)


def group(blocks, class_name="", layout=None, align=None, padding=None, margin=None, gap=None):
    attributes = {}
    if align:
        attributes["align"] = align
    if class_name:
        attributes["className"] = class_name
    css = spacing_style(attributes, padding=padding, margin=margin, gap=gap)
    attributes["layout"] = layout or {"type": "default"}
    classes = class_names("wp-block-group", "align" + align if align else "", class_name)
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:group -->" % (opening("group", attributes), classes, style_attribute(css), "\n\n".join(blocks))


FLEX = {"type": "flex", "flexWrap": "wrap"}
BETWEEN = {"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}


def column(blocks, class_name="", width=None, vertical_align=None):
    attributes = {}
    if vertical_align:
        attributes["verticalAlignment"] = vertical_align
    if width:
        attributes["width"] = width
    if class_name:
        attributes["className"] = class_name
    classes = class_names("wp-block-column", "is-vertically-aligned-" + vertical_align if vertical_align else "", class_name)
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:column -->" % (opening("column", attributes), classes, style_attribute("flex-basis:" + width if width else ""), "\n\n".join(blocks))


def columns(blocks, class_name="", vertical_align=None, gap=None, stacked=True, margin=None):
    attributes = {}
    if vertical_align:
        attributes["verticalAlignment"] = vertical_align
    if not stacked:
        attributes["isStackedOnMobile"] = False
    if class_name:
        attributes["className"] = class_name
    css = spacing_style(attributes, margin=margin, gap={"top": gap, "left": gap} if gap else None)
    classes = class_names("wp-block-columns", "are-vertically-aligned-" + vertical_align if vertical_align else "", "" if stacked else "is-not-stacked-on-mobile", class_name)
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:columns -->" % (opening("columns", attributes), classes, style_attribute(css), "\n\n".join(blocks))


def button(text, class_name="", full=False, href="#"):
    attributes = {}
    if full:
        attributes["style"] = {"dimensions": {"width": "100%"}}
    if class_name:
        attributes["className"] = class_name
    return '%s\n<div class="%s"><a class="wp-block-button__link wp-element-button" href="%s">%s</a></div>\n<!-- /wp:button -->' % (
        opening("button", attributes), class_names("wp-block-button", class_name), href, translated(text))


def buttons(items, class_name="", margin=None):
    attributes = {"className": class_name} if class_name else {}
    css = spacing_style(attributes, margin=margin)
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:buttons -->" % (opening("buttons", attributes), class_names("wp-block-buttons", class_name), style_attribute(css), "\n\n".join(items))


def bullet_list(items, class_name="", raw=False):
    attributes = {"className": class_name} if class_name else {}
    blocks = "\n\n".join("<!-- wp:list-item -->\n<li>%s</li>\n<!-- /wp:list-item -->" % (translated_html(item) if raw else translated(item)) for item in items)
    return "%s\n<ul class=\"%s\">%s</ul>\n<!-- /wp:list -->" % (opening("list", attributes), class_names("wp-block-list", class_name), blocks)


def table(head, rows, class_name="", foot=None):
    def cells(tag, texts):
        return "<tr>%s</tr>" % "".join("<%s>%s</%s>" % (tag, translated(text) if text else "", tag) for text in texts)

    attributes = {"className": class_name} if class_name else {}
    head_html = "<thead>%s</thead>" % cells("th", head)
    body_html = "<tbody>%s</tbody>" % "".join(cells("td", row) for row in rows)
    foot_html = "<tfoot>%s</tfoot>" % cells("td", foot) if foot else ""
    return "%s\n<figure class=\"%s\"><table class=\"has-fixed-layout\">%s%s%s</table></figure>\n<!-- /wp:table -->" % (
        opening("table", attributes), class_names("wp-block-table", class_name), head_html, body_html, foot_html)


def quote(text, cite, class_name=""):
    attributes = {"className": class_name} if class_name else {}
    return "%s\n<blockquote class=\"%s\">%s<cite>%s</cite></blockquote>\n<!-- /wp:quote -->" % (opening("quote", attributes), class_names("wp-block-quote", class_name), paragraph(text), translated(cite))


def details(summary, text):
    return "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>%s</summary>%s</details>\n<!-- /wp:details -->" % (translated(summary), paragraph(text))


def separator():
    return "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->"


def code(text):
    return "<!-- wp:code -->\n<pre class=\"wp-block-code\"><code>%s</code></pre>\n<!-- /wp:code -->" % text


def search(label, placeholder, position=None):
    values = {"label": label, "placeholder": placeholder, "buttonText": "Search"}
    attributes = ['"%s":%s' % (name, translated_attribute(text)) for name, text in values.items()]
    if position:
        attributes.append('"buttonPosition":"%s"' % position)
    return "<!-- wp:search {%s} /-->" % ",".join(attributes)


def lcd_cell(label, value, size=None):
    return [paragraph(label, "is-style-engraved"), paragraph(value, size=size)]


def section(blocks, class_name="", padding="var:preset|spacing|60", gap=None):
    return group(blocks, class_name, align="wide", padding={"top": padding, "bottom": padding}, gap=gap)
