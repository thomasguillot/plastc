"""Writes the inserter patterns of the Plastc theme (patterns/*.php, the ones
that are not hidden-* template wrappers, header or footer).

Each pattern is a function, made of the blocks in block_markup.py, and is listed
in PATTERNS at the end. Copy is original to the theme.
Run from the theme folder: python3 bin/build-patterns.py
"""
import os

from block_markup import (
    BETWEEN,
    FLEX,
    bullet_list,
    button,
    buttons,
    class_names,
    code,
    column,
    columns,
    details,
    group,
    heading,
    lcd_cell,
    opening,
    paragraph,
    quote,
    search,
    section,
    self_closing,
    separator,
    table,
    translated,
    translated_html,
)

FOLDER = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "patterns")


def pattern(slug, title, description, body, keywords="", since="1.0.0"):
    """Returns the name of a pattern's file and what goes in it. Since is the first version of the theme with the pattern."""
    head = "<?php\n/**\n * Title: %s\n * Slug: plastc/%s\n * Categories: plastc\n%s * Description: %s\n *\n * @package Plastc\n * @since Plastc %s\n */\n\n?>\n" % (
        title, slug, " * Keywords: %s\n" % keywords if keywords else "", description, since)
    return slug + ".php", head + body + "\n"


def hero_readout():
    return pattern("hero-readout", "Hero with a readout panel", "A large headline, a line of text and two buttons, beside a panel with a small LCD readout and a short table. The news and the readings are made up: replace them with your own.", section([
        columns([
            column([
                paragraph("Kiln 2 is back in service", "is-style-badge-ok"),
                heading(1, "Fire your work without owning a kiln.", "is-style-display", "display"),
                paragraph("Book a shelf, drop your pieces off, and follow the firing from wherever you are. We load, fire and unload.", color="ink-2", size="lead"),
                buttons([button("Book a shelf", "is-style-signal"), button("See the schedule")], class_name="plastc-buttons-xl", margin={"top": "var:preset|spacing|60"}),
                paragraph("No membership. You pay for the shelf you use.", "is-style-hint"),
            ], width="54%", vertical_align="center"),
            column([
                group([
                    group([columns([
                        column(lcd_cell("Kiln 2", "Cone 6")),
                        column(lcd_cell("Now", "1,184 °C")),
                        column(lcd_cell("Opens", "Thu 09:00")),
                    ], stacked=False, gap="var:preset|spacing|30")], "is-style-lcd"),
                    table(["Shelf", "Maker", "State"], [
                        ["A1", "Ines Marlowe", "Glaze fired"],
                        ["A2", "Studio Ulvett", "Cooling"],
                        ["B1", "Tobias Reed", "Cooling"],
                        ["B2", "Free", "Open to book"],
                    ]),
                ], "is-style-panel", gap="var:preset|spacing|40", padding={"top": "16px", "right": "16px", "bottom": "8px", "left": "16px"}),
            ], vertical_align="center"),
        ], vertical_align="center", gap="var:preset|spacing|60"),
    ]), "hero, banner, intro, readout")


def logo_strip():
    return pattern("logo-strip", "Client names", "A row of client names between two fine lines, under a small label. The names are made up: replace them with your own.", group([
        paragraph("Studios that fire with us", "is-style-engraved", center=True),
        bullet_list(["Corvane Clay", "Studio Ulvett", "Halden & Rye", "Osterby Pots", "Aldrose Works", "Atelier Ostra"], "is-style-logo-strip"),
    ], class_name="plastc-seam-block", align="wide", padding={"top": "var:preset|spacing|60", "bottom": "var:preset|spacing|60"}, gap="var:preset|spacing|40"), "clients, customers, logos, partners, names")


def row(title, text, box):
    return group([columns([
        column([heading(3, title, size="subhead"), paragraph(text, color="ink-2", size="lead")]),
        column([group([box], "is-style-panel")]),
    ], gap="var:preset|spacing|60")], class_name="plastc-seam-top", padding={"top": "var:preset|spacing|60", "bottom": "var:preset|spacing|60"})


def feature_rows():
    return pattern("feature-rows", "Feature rows", "A large heading, then rows divided by fine lines: a claim on the left, a panel that shows it on the right. The claims are made up: replace them with your own.", section([
        heading(2, "What comes with a shelf", "is-style-display", "headline", margin={"bottom": "var:preset|spacing|60"}),
        row("Every firing leaves a log", "Each stage is written down as it happens, so you know when your work went in and when it is cool enough to collect.",
            bullet_list(["<strong>Unloaded</strong>, ready to collect <em>Thu, 09:10</em>", "<strong>Cooling</strong> below 200 °C <em>Wed, 22:40</em>", "<strong>Peak reached</strong> at 1,222 °C <em>Wed, 14:05</em>", "<strong>Loaded</strong> by Hana <em>Tue, 17:30</em>"], "is-style-timeline", raw=True)),
        row("The price covers the whole firing", "Bisque or glaze, you pay the same, and nothing is added at the counter.",
            bullet_list(["Kiln wash and shelf furniture", "Loading and unloading by the studio", "Cone packs on every level", "A photo of your shelf before the door closes"], "is-style-check-list")),
        row("You know what you booked", "The booking shows your kiln, the program and when you can collect.",
            bullet_list(["Kiln <strong>Kiln 2, front loader</strong>", "Program <strong>Cone 6, slow cool</strong>", "Shelf <strong>B2, 40 × 40 cm</strong>", "Collect from <strong>Thursday, 09:00</strong>"], "is-style-desc-list", raw=True)),
    ], gap="0"), "features, timeline, check list")


def plan(name, who, price, unit, items, cta, featured=False):
    head = [heading(3, name, size="lead")]
    if featured:
        head.append(paragraph("Most booked", "is-style-badge-ok"))
    return column([
        group([group(head, layout=BETWEEN), paragraph(who, "is-style-hint")], gap="var:preset|spacing|10"),
        group([paragraph('%s <span class="plastc-price-unit">%s</span>' % (translated(price), translated(unit)), "plastc-price", size="price", raw=True)], "is-style-lcd"),
        bullet_list(items, "is-style-check-list"),
        buttons([button(cta, "is-style-signal" if featured else "", full=True)]),
    ])


def plans():
    return pattern("plans", "Plans", "Three plans side by side in one panel, each with its price in a readout. The recommended one has a green dot and an orange button. The prices and terms are made up: replace them with your own.", section([
        heading(2, "Pay for the shelf you use", "is-style-display", "headline"),
        paragraph("Every shelf is loaded, fired and unloaded for you. Take one, or keep a kiln to yourself for the day.", color="ink-2", size="lead"),
        columns([
            plan("Half shelf", "For a few test pieces.", "$11", "/ firing", ["20 × 40 cm, up to 15 cm tall", "Bisque or glaze", "Collect within a week"], "Book a half shelf"),
            plan("Shelf", "For a regular batch.", "$18", "/ firing", ["40 × 40 cm, up to 25 cm tall", "Bisque or glaze", "A photo before the door closes", "Collect within two weeks"], "Book a shelf", True),
            plan("Whole kiln", "For a studio or a class.", "$140", "/ firing", ["Six shelves, any layout", "Your own program", "Loading with you in the room", "Same-week slots"], "Book the kiln"),
        ], "is-style-bays", margin={"top": "var:preset|spacing|60"}),
        paragraph("Prices include the firing and the electricity. Glazes are not supplied.", "is-style-hint"),
    ]), "pricing, plans, price")


Y, N = "Yes", "No"


def compare():
    return pattern("compare", "Compare table", "A large heading over a table that sets the choices side by side. What is in the table is made up: replace it with your own.", section([
        heading(2, "Compare the shelves", "is-style-display", "headline"),
        paragraph("All three include loading, firing and unloading. The table shows what changes with the size.", color="ink-2", size="lead"),
        group([table(["Feature", "Half shelf", "Shelf", "Whole kiln"], [
            ["Footprint", "20 × 40 cm", "40 × 40 cm", "Six shelves"],
            ["Tallest piece", "15 cm", "25 cm", "60 cm"],
            ["Loading and unloading", Y, Y, Y],
            ["Photo before firing", N, Y, Y],
            ["Your own program", N, N, Y],
            ["Storage after firing", "One week", "Two weeks", "Two weeks"],
        ], "is-style-compare")], margin={"top": "var:preset|spacing|60"}),
    ]), "compare, table, pricing")


def questions():
    return pattern("questions", "Questions", "A heading and a short text on the left, questions that open in place on the right. The answers are made up: replace them with your own.", section([
        columns([
            column([heading(2, "Questions", "is-style-display", "headline"), paragraph("About clay, glazes and collecting your work. Anything else, ask at the counter.", color="ink-2", size="lead")], width="40%"),
            column([group([
                details("Which clays can you fire?", "Stoneware and porcelain up to cone 10, and earthenware to cone 04. Tell us the clay body when you book, so pieces that need different firings do not share a kiln."),
                details("Can I bring my own glazes?", "Yes, if they are made for the cone you book. Wipe the feet clean; anything glazed underneath stays on the bench."),
                details("What if something cracks?", "It happens, and the firing is still charged. We keep the pieces and the log, so you can see when and where it went wrong."),
                details("How long do you keep my work?", "One or two weeks, depending on the shelf. After that it moves to the open shelf by the door."),
                details("Can I watch the kiln being loaded?", "With a whole kiln booking, yes. For single shelves we load early in the morning, before the studio opens."),
            ], gap="0")]),
        ], gap="var:preset|spacing|60"),
    ]), "faq, questions, accordion")


def quotes():
    return pattern("quotes", "Quotes", "Three short quotes in a row, divided by fine lines. The quotes and the people are made up: replace them with your own.", group([
        columns([
            column([quote("I stopped planning my week around a kiln I could not afford. I throw, I drop off, I collect.", "Ines Marlowe, potter", "is-style-testimonial")]),
            column([quote("The log is the part I did not know I needed. When a glaze misbehaves, I can see what the kiln did.", "Tobias Reed, Studio Ulvett", "is-style-testimonial")]),
            column([quote("Our evening class fires together now. One booking, six shelves, and everyone gets a photo.", "Hana Okafor, teacher", "is-style-testimonial")]),
        ], "is-style-seams"),
    ], align="wide", padding={"top": "var:preset|spacing|60", "bottom": "var:preset|spacing|60"}), "testimonials, quotes, reviews")


def stats():
    return pattern("stats", "Key figures", "A panel of key figures in LCD readouts, with the table they summarize. The figures are made up: replace them with your own.", section([
        group([
            group([heading(2, "This month in the kiln room", size="lead"), paragraph("All kilns running", "is-style-badge-ok")], layout=BETWEEN),
            columns([
                column(lcd_cell("Firings", "38", "readout"), "is-style-lcd"),
                column(lcd_cell("Shelves", "196", "readout"), "is-style-lcd"),
                column(lcd_cell("Peak", "1,285 °C", "readout"), "is-style-lcd"),
                column(lcd_cell("Losses", "0.8%", "readout"), "is-style-lcd"),
            ], gap="var:preset|spacing|30"),
            table(["Kiln", "Program", "Firings", "Next free"], [
                ["Kiln 1", "Bisque, cone 04", "14", "Monday"],
                ["Kiln 2", "Glaze, cone 6", "17", "Thursday"],
                ["Kiln 3", "Glaze, cone 10", "7", "In two weeks"],
            ], foot=["All kilns", "", "38", ""]),
        ], "is-style-panel", gap="var:preset|spacing|40"),
    ]), "stats, numbers, readout, dashboard")


def call_panel():
    return pattern("call-panel", "Call to action panel", "A panel with a heading and a line of text on the left, and two buttons on the right. The offer is made up: replace it with your own.", section([
        group([columns([
            column([heading(2, "Start with one shelf.", size="subhead"), paragraph("Bring a batch on Tuesday, collect it on Thursday.", color="ink-2", size="lead")], vertical_align="center", width="60%"),
            column([buttons([button("Book a shelf", "is-style-signal"), button("Visit the studio")], class_name="plastc-buttons-end")], vertical_align="center"),
        ], vertical_align="center", gap="var:preset|spacing|40")], "is-style-panel"),
    ]), "cta, call to action")


def notice():
    return pattern("notice", "Notices", "Two alerts: good news, and something that went wrong. The news is made up: replace it with your own.", section([
        group([
            group([paragraph("<strong>%s</strong>" % translated("Kiln 2 is back in service"), raw=True), paragraph("You can book its shelves again from Thursday.")], "is-style-alert"),
            group([paragraph("<strong>%s</strong>" % translated("Kiln 3 stopped during its last firing"), raw=True), paragraph("The pieces are safe. We will fire them again this week, at no charge.")], "is-style-alert-danger"),
        ], gap="var:preset|spacing|40", layout={"type": "constrained"}),
    ], padding="var:preset|spacing|60"), "alert, notice, banner")


# These use WooCommerce blocks. inc/no-woocommerce.php drops every plastc/shop-*
# pattern when WooCommerce is not active.


# The product row is written once, in the pattern the product template uses.
with open(os.path.join(FOLDER, "hidden-shop-row.php")) as f:
    ROW = f.read().split("?>\n", 1)[1].strip()


def products(query_id, inner, name="product-catalog", class_name="", per_row=2, **query):
    parameters = {"perPage": 4, "pages": 1, "offset": 0, "postType": "product", "order": "asc", "orderBy": "title", "search": "", "exclude": [],
         "inherit": False, "taxQuery": {}, "isProductCollectionBlock": True, "featured": False, "woocommerceOnSale": False,
         "woocommerceStockStatus": ["instock", "onbackorder"], "woocommerceAttributes": [], "woocommerceHandPickedProducts": [], "filterable": False}
    parameters.update(query)
    attributes = {"queryId": query_id, "query": parameters, "tagName": "div", "displayLayout": {"type": "flex", "columns": per_row, "shrinkColumns": True},
         "dimensions": {"widthType": "fill"}, "collection": "woocommerce/product-collection/" + name, "hideControls": ["inherit"],
         "queryContextIncludes": ["collection"]}
    if class_name:
        attributes["className"] = class_name
    return '%s\n<div class="%s"><!-- wp:woocommerce/product-template -->\n%s\n<!-- /wp:woocommerce/product-template --></div>\n<!-- /wp:woocommerce/product-collection -->' % (
        opening("woocommerce/product-collection", attributes), class_names("wp-block-woocommerce-product-collection", class_name), inner)


def shop_link(text, class_name=""):
    return button(text, class_name, href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>")


def shop_section(blocks, class_name="", **options):
    """A section that inc/no-woocommerce.php leaves out of a saved page without WooCommerce."""
    return section(blocks, class_names("plastc-shop-section", class_name), **options)


def shelf(title, query_id, name, class_name="", **query):
    return shop_section([
        group([heading(2, title, size="subhead"), buttons([shop_link("All products", "is-style-quiet")])], layout=BETWEEN),
        products(query_id, ROW, name, "plastc-rack", 2, **query),
    ], class_name, gap="var:preset|spacing|50")


HERO = group([
    group([
        group([
            group([
                paragraph("In the shop", "is-style-badge-signal"),
                self_closing("post-title", {"level": 1, "isLink": True, "className": "is-style-display", "__woocommerceNamespace": "woocommerce/product-title"}),
            ]),
            self_closing("post-excerpt", {"textColor": "ink-2", "fontSize": "lead", "__woocommerceNamespace": "woocommerce/product-summary"}),
        ], "plastc-device-name"),
        self_closing("woocommerce/product-image", {"showSaleBadge": False, "imageSizing": "single", "aspectRatio": "1"}),
    ], "plastc-device-face"),
    group([
        group([paragraph("Price", "is-style-engraved"), self_closing("woocommerce/product-price", {"fontSize": "readout"})], "is-style-lcd"),
        "<!-- wp:woocommerce/product-stock-indicator /-->",
        "<!-- wp:woocommerce/product-button /-->",
    ], "plastc-device-deck"),
], "is-style-panel plastc-device")

SHOP = {
    "hero": shop_section([products(21, HERO, "best-sellers", "plastc-shop-hero", 1, perPage=1, orderBy="popularity", order="desc")]),
    "featured": shelf("Featured products", 22, "featured", featured=True),
    "new": shelf("New arrivals", 23, "new-arrivals", orderBy="date", order="desc"),
    "best": shelf("Best sellers", 24, "best-sellers", "plastc-shop-best-sellers", orderBy="popularity", order="desc"),
    "categories": shop_section([
        heading(2, "Browse by category", size="subhead"),
        self_closing("woocommerce/product-categories", {"hasImage": True, "isHierarchical": False, "className": "plastc-shop-categories"}),
    ], gap="var:preset|spacing|50"),
    "sale": shop_section([group([
        group([paragraph("Sale", "is-style-badge-signal"), paragraph("<strong>%s</strong> %s" % (translated("Some prices are down."), translated("The price you see is already the lower one.")), raw=True)], layout=FLEX, gap="var:preset|spacing|40"),
        buttons([shop_link("Go to the shop", "is-style-signal")]),
    ], layout=BETWEEN, gap="var:preset|spacing|40")], "plastc-shop-sale plastc-seam-block", padding="var:preset|spacing|40"),
    "reviews": shop_section([
        heading(2, "What people say", size="subhead"),
        '<!-- wp:woocommerce/all-reviews {"reviewsOnLoadMore":4,"reviewsOnPageLoad":4,"showLoadMore":false,"showOrderby":false,"showReviewImage":false,"className":"plastc-shop-reviews"} -->\n<div class="wp-block-woocommerce-all-reviews wc-block-all-reviews plastc-shop-reviews has-name has-date has-rating has-content has-product-name" data-image-type="reviewer" data-orderby="most-recent" data-reviews-on-page-load="4" data-reviews-on-load-more="4" data-show-load-more="false" data-show-orderby="false"></div>\n<!-- /wp:woocommerce/all-reviews -->',
    ], gap="var:preset|spacing|50"),
    # What would bind a shop is in brackets, so that nobody publishes it by accident.
    "shipping": shop_section([columns([
        column([heading(3, "Shipping"), paragraph("Orders ship within [number] days. You see the cost in the cart before you pay.", color="ink-2")]),
        column([heading(3, "Returns"), paragraph("You have [number] days to change your mind. Send it back as it was and we refund [amount].", color="ink-2")]),
        column([heading(3, "Repairs"), paragraph("Tell us what broke and we [repair it or send the part].", color="ink-2")]),
    ], "is-style-seams")]),
}


def shop_hero():
    return pattern("shop-hero", "Shop: product hero", "One product as a wide panel, the one that sells most: the name beside its picture, then a bar with the price, the stock and the button.", SHOP["hero"], "product, hero, shop")


def shop_featured():
    return pattern("shop-featured", "Shop: featured products", "Four products marked as featured, under a heading and a link to the shop.", SHOP["featured"], "products, featured, shop")


def shop_new_arrivals():
    return pattern("shop-new-arrivals", "Shop: new arrivals", "The four newest products, under a heading and a link to the shop.", SHOP["new"], "products, new, shop")


def shop_best_sellers():
    return pattern("shop-best-sellers", "Shop: best sellers", "The four products that sell most, under a heading and a link to the shop. Shows once something is sold.", SHOP["best"], "products, popular, shop")


def shop_categories():
    return pattern("shop-categories", "Shop: categories", "Every product category as a button, with its picture if it has one and the number of products.", SHOP["categories"], "categories, shop")


def shop_sale_band():
    return pattern("shop-sale-band", "Shop: sale band", "A band between two fine lines: a sale label, one line about the sale and a button to the shop. Shows only while something is on sale.", SHOP["sale"], "sale, banner, notice, shop")


def shop_reviews():
    return pattern("shop-reviews", "Shop: reviews", "The latest product reviews, in two columns.", SHOP["reviews"], "reviews, ratings, shop")


def shop_shipping():
    return pattern("shop-shipping", "Shop: shipping and returns", "Three short columns divided by fine lines: shipping, returns and repairs. The text in brackets is a placeholder: put your own terms there before you publish.", SHOP["shipping"], "shipping, returns, shop")


def shop_home():
    return pattern("shop-home", "Shop: store home page", "A whole home page for a store: the hero, a band while something is on sale, new arrivals, the categories, and shipping and returns. The text in brackets is a placeholder: put your own terms there before you publish.",
          "\n\n".join(SHOP[name] for name in ("hero", "sale", "new", "categories", "shipping")), "home, store, page, shop")


def part(title, inner):
    return group([paragraph(title, "is-style-engraved")] + inner, class_name="plastc-seam-top", padding={"top": "var:preset|spacing|60", "bottom": "var:preset|spacing|60"}, gap="var:preset|spacing|40")


def parts():
    return pattern("parts", "Style guide", "Most block styles of the theme on one page: buttons, labels, headings, panels, columns, fields, lists, quotes and tables.", section([
        heading(2, "Style guide", "is-style-display", "headline", margin={"bottom": "var:preset|spacing|60"}),
        part("Buttons: default, signal, go, quiet, danger", [
            buttons([button("Default"), button("Signal", "is-style-signal"), button("Go", "is-style-go"), button("Quiet", "is-style-quiet"), button("Danger", "is-style-danger")]),
            paragraph("The default is for most buttons. Signal is for the one main action on a page, Go for confirming, Quiet for secondary links and Danger for deleting.", "is-style-hint"),
            paragraph(translated_html("Keyboard keys are raised too: <kbd>⌘</kbd> <kbd>K</kbd>."), "is-style-hint", raw=True),
        ]),
        part("Labels: badges, tag, engraved, hint", [
            group([paragraph("Draft", "is-style-badge"), paragraph("Fired", "is-style-badge-ok"), paragraph("Cooling", "is-style-badge-warn"), paragraph("Stopped", "is-style-badge-danger"), paragraph("New", "is-style-badge-signal"), paragraph("Stoneware", "is-style-tag"), paragraph("Cone 6", "is-style-tag")], layout=FLEX, gap="var:preset|spacing|30"),
            paragraph("Engraved label", "is-style-engraved"),
            paragraph("A hint sits under a field or a figure and explains it.", "is-style-hint"),
        ]),
        part("Headings: display, engraved", [
            heading(3, "A display heading is tight and heavy.", "is-style-display", "headline"),
            heading(3, "An engraved heading", "is-style-engraved"),
        ]),
        part("Panels: panel, featured panel, well, LCD", [
            columns([
                column([paragraph("<strong>%s</strong>" % translated("Panel"), raw=True), paragraph("An outlined box for text or other blocks.", color="ink-2", size="control")], "is-style-panel"),
                column([paragraph("<strong>%s</strong>" % translated("Panel, featured"), raw=True), paragraph("The same box with a stronger outline, for the one to pick.", color="ink-2", size="control")], "is-style-panel-featured"),
                column([paragraph("<strong>%s</strong>" % translated("Well"), raw=True), paragraph("A recessed tray that holds other blocks.", color="ink-2", size="control")], "is-style-well"),
                column(lcd_cell("LCD", "1,184 °C", "readout"), "is-style-lcd"),
            ], gap="var:preset|spacing|40"),
            columns([
                column([group([paragraph("<strong>%s</strong>" % translated("Alert"), raw=True), paragraph("A box with a green dot, for good news.")], "is-style-alert")]),
                column([group([paragraph("<strong>%s</strong>" % translated("Alert, danger"), raw=True), paragraph("The dot is red, for something that went wrong.")], "is-style-alert-danger")]),
            ], gap="var:preset|spacing|40"),
        ]),
        part("Columns: seams, bays", [
            columns([
                column([heading(3, "Seams"), paragraph("A fine line between the columns.", color="ink-2")]),
                column([heading(3, "Loading"), paragraph("Tuesday and Friday, from 08:00.", color="ink-2")]),
                column([heading(3, "Collecting"), paragraph("Any day the studio is open.", color="ink-2")]),
            ], "is-style-seams"),
            columns([
                column([heading(3, "Bays"), paragraph("The same lines, with a frame around them.", color="ink-2")]),
                column([heading(3, "Kiln 1"), paragraph("Bisque, cone 04.", color="ink-2")]),
                column([heading(3, "Kiln 2"), paragraph("Glaze, cone 6.", color="ink-2")]),
            ], "is-style-bays"),
        ]),
        part("Fields and code", [
            columns([
                column([search("Search, button outside", "Type a word")]),
                column([search("Search, button inside", "Type a word", "button-inside")]),
            ], gap="var:preset|spacing|40"),
            code("wp theme activate plastc"),
            paragraph(translated_html("Inline code such as <code>is-style-lcd</code> sits in a small recess."), raw=True),
        ]),
        part("Lists: check list, timeline, description list, name strip", [
            columns([
                column([bullet_list(["Raised means you can press it", "Recessed means it holds something", "A fine line divides two sections"], "is-style-check-list")]),
                column([bullet_list(["<strong>Unloaded</strong> <em>Thu, 09:10</em>", "<strong>Cooling</strong> <em>Wed, 22:40</em>", "<strong>Loaded</strong> <em>Tue, 17:30</em>"], "is-style-timeline", raw=True)]),
                column([bullet_list(["Kiln <strong>Kiln 2</strong>", "Cone <strong>6</strong>", "Shelf <strong>B2</strong>"], "is-style-desc-list", raw=True)]),
            ], gap="var:preset|spacing|60"),
            bullet_list(["Corvane Clay", "Studio Ulvett", "Osterby Pots", "Aldrose Works"], "is-style-logo-strip"),
        ]),
        part("Quotes: default, testimonial", [
            columns([
                column([quote("A quote in running text sits beside a fine line, a little larger than the words around it.", "Default quote")]),
                column([quote("A testimonial has heavier words and no line beside it.", "Testimonial quote", "is-style-testimonial")]),
            ], gap="var:preset|spacing|60"),
        ]),
        part("Tables: default, stripes, compare", [
            table(["Shelf", "Maker", "State", "Collect"], [["A1", "Ines Marlowe", "Glaze fired", "Thursday"], ["A2", "Studio Ulvett", "Cooling", "Friday"], ["B1", "Tobias Reed", "Cooling", "Friday"]]),
            table(["Shelf", "Maker", "State", "Collect"], [["A1", "Ines Marlowe", "Glaze fired", "Thursday"], ["A2", "Studio Ulvett", "Cooling", "Friday"], ["B1", "Tobias Reed", "Cooling", "Friday"]], "is-style-stripes"),
            table(["Feature", "Half shelf", "Shelf", "Whole kiln"], [["Tallest piece", "15 cm", "25 cm", "60 cm"], ["Photo before firing", N, Y, Y]], "is-style-compare"),
        ]),
        part("Details, as an accordion", [
            group([details("Does it need a script?", "No. It is the native details element, so it opens with a click, a tap or the keyboard."), details("Does the arrow turn?", "Yes, and it stays still for readers who ask for less motion.")], gap="0"),
        ]),
        part("Separator", [separator()]),
    ], gap="0"), "styles, components, kitchen sink")


PATTERNS = [
    hero_readout,
    logo_strip,
    feature_rows,
    plans,
    compare,
    questions,
    quotes,
    stats,
    call_panel,
    notice,
    shop_hero,
    shop_featured,
    shop_new_arrivals,
    shop_best_sellers,
    shop_categories,
    shop_sale_band,
    shop_reviews,
    shop_shipping,
    shop_home,
    parts,
]


def main():
    for build in PATTERNS:
        name, source = build()
        with open(os.path.join(FOLDER, name), "w") as file:
            file.write(source)
    print("ok")


if __name__ == "__main__":
    main()
