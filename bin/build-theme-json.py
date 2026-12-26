"""Writes theme.json and styles/dark.json for the Plastc block theme.

Token source: plastc.css v1.0.0 (thomasguillot/plastc-tailwind): the --k-*
tokens under :root/[data-theme="light"] and [data-theme="dark"], --radius-part
and --radius-panel, and the shadow recipes at depth 1. The shadows are defined
only here: the presets as literal values, for the editor to show, and the
hover, color-button and invalid shadows as custom values built from the
--wp--custom--k tokens. style.css reads both.

Also writes the Button block style variations to styles/blocks/.
Run from the theme folder: python3 bin/build-theme-json.py
(or pass another output folder as the first argument).
"""
import json, math, os, sys

out = sys.argv[1] if len(sys.argv) > 1 else os.path.dirname(os.path.dirname(os.path.abspath(__file__)))

K = {
    "light": {
        "housing": "#dcd8cf", "housing-up": "#e7e4dc", "housing-down": "#d1ccc2", "well": "#c1bbaf",
        "ink": "#1f1d1a", "ink-2": "#36332e", "ink-3": "#56514a", "ink-off": "#827c73",
        "seam": "rgb(48 38 24 / 0.11)", "edge": "rgb(48 38 24 / 0.3)",
        "signal": "#b23c0a", "signal-up": "#c4470e", "signal-ink": "#ffffff", "signal-text": "#87290a",
        "go": "#3d6a38", "go-up": "#4f7f49", "go-ink": "#ffffff",
        "danger": "#8f1f15", "warn": "#8a5200", "ok": "#2f5a2b",
        "lamp-warn": "#d98a14", "lamp-danger": "#d33a2c",
        "lcd": "#bcc4ab", "lcd-ink": "#1b2416", "lcd-dim": "#2e3727",
        "focus": "#1f1d1a",
        "sh": "48 38 24", "hl": "255 253 248", "sh-a": 1, "hl-a": 1, "scheme": "light", "scrim": "rgb(48 38 24 / 0.28)",
    },
    "dark": {
        "housing": "#2b2a27", "housing-up": "#343330", "housing-down": "#21201c", "well": "#171613",
        "ink": "#f0ede6", "ink-2": "#dbd7cf", "ink-3": "#a9a398", "ink-off": "#7a746c",
        "seam": "rgb(0 0 0 / 0.42)", "edge": "rgb(0 0 0 / 0.55)",
        "signal": "#b23c0a", "signal-up": "#c4470e", "signal-ink": "#ffffff", "signal-text": "#ffa877",
        "go": "#3d6a38", "go-up": "#4f7f49", "go-ink": "#ffffff",
        "danger": "#fbbcb2", "warn": "#f0b35c", "ok": "#9fd08f",
        "lamp-warn": "#e9a23a", "lamp-danger": "#ef5a4a",
        "lcd": "#1f281a", "lcd-ink": "#c8e2a4", "lcd-dim": "#b3ca97",
        "focus": "#f0ede6",
        "sh": "0 0 0", "hl": "255 248 235", "sh-a": 2.6, "hl-a": 0.16, "scheme": "dark", "scrim": "rgb(0 0 0 / 0.5)",
    },
}

PALETTE = [
    ("housing", "Housing"), ("housing-up", "Housing Up"), ("housing-down", "Housing Down"), ("well", "Well"),
    ("ink", "Ink"), ("ink-2", "Ink 2"), ("ink-3", "Ink 3"), ("ink-off", "Ink Off"),
    ("seam", "Seam"), ("edge", "Edge"),
    ("signal", "Signal"), ("signal-up", "Signal Up"), ("signal-ink", "Signal Ink"), ("signal-text", "Signal Text"),
    ("go", "Go"), ("go-up", "Go Up"), ("go-ink", "Go Ink"),
    ("danger", "Danger"), ("warn", "Warn"), ("ok", "OK"),
    ("lamp-warn", "Lamp Warn"), ("lamp-danger", "Lamp Danger"),
    ("lcd", "LCD"), ("lcd-ink", "LCD Ink"), ("lcd-dim", "LCD Dim"),
    ("focus", "Focus"),
]


def palette(k):
    return [{"color": k[slug], "name": name, "slug": slug} for slug, name in PALETTE]


def recipes(sh, hl, edge):
    """Every shadow, built from the light (hl) and dark (sh) sides of a part."""
    raised_cast = ["0 1px 1px", "0 2px 4px -1px", "2px 7px 16px -4px"]

    def cast(layers, alphas):
        return [f"{layer} {sh(x)}" for layer, x in zip(layers, alphas)]

    raised = [f"inset 0 1px 0 {hl(0.85)}", f"inset 0 -1px 0 {sh(0.07)}",
              *cast(raised_cast, [0.16, 0.12, 0.2]), f"-3px -3px 8px {hl(0.55)}"]
    raised_hover = [f"inset 0 1px 0 {hl(1)}", f"inset 0 -1px 0 {sh(0.07)}", f"0 1px 1px {sh(0.18)}",
                    f"0 2px 5px -1px {sh(0.14)}", f"2px 8px 18px -4px {sh(0.24)}", f"-3px -3px 8px {hl(0.7)}"]
    recess = [f"inset 0 1px 2px {sh(0.14)}", f"inset 1px 3px 7px -2px {sh(0.16)}", f"0 1px 0 {hl(0.8)}"]
    return {
        "raised": raised,
        "pressed": [f"inset 0 2px 6px {sh(0.38)}", f"inset 0 1px 1px {sh(0.26)}", f"0 1px 0 {hl(0.7)}"],
        "recessed": [f"inset 0 0 0 1px {edge}", *recess],
        "seam": [f"inset 0 1px 0 {hl(0.6)}", f"0 1px 0 {hl(0.55)}"],
        "float": [f"inset 0 1px 0 {hl(0.8)}", f"0 0 0 1px {sh(0.08)}", f"0 2px 4px {sh(0.08)}",
                  f"0 12px 28px -6px {sh(0.22)}", f"0 32px 64px -24px {sh(0.28)}"],
        "raisedHover": raised_hover,
        "buttonRaised": raised[1:],
        "buttonRaisedHover": raised_hover[1:],
        "colorRaised": ["inset 0 1px 0 rgb(255 255 255 / 0.24)", "inset 0 -1px 0 rgb(0 0 0 / 0.12)",
                        *cast(raised_cast, [0.2, 0.16, 0.24]), f"-3px -3px 8px {hl(0.5)}"],
        "colorRaisedHover": ["inset 0 1px 0 rgb(255 255 255 / 0.34)", "inset 0 -1px 0 rgb(0 0 0 / 0.12)",
                             f"0 1px 1px {sh(0.22)}", f"0 2px 5px -1px {sh(0.18)}",
                             f"2px 8px 18px -4px {sh(0.28)}", f"-3px -3px 8px {hl(0.6)}"],
        "colorPressed": ["inset 0 2px 4px rgb(0 0 0 / 0.3)", f"0 1px 0 {hl(0.7)}"],
        "recessedHover": [f"inset 0 0 0 1px {c('ink-off')}", *recess],
        "recessedInvalid": [f"inset 0 0 0 2px {c('danger')}", *recess],
    }


PRESET_SHADOWS = [("raised", "Raised"), ("pressed", "Pressed"), ("recessed", "Recessed"), ("seam", "Seam"), ("float", "Float")]


def shadows(k):
    def a(x):
        return ("%.3f" % min(1.0, x)).rstrip("0").rstrip(".")

    values = recipes(
        lambda x: f"rgb({k['sh']} / {a(x * k['sh-a'])})",
        lambda x: f"rgb({k['hl']} / {a(x * k['hl-a'])})",
        k["edge"])
    return [{"name": name, "slug": slug, "shadow": ", ".join(values[slug])} for slug, name in PRESET_SHADOWS]


def custom_shadows():
    """The shadows that are not presets. They follow the k tokens, so Dark needs no copy.

    A style saved in the Site Editor keeps its own list of shadow presets, so a
    preset added later would be missing from it. Custom values are not.
    """
    def side(name):
        return lambda x: f"rgb(var(--wp--custom--k--{name}) / calc({x} * var(--wp--custom--k--{name}-a)))"

    values = recipes(side("sh"), side("hl"), c("edge"))
    presets = dict(PRESET_SHADOWS)
    return {slug: ", ".join(layers) for slug, layers in values.items() if slug not in presets}


def focus(offset):
    """The focus ring: a 2px line in the focus color, set off from the part."""
    return {"outline": {"color": c("focus"), "style": "solid", "width": "2px", "offset": offset}}


# How the Plastc gradients are split over the layers of cast(). Several splits
# give the same colors on paper. These keep Chrome, which rounds and dithers
# every layer, within one step of 255 of the plain gradient. "scale" is per
# channel, "nudge" and "shade_nudge" are parts of a step, and "stops" are where
# the white and the dodge layer end, in percent.
SPLIT = {
    "light": {"scale": [1, 1.004, 1.009], "nudge": -0.02, "stops": [69.9, 70.4], "shade_nudge": 0.07, "shade_alpha": 0.078},
    "dark": {"scale": [1.02] * 3, "nudge": 0.16, "stops": [70.3, 71.9], "shade_nudge": -0.04, "burn_from": 69.8},
    "signal": {"scale": [1.062] * 3, "nudge": 0.24, "stops": [78.3, 74.5]},
    "go": {"scale": [1.072] * 3, "nudge": -0.12, "stops": [75.9, 75.1]},
}


def rgb(color):
    return [int(color[i:i + 2], 16) for i in (1, 3, 5)]


def cast(split, fill, up, down=None):
    """The light and shade of a button, as translucent layers over any background color.

    Over its own fill the layers give the Plastc gradient from up, through fill,
    to down. White and black alone cannot do that, so part of the light scales
    the fill (a dodge), which also keeps the hue of other fills. style.css sets
    the blend modes, in this order: normal, color-dodge, color-burn.
    """
    def color(channels, alpha):
        return "color(srgb " + " ".join("%.4f" % min(1, max(0, x)) for x in channels) + f" / {alpha:g})"

    def layer(*stops):
        return f"linear-gradient(180deg in srgb, {', '.join(stops)})"

    fill, up = rgb(fill), rgb(up)
    white_end, dodge_end = split["stops"]
    added = [u + split["nudge"] - k * f for u, k, f in zip(up, split["scale"], fill)]
    alpha = math.ceil(max(added) / 255 * 1000) / 1000
    dodge = [1 - (1 - alpha) / k for k in split["scale"]]
    top = [color([x / alpha / 255 for x in added], alpha), f"transparent {white_end}%"]
    layers = [layer(color(dodge, 1), f"{color(dodge, 0)} {dodge_end}%")]
    if down:
        down = [x - split["shade_nudge"] for x in rgb(down)]
        if "shade_alpha" in split:
            a = split["shade_alpha"]
            top.append(color([(d - f * (1 - a)) / a / 255 for d, f in zip(down, fill)], a))
        else:
            burn = [(255 - f) / (255 - d) for d, f in zip(down, fill)]
            layers.append(layer(f"{color(burn, 0)} {split['burn_from']}%", color(burn, 1)))
    return ", ".join([layer(*top), *layers])


def custom(k):
    # Read by style.css; see Depth in README.md.
    return {"k": {"sh": k["sh"], "hl": k["hl"], "shA": str(k["sh-a"]), "hlA": str(k["hl-a"]), "scrim": k["scrim"]}, "colorScheme": k["scheme"],
            "cast": {"button": cast(SPLIT[k["scheme"]], k["housing"], k["housing-up"], k["housing-down"]),
                     **{slug: cast(SPLIT[slug], k[slug], k[f"{slug}-up"]) for slug in ("signal", "go")}}}


def c(slug):
    return f"var(--wp--preset--color--{slug})"


def shadow(slug):
    return f"var(--wp--preset--shadow--{slug})"


def cs(slug):
    return f"var(--wp--custom--shadow--{slug})"


def fs(slug):
    return f"var(--wp--preset--font-size--{slug})"


def sp(slug):
    return f"var(--wp--preset--spacing--{slug})"


LATIN = "U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD"
LATIN_EXT = "U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF"


def face(family, path, style, rng):
    return {"fontFamily": family, "fontStyle": style, "fontWeight": "100 900", "fontDisplay": "swap",
            "unicodeRange": rng, "src": [f"file:./assets/fonts/{path}"]}


def fill(slug):
    """A button color that is opaque to the eye but not to the browser, except when pressed.

    Chrome draws the shadow of an opaque part further under its edge, which darkens the rim.
    """
    return f"color-mix(in srgb, {c(slug)} var(--btn-solid, 99.99%), transparent)"


light = K["light"]
FIELD = {
    "border": {"radius": "var(--wp--preset--border-radius--part)", "width": "0px", "style": "none"},
    "color": {"background": c("housing-down"), "text": c("ink")},
    "shadow": shadow("recessed"),
    "spacing": {"padding": {"top": "11px", "bottom": "11px", "left": "14px", "right": "14px"}},
    "typography": {"fontFamily": "inherit", "fontSize": fs("field"), "lineHeight": "20px"},
}

# Button looks. Their hover and press movement are in style.css.
SIGNAL = {
    "color": {"background": fill("signal"), "text": c("signal-ink")},
    "shadow": cs("color-raised"),
    ":active": {"shadow": cs("color-pressed")},
}
# Buttons that look like Signal without its block style. functions.php sets the
# custom properties when the owner changes the colors of Signal in Styles.
LIKE_SIGNAL = dict(SIGNAL, color={
    "background": f"var(--wp--custom--colored--signal--background, {fill('signal')})",
    "text": f"var(--wp--custom--colored--signal--text, {c('signal-ink')})",
})
VARIATIONS = [
    ("signal", "Signal", SIGNAL),
    ("go", "Go", {
        "color": {"background": fill("go"), "text": c("go-ink")},
        "shadow": cs("color-raised"),
        ":active": {"shadow": cs("color-pressed")},
    }),
    ("quiet", "Quiet", {
        # style.css sets the --btn-* properties on hover and press. A color chosen in Styles replaces them, so it stays.
        "color": {"background": "var(--btn-quiet, transparent)", "text": f"var(--btn-quiet-ink, {c('ink-2')})"},
        "shadow": "none",
        ":active": {"shadow": shadow("pressed")},
    }),
    ("danger", "Danger", {"color": {"text": c("danger")}}),
]

LABEL = {"fontSize": "12px", "fontWeight": "700", "lineHeight": "1.5"}
# WordPress ignores the blocks of a plugin that is not active, so these do
# nothing without WooCommerce. What theme.json cannot say about them is in
# assets/css/woocommerce.css.
SHOP = {
    "woocommerce/breadcrumbs": {
        "color": {"text": c("ink-2")},
        "typography": {"fontSize": fs("control"), "fontWeight": "600"},
        "elements": {"link": {"color": {"text": c("ink-2")}, "typography": {"fontWeight": "600", "textDecoration": "none"}}},
    },
    "woocommerce/product-price": {"typography": {"fontSize": fs("body"), "fontWeight": "700"}},
    "woocommerce/product-stock-indicator": {"color": {"text": c("ink")}, "typography": LABEL},
    "woocommerce/product-sale-badge": {
        "border": {"color": c("seam"), "radius": "var(--wp--preset--border-radius--tag)", "style": "solid", "width": "1px"},
        "color": {"background": c("housing"), "text": c("ink")},
        "typography": LABEL,
    },
    "woocommerce/product-results-count": {"color": {"text": c("ink-2")}, "typography": {"fontSize": fs("control")}},
    "woocommerce/product-sku": {"color": {"text": c("ink-2")}, "typography": {"fontSize": fs("label")}},
    "woocommerce/product-review-author-name": {"typography": {"fontSize": fs("control"), "fontWeight": "700"}},
    "woocommerce/product-review-date": {"color": {"text": c("ink-2")}, "typography": {"fontSize": fs("label")}},
    # The one primary action of each shop screen looks like Signal.
    "woocommerce/product-review-form": {"elements": {"button": LIKE_SIGNAL}},
    "woocommerce/proceed-to-checkout-block": {"elements": {"button": LIKE_SIGNAL}},
    "woocommerce/checkout-actions-block": {"elements": {"button": LIKE_SIGNAL}},
}

theme = {
    "$schema": "https://schemas.wp.org/trunk/theme.json",
    "version": 3,
    "settings": {
        "appearanceTools": True,
        "useRootPaddingAwareAlignments": True,
        "border": {"radiusSizes": [
            {"name": "Key", "slug": "key", "size": "6px"},
            {"name": "Tag", "slug": "tag", "size": "7px"},
            {"name": "LCD", "slug": "lcd", "size": "10px"},
            {"name": "Part", "slug": "part", "size": "12px"},
            {"name": "Picture", "slug": "picture", "size": "14px"},
            {"name": "Panel", "slug": "panel", "size": "20px"},
            {"name": "Pill", "slug": "pill", "size": "999px"},
        ]},
        "color": {"defaultDuotone": False, "defaultGradients": False, "defaultPalette": False, "palette": palette(light)},
        "custom": dict(custom(light), shadow=custom_shadows()),
        "layout": {"contentSize": "648px", "wideSize": "1136px"},
        # The widths style.css breaks at: the menu key, then columns side by side.
        "viewport": {"mobile": "599px", "tablet": "781px"},
        "shadow": {"defaultPresets": False, "presets": shadows(light)},
        "spacing": {
            "defaultSpacingSizes": False,
            "spacingSizes": [
                {"name": "Hair", "slug": "10", "size": "4px"},
                {"name": "Tight", "slug": "20", "size": "8px"},
                {"name": "Snug", "slug": "30", "size": "12px"},
                {"name": "Part", "slug": "40", "size": "20px"},
                {"name": "Panel", "slug": "50", "size": "26px"},
                {"name": "Gap", "slug": "60", "size": "clamp(32px, 4vw, 48px)"},
                {"name": "Section", "slug": "70", "size": "clamp(56px, 7vw, 96px)"},
            ],
            "units": ["px", "em", "rem", "%", "vw", "vh", "ch"],
        },
        "typography": {
            "defaultFontSizes": False,
            "fluid": True,
            "fontFamilies": [
                {"name": "Geist", "slug": "sans", "fontFamily": "Geist, ui-sans-serif, system-ui, sans-serif", "fontFace": [
                    face("Geist", "geist/geist-latin-wght-normal.woff2", "normal", LATIN),
                    face("Geist", "geist/geist-latin-ext-wght-normal.woff2", "normal", LATIN_EXT),
                    face("Geist", "geist/geist-latin-wght-italic.woff2", "italic", LATIN),
                    face("Geist", "geist/geist-latin-ext-wght-italic.woff2", "italic", LATIN_EXT)]},
                {"name": "Geist Mono", "slug": "mono", "fontFamily": "\"Geist Mono\", ui-monospace, \"SF Mono\", Menlo, monospace", "fontFace": [
                    face("Geist Mono", "geist-mono/geist-mono-latin-wght-normal.woff2", "normal", LATIN),
                    face("Geist Mono", "geist-mono/geist-mono-latin-ext-wght-normal.woff2", "normal", LATIN_EXT)]},
            ],
            "fontSizes": [
                {"name": "Engraved", "slug": "engraved", "size": "11px", "fluid": False},
                {"name": "Label", "slug": "label", "size": "13px", "fluid": False},
                {"name": "Control", "slug": "control", "size": "14px", "fluid": False},
                {"name": "Field", "slug": "field", "size": "15px", "fluid": False},
                {"name": "Body", "slug": "body", "size": "16px", "fluid": False},
                {"name": "Prose", "slug": "prose", "size": "18px", "fluid": {"min": "17px", "max": "18px"}},
                {"name": "Lead", "slug": "lead", "size": "20px", "fluid": {"min": "18px", "max": "20px"}},
                {"name": "Readout", "slug": "readout", "size": "32px", "fluid": False},
                {"name": "Subhead", "slug": "subhead", "size": "30px", "fluid": {"min": "26px", "max": "30px"}},
                {"name": "Price", "slug": "price", "size": "44px", "fluid": False},
                {"name": "Headline", "slug": "headline", "size": "56px", "fluid": {"min": "38px", "max": "56px"}},
                {"name": "Display", "slug": "display", "size": "80px", "fluid": {"min": "44px", "max": "80px"}},
            ],
        },
    },
    "styles": {
        "color": {"background": c("housing"), "text": c("ink")},
        "spacing": {
            "blockGap": sp("40"),
            "padding": {"top": "0px", "bottom": "0px", "left": "clamp(16px, 3vw, 32px)", "right": "clamp(16px, 3vw, 32px)"},
        },
        "typography": {"fontFamily": "var(--wp--preset--font-family--sans)", "fontSize": fs("body"), "lineHeight": "1.5"},
        "elements": {
            "link": {"color": {"text": c("ink")}, "typography": {"fontWeight": "500", "textDecoration": "underline"}, ":focus-visible": focus("3px")},
            "heading": {"color": {"text": c("ink")}, "typography": {"fontWeight": "700", "letterSpacing": "-0.015em", "lineHeight": "1.25"}},
            "h1": {"typography": {"fontSize": fs("headline"), "letterSpacing": "-0.04em", "lineHeight": "1"}},
            "h2": {"typography": {"fontSize": fs("subhead"), "lineHeight": "1.2"}},
            "h3": {"typography": {"fontSize": "19px", "letterSpacing": "-0.01em", "lineHeight": "1.3"}},
            "h4": {"typography": {"fontSize": fs("body"), "letterSpacing": "0", "lineHeight": "1.4"}},
            "h5": {"typography": {"fontSize": fs("control"), "letterSpacing": "0"}},
            "h6": {"typography": {"fontSize": fs("label"), "letterSpacing": "0"}},
            # Plastc `btn`: its light and shade (casts()) and press movement are added in style.css.
            "button": {
                "border": {"radius": "var(--wp--preset--border-radius--pill)", "width": "1px", "style": "solid", "color": "transparent"},
                "color": {"background": fill("housing"), "text": c("ink")},
                # The lip is apart from the rest because style.css softens it under light text.
                "shadow": f"inset 0 1px 0 var(--btn-lip, rgb(var(--wp--custom--k--hl) / calc(0.85 * var(--wp--custom--k--hl-a)))), {cs('button-raised')}",
                "spacing": {"padding": {"top": "10px", "bottom": "10px", "left": "19px", "right": "19px"}},
                "typography": {"fontFamily": "inherit", "fontSize": fs("control"), "fontWeight": "700", "lineHeight": "20px", "textDecoration": "none"},
                ":focus-visible": focus("3px"),
                ":active": {"shadow": shadow("pressed")},
            },
            "caption": {"color": {"text": c("ink-2")}, "typography": {"fontSize": fs("control"), "lineHeight": "1.5"}},
            "cite": {"color": {"text": c("ink-2")}, "typography": {"fontSize": fs("control"), "fontStyle": "normal", "fontWeight": "600"}},
            "label": {"typography": {"fontSize": fs("label"), "fontWeight": "700"}},
            "textInput": dict(FIELD, **{
                "::placeholder": {"color": {"text": c("ink-3")}},
                ":user-invalid": {"shadow": cs("recessed-invalid")},
                ":focus-visible": focus("2px"),
            }),
            "select": dict(FIELD, **{":focus-visible": focus("2px")}),
        },
        "blocks": {
            "core/code": {
                "border": {"radius": "var(--wp--preset--border-radius--part)"},
                "color": {"background": c("housing-down"), "text": c("ink")},
                "shadow": shadow("recessed"),
                "spacing": {"padding": {"top": "14px", "bottom": "14px", "left": "16px", "right": "16px"}},
                "typography": {"fontFamily": "var(--wp--preset--font-family--mono)", "fontSize": fs("label"), "fontWeight": "500", "lineHeight": "1.6"},
            },
            "core/image": {"border": {"radius": "var(--wp--preset--border-radius--picture)"}},
            # A form's submit is its one primary action, so it looks like Signal.
            "core/post-comments-form": {"elements": {"button": LIKE_SIGNAL}},
            "core/post-featured-image": {"border": {"radius": "var(--wp--preset--border-radius--picture)"}},
            "core/post-title": {"elements": {"link": {"typography": {"textDecoration": "none", "fontWeight": "inherit"}}}},
            "core/quote": {
                # The seam itself is in style.css, on the side reading starts from.
                "spacing": {"padding": {"top": "2px", "bottom": "2px"}},
                "typography": {"fontSize": "1.06em"},
            },
            "core/site-title": {
                "typography": {"fontSize": "17px", "fontWeight": "800", "letterSpacing": "-0.02em"},
                "elements": {"link": {"typography": {"textDecoration": "none", "fontWeight": "800"}}},
            },
            "core/site-tagline": {"color": {"text": c("ink-2")}, "typography": {"fontSize": fs("control")}},
            "core/table": {"typography": {"fontSize": fs("control")}},
            **SHOP,
        },
    },
    "templateParts": [
        {"area": "header", "name": "header", "title": "Header"},
        {"area": "footer", "name": "footer", "title": "Footer"},
        {"area": "navigation-overlay", "name": "navigation-overlay", "title": "Navigation Overlay"},
        {"area": "header", "name": "checkout-header", "title": "Checkout Header"},
    ],
}

dark = {
    "$schema": "https://schemas.wp.org/trunk/theme.json",
    "version": 3,
    "title": "Dark",
    "settings": {
        "color": {"palette": palette(K["dark"])},
        "custom": custom(K["dark"]),
        "shadow": {"presets": shadows(K["dark"])},
    },
}


def write(path, data):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, "w") as f:
        json.dump(data, f, indent="\t", ensure_ascii=False)
        f.write("\n")


write(os.path.join(out, "theme.json"), theme)
write(os.path.join(out, "styles", "dark.json"), dark)
for slug, title, styles in VARIATIONS:
    write(os.path.join(out, "styles", "blocks", f"button-{slug}.json"), {
        "$schema": "https://schemas.wp.org/trunk/theme.json",
        "version": 3,
        "title": title,
        "slug": slug,
        "blockTypes": ["core/button"],
        "styles": styles,
    })
print("ok")
