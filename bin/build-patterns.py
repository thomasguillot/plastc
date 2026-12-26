"""Writes the inserter patterns of the Plastc theme (patterns/*.php, the ones
that are not hidden-* template wrappers, header or footer).

Block markup is assembled from small helpers so that the comment attributes
and the saved HTML cannot drift apart. Copy is original to the theme.
Run from the theme folder: python3 bin/build-patterns.py
(or pass another output folder as the first argument).
"""
import json, os, sys

out = os.path.join(sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "patterns")


def T(s):
    return "<?php esc_html_e( '%s', 'plastc' ); ?>" % s.replace("\\", "\\\\").replace("'", "\\'")


def R(s):
    """A translatable string that holds inline HTML (strong, em)."""
    return "<?php echo wp_kses_post( __( '%s', 'plastc' ) ); ?>" % s.replace("\\", "\\\\").replace("'", "\\'")


def A(s):
    return "<?php esc_attr_e( '%s', 'plastc' ); ?>" % s.replace("'", "\\'")


def com(name, attrs):
    return "<!-- wp:%s%s -->" % (name, " " + json.dumps(attrs, separators=(",", ":"), ensure_ascii=False) if attrs else "")


def cls(*parts):
    return " ".join(x for x in parts if x)


def preset(v):
    if v.startswith("var:preset|"):
        return "var(--wp--" + v[4:].replace("|", "--") + ")"
    return v


def spacing(attrs, pad=None, margin=None, gap=None):
    """pad / margin: dict of side -> value. Returns the inline style string."""
    sp, css = {}, []
    if margin:
        sp["margin"] = margin
        css += ["margin-%s:%s" % (k, preset(v)) for k, v in margin.items()]
    if pad:
        sp["padding"] = pad
        css += ["padding-%s:%s" % (k, preset(v)) for k, v in pad.items()]
    if gap is not None:
        sp["blockGap"] = gap
    if sp:
        attrs.setdefault("style", {})["spacing"] = sp
    return ";".join(css)


def st(css):
    return ' style="%s"' % css if css else ""


def p(text, c="", color=None, size=None, center=False, raw=False, margin=None):
    a, k = {}, []
    if c:
        a["className"] = c
    css = spacing(a, margin=margin)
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
    k = cls(*k)
    return "%s\n<p%s%s>%s</p>\n<!-- /wp:paragraph -->" % (com("paragraph", a), ' class="%s"' % k if k else "", st(css), text if raw else T(text))


def h(level, text, c="", size=None, center=False, margin=None):
    a, k = {}, ["wp-block-heading"]
    if level != 2:
        a["level"] = level
    if c:
        a["className"] = c
    css = spacing(a, margin=margin)
    if center:
        a.setdefault("style", {})["typography"] = {"textAlign": "center"}
        k.append("has-text-align-center")
    k.append(c)
    if size:
        a["fontSize"] = size
        k.append("has-%s-font-size" % size)
    return "%s\n<h%d class=\"%s\"%s>%s</h%d>\n<!-- /wp:heading -->" % (com("heading", a), level, cls(*k), st(css), T(text), level)


def group(inner, c="", layout=None, align=None, pad=None, margin=None, gap=None):
    a = {}
    if align:
        a["align"] = align
    if c:
        a["className"] = c
    css = spacing(a, pad=pad, margin=margin, gap=gap)
    a["layout"] = layout or {"type": "default"}
    k = cls("wp-block-group", "align" + align if align else "", c)
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:group -->" % (com("group", a), k, st(css), "\n\n".join(inner))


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
    k = cls("wp-block-column", "is-vertically-aligned-" + valign if valign else "", c)
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:column -->" % (com("column", a), k, st("flex-basis:" + width if width else ""), "\n\n".join(inner))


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
    css = spacing(a, margin=margin, gap={"top": gap, "left": gap} if gap else None)
    k = cls("wp-block-columns", "align" + align if align else "", "are-vertically-aligned-" + valign if valign else "", "" if stack else "is-not-stacked-on-mobile", c)
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:columns -->" % (com("columns", a), k, st(css), "\n\n".join(cols))


def button(text, c="", full=False):
    a = {}
    if full:
        a["width"] = 100
    if c:
        a["className"] = c
    k = cls("wp-block-button", "has-custom-width wp-block-button__width-100" if full else "", c)
    return "%s\n<div class=\"%s\"><a class=\"wp-block-button__link wp-element-button\" href=\"#\">%s</a></div>\n<!-- /wp:button -->" % (com("button", a), k, T(text))


def buttons(items, c="", center=False, margin=None):
    a = {}
    if c:
        a["className"] = c
    css = spacing(a, margin=margin)
    if center:
        a["layout"] = {"type": "flex", "justifyContent": "center"}
    return "%s\n<div class=\"%s\"%s>%s</div>\n<!-- /wp:buttons -->" % (com("buttons", a), cls("wp-block-buttons", c), st(css), "\n\n".join(items))


def ul(items, c="", raw=False):
    a = {"className": c} if c else {}
    lis = "\n\n".join("<!-- wp:list-item -->\n<li>%s</li>\n<!-- /wp:list-item -->" % (R(i) if raw else T(i)) for i in items)
    return "%s\n<ul class=\"%s\">%s</ul>\n<!-- /wp:list -->" % (com("list", a), cls("wp-block-list", c), lis)


def table(head, rows, c="", foot=None):
    a = {"className": c} if c else {}
    th = "<thead><tr>%s</tr></thead>" % "".join("<th>%s</th>" % (T(x) if x else "") for x in head)
    tb = "<tbody>%s</tbody>" % "".join("<tr>%s</tr>" % "".join("<td>%s</td>" % T(x) for x in r) for r in rows)
    tf = "<tfoot><tr>%s</tr></tfoot>" % "".join("<td>%s</td>" % (T(x) if x else "") for x in foot) if foot else ""
    return "%s\n<figure class=\"%s\"><table class=\"has-fixed-layout\">%s%s%s</table></figure>\n<!-- /wp:table -->" % (com("table", a), cls("wp-block-table", c), th, tb, tf)


def quote(text, cite, c=""):
    a = {"className": c} if c else {}
    return "%s\n<blockquote class=\"%s\">%s<cite>%s</cite></blockquote>\n<!-- /wp:quote -->" % (com("quote", a), cls("wp-block-quote", c), p(text), T(cite))


def details(summary, text):
    return "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>%s</summary>%s</details>\n<!-- /wp:details -->" % (T(summary), p(text))


def sep():
    return "<!-- wp:separator -->\n<hr class=\"wp-block-separator has-alpha-channel-opacity\"/>\n<!-- /wp:separator -->"


def code(text):
    return "<!-- wp:code -->\n<pre class=\"wp-block-code\"><code>%s</code></pre>\n<!-- /wp:code -->" % text


def search(label, placeholder, position=None, show=True):
    bits = ['"label":"%s"' % A(label)]
    if not show:
        bits.append('"showLabel":false')
    bits += ['"placeholder":"%s"' % A(placeholder), '"buttonText":"%s"' % A("Search")]
    if position:
        bits.append('"buttonPosition":"%s"' % position)
    return "<!-- wp:search {%s} /-->" % ",".join(bits)


def lcd_cell(label, value, size=None):
    return [p(label, "is-style-engraved"), p(value, size=size)]


def section(inner, pad="var:preset|spacing|60", c="", gap=None):
    return group(inner, c=c, align="wide", pad={"top": pad, "bottom": pad}, gap=gap)


def write(slug, title, desc, body, keywords=""):
    head = "<?php\n/**\n * Title: %s\n * Slug: plastc/%s\n * Categories: plastc\n%s * Description: %s\n *\n * @package Plastc\n * @since Plastc 1.0.0\n */\n\n?>\n" % (
        title, slug, " * Keywords: %s\n" % keywords if keywords else "", desc)
    with open(os.path.join(out, slug + ".php"), "w") as f:
        f.write(head + body + "\n")


# --------------------------------------------------------------------- hero

write("hero-readout", "Hero with a readout panel", "A display headline, a lead and two buttons, beside a panel that holds an LCD readout and a short table.", section([
    columns([
        column([
            p("Kiln 2 is back in service", "is-style-badge-ok"),
            h(2, "Fire your work without owning a kiln.", "is-style-display", "display"),
            p("Book a shelf, drop your pieces off, and follow the firing from wherever you are. We load, fire and unload.", color="ink-2", size="lead"),
            buttons([button("Book a shelf", "is-style-signal"), button("See the schedule")], c="plastc-buttons-xl", margin={"top": "var:preset|spacing|60"}),
            p("No membership. You pay for the shelf you use.", "is-style-hint"),
        ], width="54%", valign="center"),
        column([
            group([
                group([columns([
                    column(lcd_cell("Kiln 2", "Cone 6")),
                    column(lcd_cell("Now", "1,184 °C")),
                    column(lcd_cell("Opens", "Thu 09:00")),
                ], stack=False, gap="var:preset|spacing|30")], "is-style-lcd"),
                table(["Shelf", "Maker", "State"], [
                    ["A1", "Ines Marlowe", "Glaze fired"],
                    ["A2", "Studio Fenn", "Cooling"],
                    ["B1", "Tobias Reed", "Cooling"],
                    ["B2", "Free", "Open to book"],
                ]),
            ], "is-style-panel", gap="var:preset|spacing|40", pad={"top": "16px", "right": "16px", "bottom": "8px", "left": "16px"}),
        ], valign="center"),
    ], valign="center", gap="var:preset|spacing|60"),
]), "hero, intro, readout")

# --------------------------------------------------------------- logo strip

write("logo-strip", "Logo strip", "A row of names between two seams, under an engraved line.", group([
    p("Studios that fire with us", "is-style-engraved", center=True),
    ul(["Northlight Clay", "Studio Fenn", "Halden & Rye", "Low Tide Pottery", "Maru Works", "Atelier Ostra"], "is-style-logo-strip"),
], c="plastc-seam-block", align="wide", pad={"top": "var:preset|spacing|60", "bottom": "var:preset|spacing|60"}, gap="var:preset|spacing|40"), "logos, clients")

# ------------------------------------------------------------- feature rows

def row(title, text, box):
    return group([columns([
        column([h(3, title, size="subhead"), p(text, color="ink-2", size="lead")]),
        column([group([box], "is-style-panel")]),
    ], gap="var:preset|spacing|60")], c="plastc-seam-top", pad={"top": "var:preset|spacing|60", "bottom": "var:preset|spacing|60"})

write("feature-rows", "Feature rows", "A display heading, then rows parted by seams: a claim on the left, a panel that shows it on the right.", section([
    h(2, "Three things, done properly.", "is-style-display", "headline", margin={"bottom": "var:preset|spacing|60"}),
    row("Every firing leaves a log", "Each stage is written down as it happens, so you know when your work went in and when it is cool enough to collect.",
        ul(["<strong>Unloaded</strong>, ready to collect <em>Thu, 09:10</em>", "<strong>Cooling</strong> below 200 °C <em>Wed, 22:40</em>", "<strong>Peak reached</strong> at 1,222 °C <em>Wed, 14:05</em>", "<strong>Loaded</strong> by Hana <em>Tue, 17:30</em>"], "is-style-timeline", raw=True)),
    row("A shelf comes with the work around it", "The price of a shelf covers what a firing needs. Nothing is added at the counter.",
        ul(["Kiln wash and shelf furniture", "Loading and unloading by the studio", "Cone packs on every level", "A photo of your shelf before the door closes"], "is-style-check-list")),
    row("You know what you booked", "The booking says what will happen to your pieces, in the words you would use yourself.",
        ul(["Kiln <strong>Kiln 2, front loader</strong>", "Program <strong>Cone 6, slow cool</strong>", "Shelf <strong>B2, 40 × 40 cm</strong>", "Collect from <strong>Thursday, 09:00</strong>"], "is-style-desc-list", raw=True)),
], gap="0"), "features, timeline, check list")

# -------------------------------------------------------------------- plans

def plan(name, who, price, unit, items, cta, featured=False):
    head = [h(3, name, size="lead")]
    if featured:
        head.append(p("Most booked", "is-style-badge-ok"))
    return column([
        group([group(head, layout=BETWEEN), p(who, "is-style-hint")], gap="var:preset|spacing|10"),
        group([p('%s <span class="plastc-price-unit">%s</span>' % (T(price), T(unit)), "plastc-price", size="price", raw=True)], "is-style-lcd"),
        ul(items, "is-style-check-list"),
        buttons([button(cta, "is-style-signal" if featured else "", full=True)]),
    ])

write("plans", "Plans", "Three plans as the bays of one panel, each with its price in a readout. The recommended one has a lamp and the signal button.", section([
    h(2, "Pay for the shelf you use", "is-style-display", "headline"),
    p("Every shelf is loaded, fired and unloaded for you. Take one, or keep a kiln to yourself for the day.", color="ink-2", size="lead"),
    columns([
        plan("Half shelf", "For a few test pieces.", "$11", "/ firing", ["20 × 40 cm, up to 15 cm tall", "Bisque or glaze", "Collect within a week"], "Book a half shelf"),
        plan("Shelf", "For a regular batch.", "$18", "/ firing", ["40 × 40 cm, up to 25 cm tall", "Bisque or glaze", "A photo before the door closes", "Collect within two weeks"], "Book a shelf", True),
        plan("Whole kiln", "For a studio or a class.", "$140", "/ firing", ["Six shelves, any layout", "Your own program", "Loading with you in the room", "Same-week slots"], "Book the kiln"),
    ], "is-style-bays", margin={"top": "var:preset|spacing|60"}),
    p("Prices include the firing and the electricity. Glazes are not supplied.", "is-style-hint"),
]), "pricing, plans, price")

# ------------------------------------------------------------------ compare

Y, N = "Yes", "No"
write("compare", "Compare table", "A display heading over a table that sets the choices side by side.", section([
    h(2, "Compare the shelves", "is-style-display", "headline"),
    p("What each booking includes, side by side.", color="ink-2", size="lead"),
    group([table(["Feature", "Half shelf", "Shelf", "Whole kiln"], [
        ["Footprint", "20 × 40 cm", "40 × 40 cm", "Six shelves"],
        ["Tallest piece", "15 cm", "25 cm", "60 cm"],
        ["Loading and unloading", Y, Y, Y],
        ["Photo before firing", N, Y, Y],
        ["Your own program", N, N, Y],
        ["Storage after firing", "One week", "Two weeks", "Two weeks"],
    ], "is-style-compare")], margin={"top": "var:preset|spacing|60"}),
]), "compare, table, pricing")

# ---------------------------------------------------------------- questions

write("questions", "Questions", "A heading and a lead on the left, questions that open in place on the right.", section([
    columns([
        column([h(2, "Questions", "is-style-display", "headline"), p("About clay, glazes and collecting your work. Anything else, ask at the counter.", color="ink-2", size="lead")], width="40%"),
        column([group([
            details("Which clays can you fire?", "Stoneware and porcelain to cone 6, and earthenware to cone 04. Tell us the clay body when you book, so pieces that need different firings do not share a kiln."),
            details("Can I bring my own glazes?", "Yes, if they are made for the cone you book. Wipe the feet clean; anything glazed underneath stays on the bench."),
            details("What if something cracks?", "It happens, and the firing is still charged. We keep the pieces and the log, so you can see when and where it went wrong."),
            details("How long do you keep my work?", "One or two weeks, depending on the shelf. After that it moves to the open shelf by the door."),
            details("Can I watch the kiln being loaded?", "With a whole kiln booking, yes. For single shelves we load early in the morning, before the studio opens."),
        ], gap="0")]),
    ], gap="var:preset|spacing|60"),
]), "faq, questions, accordion")

# ------------------------------------------------------------------- quotes

write("quotes", "Quotes", "Three short quotes in a row, parted by seams.", group([
    columns([
        column([quote("I stopped planning my week around a kiln I could not afford. I throw, I drop off, I collect.", "Ines Marlowe, potter", "is-style-testimonial")]),
        column([quote("The log is the part I did not know I needed. When a glaze misbehaves, I can see what the kiln did.", "Tobias Reed, Studio Fenn", "is-style-testimonial")]),
        column([quote("Our evening class fires together now. One booking, six shelves, and everyone gets a photo.", "Hana Okafor, teacher", "is-style-testimonial")]),
    ], "is-style-seams"),
], align="wide", pad={"top": "var:preset|spacing|60", "bottom": "var:preset|spacing|60"}), "testimonials, quotes")

# -------------------------------------------------------------------- stats

write("stats", "Readout panel", "A panel of key figures as LCD readouts, with the table they summarize.", section([
    group([
        group([h(2, "This month in the kiln room", size="lead"), p("All kilns running", "is-style-badge-ok")], layout=BETWEEN),
        columns([
            column(lcd_cell("Firings", "38", "readout"), "is-style-lcd"),
            column(lcd_cell("Shelves", "196", "readout"), "is-style-lcd"),
            column(lcd_cell("Peak", "1,240 °C", "readout"), "is-style-lcd"),
            column(lcd_cell("Losses", "0.8 %", "readout"), "is-style-lcd"),
        ], gap="var:preset|spacing|30"),
        table(["Kiln", "Program", "Firings", "Next free"], [
            ["Kiln 1", "Bisque, cone 04", "14", "Monday"],
            ["Kiln 2", "Glaze, cone 6", "17", "Thursday"],
            ["Kiln 3", "Glaze, cone 10", "7", "In two weeks"],
        ], foot=["All kilns", "", "38", ""]),
    ], "is-style-panel", gap="var:preset|spacing|40"),
]), "stats, readout, dashboard")

# --------------------------------------------------------------- call panel

write("call-panel", "Call to action panel", "A panel with a heading and a line on the left, and the two buttons on the right.", section([
    group([columns([
        column([h(2, "Start with one shelf.", size="subhead"), p("Bring a batch on Tuesday, collect it on Thursday.", color="ink-2", size="lead")], valign="center", width="60%"),
        column([buttons([button("Book a shelf", "is-style-signal"), button("Visit the studio")], c="plastc-buttons-end")], valign="center"),
    ], valign="center", gap="var:preset|spacing|40")], "is-style-panel"),
]), "cta, call to action")

# ------------------------------------------------------------------- notice

write("notice", "Notices", "Two alerts: something to know, and something that went wrong.", section([
    group([
        group([p("<strong>%s</strong>" % T("The studio is closed on the first Monday of each month"), raw=True), p("Shelves booked for that day are fired on the Tuesday.")], "is-style-alert"),
        group([p("<strong>%s</strong>" % T("Kiln 3 stopped during its last firing"), raw=True), p("The pieces are safe. We will fire them again this week, at no charge.")], "is-style-alert-danger"),
    ], gap="var:preset|spacing|40", layout={"type": "constrained"}),
], pad="var:preset|spacing|60"), "alert, notice, banner")

# These use WooCommerce blocks. functions.php drops every plastc/shop-* pattern
# when WooCommerce is not active.

def dyn(name, attrs):
    return "<!-- wp:%s %s /-->" % (name, json.dumps(attrs, separators=(",", ":"), ensure_ascii=False))


# The product row is written once, in the pattern the product template uses.
with open(os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "patterns", "hidden-shop-row.php")) as f:
    ROW = f.read().split("?>\n", 1)[1].strip()


def products(query_id, inner, name="product-catalog", c="", columns_=2, **query):
    q = {"perPage": 4, "pages": 1, "offset": 0, "postType": "product", "order": "asc", "orderBy": "title", "search": "", "exclude": [],
         "inherit": False, "taxQuery": {}, "isProductCollectionBlock": True, "featured": False, "woocommerceOnSale": False,
         "woocommerceStockStatus": ["instock", "onbackorder"], "woocommerceAttributes": [], "woocommerceHandPickedProducts": [], "filterable": False}
    q.update(query)
    a = {"queryId": query_id, "query": q, "tagName": "div", "displayLayout": {"type": "flex", "columns": columns_, "shrinkColumns": True},
         "dimensions": {"widthType": "fill"}, "collection": "woocommerce/product-collection/" + name, "hideControls": ["inherit"],
         "queryContextIncludes": ["collection"]}
    if c:
        a["className"] = c
    return '%s\n<div class="%s"><!-- wp:woocommerce/product-template -->\n%s\n<!-- /wp:woocommerce/product-template --></div>\n<!-- /wp:woocommerce/product-collection -->' % (
        com("woocommerce/product-collection", a), cls("wp-block-woocommerce-product-collection", c), inner)


def shop_link(text, c=""):
    return button(text, c).replace('href="#"', 'href="<?php echo esc_url( wc_get_page_permalink( \'shop\' ) ); ?>"')


def shelf(title, query_id, name, **query):
    return section([
        group([h(2, title, size="subhead"), buttons([shop_link("See everything", "is-style-quiet")])], layout=BETWEEN),
        products(query_id, ROW, name, "plastc-rack", 2, **query),
    ], gap="var:preset|spacing|50")


HERO = group([
    group([
        group([
            group([
                p("Most wanted", "is-style-badge-signal"),
                dyn("post-title", {"level": 2, "isLink": True, "className": "is-style-display", "__woocommerceNamespace": "woocommerce/product-title"}),
            ]),
            dyn("post-excerpt", {"textColor": "ink-2", "fontSize": "lead", "__woocommerceNamespace": "woocommerce/product-summary"}),
        ], "plastc-device-name"),
        dyn("woocommerce/product-image", {"showSaleBadge": False, "imageSizing": "single", "aspectRatio": "1"}),
    ], "plastc-device-face"),
    group([
        group([p("Price", "is-style-engraved"), dyn("woocommerce/product-price", {"fontSize": "readout"})], "is-style-lcd"),
        "<!-- wp:woocommerce/product-stock-indicator /-->",
        "<!-- wp:woocommerce/product-button /-->",
    ], "plastc-device-deck"),
], "is-style-panel plastc-device")

SHOP = {
    "hero": section([products(21, HERO, "best-sellers", "plastc-shop-hero", 1, perPage=1, orderBy="popularity", order="desc")]),
    "featured": shelf("Picked by the studio", 22, "featured", featured=True),
    "new": shelf("New arrivals", 23, "new-arrivals", orderBy="date", order="desc"),
    "best": shelf("Best sellers", 24, "best-sellers", orderBy="popularity", order="desc"),
    "categories": section([
        h(2, "Find it by shelf", size="subhead"),
        dyn("woocommerce/product-categories", {"hasImage": True, "isHierarchical": False, "className": "plastc-shop-categories"}),
    ], gap="var:preset|spacing|50"),
    "sale": group([group([
        group([p("Sale", "is-style-badge-signal"), p("<strong>%s</strong> %s" % (T("A few parts cost less this week."), T("When the shelf is empty, the price goes back up.")), raw=True)], layout=FLEX, gap="var:preset|spacing|40"),
        buttons([shop_link("See the sale", "is-style-signal")]),
    ], layout=BETWEEN, gap="var:preset|spacing|40")], c="plastc-seam-block", align="wide", pad={"top": "var:preset|spacing|40", "bottom": "var:preset|spacing|40"}),
    "reviews": section([
        h(2, "What people say", size="subhead"),
        '<!-- wp:woocommerce/all-reviews {"reviewsOnLoadMore":4,"reviewsOnPageLoad":4,"showLoadMore":false,"showOrderby":false,"showReviewImage":false,"className":"plastc-shop-reviews"} -->\n<div class="wp-block-woocommerce-all-reviews wc-block-all-reviews plastc-shop-reviews has-name has-date has-rating has-content has-product-name" data-image-type="reviewer" data-orderby="most-recent" data-reviews-on-page-load="4" data-reviews-on-load-more="4" data-show-load-more="false" data-show-orderby="false"></div>\n<!-- /wp:woocommerce/all-reviews -->',
    ], gap="var:preset|spacing|50"),
    "shipping": group([columns([
        column([h(3, "Shipping"), p("Orders leave the studio within two working days, in a box you can reuse. The cost shows in the cart before you pay.", color="ink-2")]),
        column([h(3, "Returns"), p("You have 30 days to change your mind. Send it back as it was and we refund the price you paid.", color="ink-2")]),
        column([h(3, "Repairs"), p("Every part can be replaced. Tell us what broke and we send the part, or fix it here.", color="ink-2")]),
    ], "is-style-seams")], align="wide", pad={"top": "var:preset|spacing|60", "bottom": "var:preset|spacing|60"}),
}

write("shop-hero", "Shop: product hero", "The best-selling product as one wide panel: the name beside its picture in a well, then a deck with the price in a readout, the stock lamp and the button.", SHOP["hero"], "product, hero, shop")
write("shop-featured", "Shop: featured products", "Four products marked as featured, as rows of a rack, under a heading and a link to the shop.", SHOP["featured"], "products, featured, shop")
write("shop-new-arrivals", "Shop: new arrivals", "The four newest products, as rows of a rack.", SHOP["new"], "products, new, shop")
write("shop-best-sellers", "Shop: best sellers", "The four products that sell most, as rows of a rack.", SHOP["best"], "products, popular, shop")
write("shop-categories", "Shop: categories", "Every product category as a key with its picture and the number of products.", SHOP["categories"], "categories, shop")
write("shop-sale-band", "Shop: sale band", "A band between two seams: a signal lamp, one line about the sale and a button.", SHOP["sale"], "sale, banner, notice, shop")
write("shop-reviews", "Shop: reviews", "The latest product reviews, in two columns parted by seams.", SHOP["reviews"], "reviews, ratings, shop")
write("shop-shipping", "Shop: shipping and returns", "Three short columns parted by seams: shipping, returns and repairs.", SHOP["shipping"], "shipping, returns, shop")
write("shop-home", "Shop: store home page", "A whole home page for a store: the hero, a sale band, new arrivals, the categories, best sellers, reviews, and shipping and returns.",
      "\n\n".join(SHOP[k] for k in ("hero", "sale", "new", "categories", "best", "reviews", "shipping")), "home, store, page, shop")

# -------------------------------------------------------------------- parts

def part(title, inner):
    return group([p(title, "is-style-engraved")] + inner, c="plastc-seam-top", pad={"top": "var:preset|spacing|60", "bottom": "var:preset|spacing|60"}, gap="var:preset|spacing|40")

write("parts", "Parts", "Every block style of the theme on one page: the pressable parts, the labels, the planes, the fields, the lists, the quotes and the tables.", section([
    h(2, "Parts", "is-style-display", "headline", margin={"bottom": "var:preset|spacing|60"}),
    part("Buttons: default, signal, go, quiet, danger", [
        buttons([button("Default"), button("Signal", "is-style-signal"), button("Go", "is-style-go"), button("Quiet", "is-style-quiet"), button("Danger", "is-style-danger")]),
        p(R("Keys are raised too: <kbd>⌘</kbd> <kbd>K</kbd> opens the search."), "is-style-hint", raw=True),
    ]),
    part("Labels: badges, tag, engraved, hint", [
        group([p("Draft", "is-style-badge"), p("Fired", "is-style-badge-ok"), p("Cooling", "is-style-badge-warn"), p("Stopped", "is-style-badge-danger"), p("New", "is-style-badge-signal"), p("Stoneware", "is-style-tag"), p("Cone 6", "is-style-tag")], layout=FLEX, gap="var:preset|spacing|30"),
        p("Engraved label", "is-style-engraved"),
        p("A hint sits under a field or a figure and explains it.", "is-style-hint"),
    ]),
    part("Headings: display, engraved", [
        h(3, "A display heading is tight and heavy.", "is-style-display", "headline"),
        h(3, "An engraved heading", "is-style-engraved"),
    ]),
    part("Planes: panel, featured panel, well, LCD", [
        columns([
            column([p("<strong>%s</strong>" % T("Panel"), raw=True), p("A plane with its own seam. It never casts a shadow.", color="ink-2", size="control")], "is-style-panel"),
            column([p("<strong>%s</strong>" % T("Panel, featured"), raw=True), p("The same plane with an ink parting line, for the one to pick.", color="ink-2", size="control")], "is-style-panel-featured"),
            column([p("<strong>%s</strong>" % T("Well"), raw=True), p("A recessed tray that holds other parts.", color="ink-2", size="control")], "is-style-well"),
            column(lcd_cell("LCD", "1,184 °C", "readout"), "is-style-lcd"),
        ], gap="var:preset|spacing|40"),
        columns([
            column([group([p("<strong>%s</strong>" % T("Alert"), raw=True), p("A plane with a lamp, for something worth noticing.")], "is-style-alert")]),
            column([group([p("<strong>%s</strong>" % T("Alert, danger"), raw=True), p("The lamp turns red when something went wrong.")], "is-style-alert-danger")]),
        ], gap="var:preset|spacing|40"),
    ]),
    part("Fields: recessed", [
        columns([
            column([search("Search, button outside", "Type a word")]),
            column([search("Search, button inside", "Type a word", "button-inside")]),
        ], gap="var:preset|spacing|40"),
        code("wp theme activate plastc"),
        p(R("Inline code such as <code>is-style-lcd</code> sits in a small recess."), raw=True),
    ]),
    part("Lists: check list, timeline, description list, logo strip", [
        columns([
            column([ul(["Raised parts are pressed", "Recessed parts hold values", "Planes meet at a seam"], "is-style-check-list")]),
            column([ul(["<strong>Unloaded</strong> <em>Thu, 09:10</em>", "<strong>Cooling</strong> <em>Wed, 22:40</em>", "<strong>Loaded</strong> <em>Tue, 17:30</em>"], "is-style-timeline", raw=True)]),
            column([ul(["Kiln <strong>Kiln 2</strong>", "Cone <strong>6</strong>", "Shelf <strong>B2</strong>"], "is-style-desc-list", raw=True)]),
        ], gap="var:preset|spacing|60"),
        ul(["Northlight Clay", "Studio Fenn", "Low Tide Pottery", "Maru Works"], "is-style-logo-strip"),
    ]),
    part("Quotes: default, testimonial", [
        columns([
            column([quote("A quote in running text keeps to the left of a seam, a little larger than the words around it.", "Default quote")]),
            column([quote("A testimonial drops the seam and lets the words carry it.", "Testimonial quote", "is-style-testimonial")]),
        ], gap="var:preset|spacing|60"),
    ]),
    part("Tables: default, stripes, compare", [
        table(["Shelf", "Maker", "State", "Collect"], [["A1", "Ines Marlowe", "Glaze fired", "Thursday"], ["A2", "Studio Fenn", "Cooling", "Friday"], ["B1", "Tobias Reed", "Cooling", "Friday"]]),
        table(["Shelf", "Maker", "State", "Collect"], [["A1", "Ines Marlowe", "Glaze fired", "Thursday"], ["A2", "Studio Fenn", "Cooling", "Friday"], ["B1", "Tobias Reed", "Cooling", "Friday"]], "is-style-stripes"),
        table(["Feature", "Half shelf", "Shelf", "Whole kiln"], [["Tallest piece", "15 cm", "25 cm", "60 cm"], ["Photo before firing", N, Y, Y]], "is-style-compare"),
    ]),
    part("Details, as an accordion", [
        group([details("Does it need a script?", "No. It is the native details element, so it opens with a click, a tap or the keyboard."), details("Does the arrow turn?", "Yes, and it stays still for readers who ask for less motion.")], gap="0"),
    ]),
    part("Separator, as a seam", [sep()]),
], gap="0"), "styles, components, kitchen sink")
print("ok")
